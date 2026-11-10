<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\FakeComplaintRepository;

/** Panel rzeczoznawcy w magazynie Gromadzka (GROM). */
final class ExpertController extends AppController
{
    private FakeComplaintRepository $repository;

    public function __construct()
    {
        $this->repository = new FakeComplaintRepository();
    }

    public function index(): void
    {
        $this->render('expert', [
            'pageTitle' => 'Panel rzeczoznawcy',
            'activeNav' => 'queue',
            'warehouse' => $this->repository->warehouse(),
            'kpis' => $this->repository->expertKpis(),
            'current' => $this->repository->find(92),
            'verdicts' => $this->repository->verdicts(),
            'queue' => $this->repository->expertQueue(),
            'queueTotal' => 9,
            'today' => new \DateTimeImmutable('now', new \DateTimeZone('Europe/Warsaw')),
        ], 'expert');
    }

    /** Widok mobilny: szybka ocena reklamacji przez rzeczoznawcę. */
    public function mobileVerdict(int $id): void
    {
        $complaint = $this->repository->find($id);

        if ($complaint === null) {
            $this->renderNotFound();
            return;
        }

        $this->render('mobile/expert-verdict', [
            'pageTitle' => 'Ocena rzeczoznawcy ' . $complaint['number'],
            'complaint' => $complaint,
            'verdicts' => $this->repository->verdicts(),
            'queueLeft' => 3,
            'today' => new \DateTimeImmutable('now', new \DateTimeZone('Europe/Warsaw')),
        ], 'base');
    }
}
