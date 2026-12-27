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

        if (!$this->isCsrfTokenValid($this->postString('csrfToken'))) {
            http_response_code(403);
            $this->renderLogin('Formularz wygasł. Odśwież stronę i spróbuj ponownie.', $profile);
            return;
        }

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

        // Dopiero po poprawnym haśle — nie zdradzamy stanu konta osobie bez hasła
        if ($user->isBlocked()) {
            http_response_code(403);
            $this->renderLogin('Konto tego stanowiska jest zablokowane.', $profile);
            return;
        }

        // Nowy identyfikator po zmianie poziomu zaufania (session fixation); w sesji tylko id i podstawowe dane
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user->getId();
        $_SESSION['user_name'] = $user->getName();
        $_SESSION['user_role'] = $user->getRole();
        $_SESSION['logged_in_at'] = time();

        $this->redirect(self::HOME_BY_ROLE[$user->getRole()], 303);
    }

    /**
     * POST /logout — czyści dane sesji, ciasteczko i sesję po stronie serwera.
     */
    public function logout(): void
    {
        if (!$this->isCsrfTokenValid($this->postString('csrfToken'))) {
            http_response_code(403);
            exit('Invalid CSRF token');
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }

        session_destroy();
        $this->redirect('/login', 303);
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
