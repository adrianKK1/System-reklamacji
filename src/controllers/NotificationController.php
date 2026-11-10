<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\FakeComplaintRepository;

/** Telefon sklepowy: powiadomienia SMS dla klientów. */
final class NotificationController extends AppController
{
    public function sms(): void
    {
        $repository = new FakeComplaintRepository();
        $tasks = $repository->smsTasks();

        $this->render('mobile/sms', [
            'pageTitle' => 'Powiadomienia SMS',
            'store' => $repository->store(),
            'tasks' => $tasks,
            'sentCount' => 12,
            'tab' => ($_GET['tab'] ?? 'pending') === 'sent' ? 'sent' : 'pending',
        ], 'base');
    }
}
