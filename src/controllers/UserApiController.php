<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;
use App\Model\User;
use App\Repository\UserRepository;

/**
 * API kont stanowisk (JSON) dla panelu /admin/users.
 */
final class UserApiController extends AppController
{
    private UserRepository $users;

    public function __construct()
    {
        $this->users = new UserRepository((new Database())->connect());
    }

    public function index(): never
    {
        $this->requireAdminApi();
        $this->json(['data' => $this->users->findAllForAdmin()]);
    }

    public function block(int $id): never
    {
        $this->requireAdminApi();
        $this->requireValidCsrfToken();
        $this->rejectOwnAccount($id, 'Nie możesz zablokować własnego konta.');

        try {
            $payload = json_decode((string) file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            $this->json(['error' => 'Niepoprawny JSON.'], 400);
        }

        $isBlocked = is_array($payload) ? ($payload['isBlocked'] ?? null) : null;

        if (!is_bool($isBlocked)) {
            $this->json(['error' => 'Pole isBlocked musi być typu boolean.'], 422);
        }

        if (!$this->users->setBlocked($id, $isBlocked)) {
            $this->json(['error' => 'Konto nie istnieje.'], 404);
        }

        $this->json(['data' => ['id' => $id, 'isBlocked' => $isBlocked]]);
    }

    public function delete(int $id): never
    {
        $this->requireAdminApi();
        $this->requireValidCsrfToken();
        $this->rejectOwnAccount($id, 'Nie możesz usunąć własnego konta.');

        if (!$this->users->delete($id)) {
            $this->json(['error' => 'Konto nie istnieje.'], 404);
        }

        $this->noContent();
    }

    /** Nie requireRole(): API odpowiada 403 w JSON, bez przekierowania na /login i bez HTML. */
    private function requireAdminApi(): void
    {
        if (($_SESSION['user_role'] ?? '') !== User::ROLE_ADMIN) {
            $this->json(['error' => 'Brak dostępu.'], 403);
        }
    }

    private function requireValidCsrfToken(): void
    {
        if (!$this->isCsrfTokenValid($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) {
            $this->json(['error' => 'Niepoprawny token CSRF.'], 403);
        }
    }

    private function rejectOwnAccount(int $id, string $message): void
    {
        if ($id === $_SESSION['user_id']) {
            $this->json(['error' => $message], 422);
        }
    }
}
