<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\User;
use App\Validator\TaskNumberValidator;

final class DefaultController extends StorePanelController
{
    /** Strona główna panelu sklepu: „Co dziś do zrobienia”. */
    public function index(): void
    {
        $this->requireRole(User::ROLE_STORE, User::ROLE_ADMIN);

        $this->renderToday();
    }

    /** POST /complaints/notify — oznaczenie zadania z listy „wrócone z magazynu” jako wykonanego (PRG). */
    public function markNotified(): void
    {
        $this->requireRole(User::ROLE_STORE, User::ROLE_ADMIN);

        $number = $this->postString('number');
        $taskNumbers = array_column($this->repository->returnedToday(), 'number');

        $errors = (new TaskNumberValidator($taskNumbers))->validate(['number' => $number]);

        if ($errors !== []) {
            // Ukryte pole spoza listy zadań → błędne żądanie (400), a nie błąd formularza
            http_response_code(400);
            $this->renderToday($errors['number']);
            return;
        }

        // TODO lab 7: zapis statusu powiadomienia w bazie.
        $this->redirect('/?notified=' . urlencode($number), 303);
    }

    public function notFound(): void
    {
        $this->renderNotFound();
    }

    /** Strona błędu 500 — wywoływana z public/index.php po nieobsłużonym wyjątku. */
    public function serverError(): void
    {
        $this->renderServerError();
    }

    private function renderToday(?string $error = null): void
    {
        $today = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Warsaw'));
        $returned = $this->repository->returnedToday();
        $notified = $this->queryString('notified');

        $this->renderStore('today', [
            'pageTitle' => ($error !== null ? 'Błąd: ' : '') . 'Co dziś do zrobienia',
            'today' => $today,
            'summary' => $this->repository->todaySummary(),
            'urgent' => array_filter(
                $this->repository->complaints(),
                static fn (array $complaint): bool => $complaint['daysLeft'] <= 1,
            ),
            'returned' => $returned,
            'error' => $error,
            'notifiedNumber' => in_array($notified, array_column($returned, 'number'), true) ? $notified : null,
        ], 'today');
    }
}
