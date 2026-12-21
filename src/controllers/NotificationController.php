<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\User;
use App\Repository\FakeComplaintRepository;
use App\Validator\TaskNumberValidator;

/** Telefon sklepowy: powiadomienia SMS dla klientów. */
final class NotificationController extends AppController
{
    private FakeComplaintRepository $repository;

    public function __construct()
    {
        $this->repository = new FakeComplaintRepository();
    }

    public function sms(): void
    {
        $this->requireRole(User::ROLE_STORE, User::ROLE_ADMIN);

        $this->renderSms();
    }

    /** POST /m/sms — oznaczenie zadania SMS jako wysłanego (PRG). */
    public function markSent(): void
    {
        $this->requireRole(User::ROLE_STORE, User::ROLE_ADMIN);

        $number = $this->postString('number');
        $taskNumbers = array_column($this->repository->smsTasks(), 'number');

        $errors = (new TaskNumberValidator($taskNumbers))->validate(['number' => $number]);

        if ($errors !== []) {
            // Pole jest ukryte (nie wpisuje go użytkownik), więc to błędne żądanie, a nie błąd formularza
            http_response_code(400);
            $this->renderSms($errors['number']);
            return;
        }

        // TODO lab 7: zapis statusu powiadomienia w bazie.
        $this->redirect('/m/sms?tab=sent&marked=' . urlencode($number), 303);
    }

    private function renderSms(?string $error = null): void
    {
        $tasks = $this->repository->smsTasks();
        $marked = $this->queryString('marked');

        $this->render('mobile/sms', [
            'pageTitle' => ($error !== null ? 'Błąd: ' : '') . 'Powiadomienia SMS',
            'store' => $this->repository->store(),
            'tasks' => $tasks,
            'sentCount' => 12,
            'tab' => $this->queryString('tab', 'pending') === 'sent' ? 'sent' : 'pending',
            'error' => $error,
            'markedNumber' => in_array($marked, array_column($tasks, 'number'), true) ? $marked : null,
        ], 'base');
    }
}
