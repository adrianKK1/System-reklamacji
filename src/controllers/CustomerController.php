<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\FakeComplaintRepository;

/** Widoki dla klienta – otwierane po zeskanowaniu kodu QR z protokołu. */
final class CustomerController extends AppController
{
    private FakeComplaintRepository $repository;

    public function __construct()
    {
        $this->repository = new FakeComplaintRepository();
    }

    public function status(int $id): void
    {
        $complaint = $this->repository->find($id);

        if ($complaint === null) {
            $this->renderNotFound();
            return;
        }

        $timeline = $this->repository->timeline($id);

        $this->render('mobile/status', [
            'pageTitle' => 'Status reklamacji ' . $complaint['number'],
            'complaint' => $complaint,
            'timeline' => $timeline,
            'currentStep' => count(array_filter($timeline, static fn (array $step): bool => $step['done'])),
            'store' => $this->repository->store(),
        ], 'base');
    }

    public function decision(int $id): void
    {
        $complaint = $this->repository->find($id);

        if ($complaint === null) {
            $this->renderNotFound();
            return;
        }

        $this->render('mobile/decision', [
            'pageTitle' => 'Decyzja w sprawie ' . $complaint['number'],
            'complaint' => $complaint,
            'decidedAt' => new \DateTimeImmutable('2026-11-04'),
            'store' => $this->repository->store(),
            'finalizeOptions' => [
                'Zwrot środków' => 'Możesz odebrać zwrot gotówki lub zwrot na kartę płatniczą bezpośrednio w kasie.',
                'Wymiana na inny sprzęt' => 'Możesz wymienić buty na dowolny inny model dostępny w sklepie (z dopłatą lub zwrotem różnicy w cenie).',
            ],
        ], 'base');
    }
}
