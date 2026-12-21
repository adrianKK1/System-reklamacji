<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;
use App\Model\User;
use App\Repository\FakeComplaintRepository;
use App\Repository\UserRepository;
use App\Repository\UserRepositoryInterface;

final class SecurityController extends AppController
{
    /**
     * Panel, do którego trafia użytkownik po zalogowaniu (zależnie od roli).
     */
    private const HOME_BY_ROLE = [
        User::ROLE_STORE => '/complaints',
        User::ROLE_EXPERT => '/expert',
        User::ROLE_ADMIN => '/reports',
    ];

    private UserRepositoryInterface $userRepository;

    /** Router tworzy kontroler bez argumentów → repozytorium PDO (lab 8); w teście można podać inne. */
    public function __construct(?UserRepositoryInterface $userRepository = null)
    {
        $this->userRepository = $userRepository ?? new UserRepository((new Database())->connect());
    }

    /**
     * GET /login — wyświetla formularz logowania.
     */
    public function login(): void
    {
        $this->renderLogin();
    }

    /**
     * POST /login — odbiera dane z formularza ($_POST) i sprawdza je.
     */
    public function authenticate(): void
    {
        $profile = $this->postString('profile');
        $password = $this->postString('password');

        if ($profile === '' || $password === '') {
            http_response_code(400);
            $this->renderLogin('Wybierz profil stanowiska i wpisz hasło.', $profile);
            return;
        }

        if (!User::isValidRole($profile)) {
            http_response_code(400);
            $this->renderLogin('Wybrano nieznany profil stanowiska.');
            return;
        }

        $user = $this->userRepository->findByRole($profile);

        if ($user === null || !password_verify($password, $user->getPasswordHash())) {
            http_response_code(401);
            $this->renderLogin('Nieprawidłowe hasło dla wybranego profilu.', $profile);
            return;
        }

        // TODO: zapamiętanie zalogowania w sesji (kolejny lab).
        $this->redirect(self::HOME_BY_ROLE[$user->getRole()]);
    }

    private function renderLogin(?string $error = null, string $selectedProfile = User::ROLE_STORE): void
    {
        $repository = new FakeComplaintRepository();

        $this->render('login', [
            'pageTitle' => 'Logowanie do stanowiska',
            'terminal' => 'KRK-01',
            'appVersion' => '1.0.4',
            'profiles' => $repository->loginProfiles(),
            'error' => $error,
            'selectedProfile' => User::isValidRole($selectedProfile) ? $selectedProfile : User::ROLE_STORE,
        ], 'base');
    }
}
