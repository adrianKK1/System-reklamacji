<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;
use App\Model\Complaint;
use App\Model\User;
use App\Repository\ComplaintRepository;
use App\Repository\FakeComplaintRepository;
use App\Validator\Validator;
use App\Validator\VerdictValidator;

/** Panel rzeczoznawcy w magazynie Gromadzka (GROM). */
final class ExpertController extends AppController
{
    /** Słowniki, KPI i kolejka przykładowa (dane jeszcze nie z bazy). */
    private FakeComplaintRepository $repository;

    /** Reklamacje z PostgreSQL (lab 7). */
    private ComplaintRepository $complaints;

    public function __construct(?ComplaintRepository $complaints = null)
    {
        $this->repository = new FakeComplaintRepository();
        $this->complaints = $complaints ?? new ComplaintRepository((new Database())->connect());
    }

    /** Panel: pierwsza w kolejce jest najstarsza reklamacja czekająca na werdykt. */
    public function index(): void
    {
        $this->requireRole(User::ROLE_EXPERT, User::ROLE_ADMIN);

        $this->renderPanel($this->firstInQueue());
    }

    /** POST /expert/{id}/verdict — werdykt z panelu (PRG). */
    public function storeVerdict(int $id): void
    {
        $this->requireRole(User::ROLE_EXPERT, User::ROLE_ADMIN);

        $complaint = $this->complaints->find($id);

        if ($complaint === null) {
            $this->renderNotFound();
            return;
        }

        if (!$complaint->canReceiveVerdict()) {
            // Werdykt już wydany (np. drugi raz wysłany formularz) — wracamy do kolejki
            $this->redirect('/expert', 303);
            return;
        }

        $old = [
            'verdict' => $this->postString('verdict'),
            'decided_at' => $this->postString('decided_at'),
            'returned_at' => $this->postString('returned_at'),
            'repair_sent_at' => $this->postString('repair_sent_at'),
            'repair_returned_at' => $this->postString('repair_returned_at'),
            'justification' => $this->postString('justification'),
        ];

        $errors = (new VerdictValidator(array_keys($this->repository->verdicts())))->validate($old);

        if ($errors !== []) {
            http_response_code(422);
            $this->renderPanel($complaint, $old, $errors);
            return;
        }

        // TODO: data decyzji i uzasadnienie — osobna tabela ekspertyz w kolejnych labach
        $complaint->recordVerdict($old['verdict']);
        $this->complaints->update($complaint);

        $this->redirect('/expert?verdict=' . $id, 303);
    }

    /** Widok mobilny: szybka ocena reklamacji przez rzeczoznawcę. */
    public function mobileVerdict(int $id): void
    {
        $this->requireRole(User::ROLE_EXPERT, User::ROLE_ADMIN);

        $complaint = $this->complaints->find($id);

        if ($complaint === null) {
            $this->renderNotFound();
            return;
        }

        $this->renderMobileVerdict($complaint, saved: $this->queryString('saved') === '1');
    }

    /** POST /m/expert/{id} — werdykt z telefonu (PRG). */
    public function storeMobileVerdict(int $id): void
    {
        $this->requireRole(User::ROLE_EXPERT, User::ROLE_ADMIN);

        $complaint = $this->complaints->find($id);

        if ($complaint === null) {
            $this->renderNotFound();
            return;
        }

        if (!$complaint->canReceiveVerdict()) {
            $this->redirect('/m/expert/' . $id, 303);
            return;
        }

        $old = [
            'verdict' => $this->postString('verdict'),
            'repair_sent_at' => $this->postString('repair_sent_at'),
            'repair_returned_at' => $this->postString('repair_returned_at'),
            'justification' => $this->postString('justification'),
        ];

        $errors = (new VerdictValidator(array_keys($this->repository->verdicts()), mobile: true))->validate($old);

        if ($errors !== []) {
            http_response_code(422);
            $this->renderMobileVerdict($complaint, $old, $errors);
            return;
        }

        $complaint->recordVerdict($old['verdict']);
        $this->complaints->update($complaint);

        $this->redirect('/m/expert/' . $id . '?saved=1', 303);
    }

    private function firstInQueue(): ?Complaint
    {
        return $this->complaints->findByStatus('expert')[0] ?? null;
    }

    private function renderPanel(?Complaint $current, array $old = [], array $errors = []): void
    {
        $verdictId = $this->queryString('verdict');
        $savedNumber = ctype_digit($verdictId) ? $this->complaints->find((int) $verdictId)?->getNumber() : null;

        $this->render('expert', [
            'pageTitle' => ($errors !== [] ? 'Popraw błędy: ' : '') . 'Panel rzeczoznawcy',
            'activeNav' => 'queue',
            'warehouse' => $this->repository->warehouse(),
            'kpis' => $this->repository->expertKpis(),
            'current' => $current,
            'claimTypes' => $this->repository->claimTypes(),
            'commonDamages' => $this->repository->commonDamages(),
            'verdicts' => $this->repository->verdicts(),
            'queue' => $this->repository->expertQueue(),
            'queueTotal' => 9,
            'today' => new \DateTimeImmutable('now', Validator::timezone()),
            'savedNumber' => $savedNumber,
            'old' => $old,
            'errors' => $errors,
        ], 'expert');
    }

    private function renderMobileVerdict(Complaint $complaint, array $old = [], array $errors = [], bool $saved = false): void
    {
        $this->render('mobile/expert-verdict', [
            'pageTitle' => ($errors !== [] ? 'Popraw błędy: ' : '') . 'Ocena rzeczoznawcy ' . $complaint->getNumber(),
            'complaint' => $complaint,
            'claimTypes' => $this->repository->claimTypes(),
            'commonDamages' => $this->repository->commonDamages(),
            'verdicts' => $this->repository->verdicts(),
            'queueLeft' => 3,
            'today' => new \DateTimeImmutable('now', Validator::timezone()),
            'saved' => $saved,
            'old' => $old,
            'errors' => $errors,
        ], 'base');
    }
}
