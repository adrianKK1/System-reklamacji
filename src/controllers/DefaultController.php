<?php

declare(strict_types=1);

namespace App\Controller;

final class DefaultController extends StorePanelController
{
    /** Strona główna panelu sklepu: „Co dziś do zrobienia”. */
    public function index(): void
    {
        $today = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Warsaw'));

        $this->renderStore('today', [
            'pageTitle' => 'Co dziś do zrobienia',
            'today' => $today,
            'summary' => $this->repository->todaySummary(),
            'urgent' => array_filter(
                $this->repository->complaints(),
                static fn (array $complaint): bool => $complaint['daysLeft'] <= 1,
            ),
            'returned' => $this->repository->returnedToday(),
        ], 'today');
    }

    public function notFound(): void
    {
        $this->renderNotFound();
    }
}
