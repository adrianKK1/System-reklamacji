<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\FakeComplaintRepository;
use App\Validator\Validator;
use App\Validator\VerdictValidator;

/** Panel rzeczoznawcy w magazynie Gromadzka (GROM). */
final class ExpertController extends AppController
{
    /** Reklamacja pokazywana jako "pilna #1" w panelu (TODO lab 7: pierwsza z kolejki w bazie). */
    private const CURRENT_COMPLAINT_ID = 92;

    private FakeComplaintRepository $repository;

    public function __construct()
    {
        $this->repository = new FakeComplaintRepository();
    }

    public function index(): void
    {
        $current = $this->repository->find(self::CURRENT_COMPLAINT_ID);

        if ($current === null) {
            $this->renderNotFound();
            return;
        }

        $this->renderPanel($current);
    }

    /** POST /expert/{id}/verdict — werdykt z panelu (PRG). */
    public function storeVerdict(int $id): void
    {
        $complaint = $this->repository->find($id);

        if ($complaint === null) {
            $this->renderNotFound();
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

        // TODO lab 7: zapis werdyktu w bazie i przekazanie na listę powiadomień ALP.
        $this->redirect('/expert?verdict=' . $id, 303);
    }

    /** Widok mobilny: szybka ocena reklamacji przez rzeczoznawcę. */
    public function mobileVerdict(int $id): void
    {
        $complaint = $this->repository->find($id);

        if ($complaint === null) {
            $this->renderNotFound();
            return;
        }

        $this->renderMobileVerdict($complaint, saved: $this->queryString('saved') === '1');
    }

    /** POST /m/expert/{id} — werdykt z telefonu (PRG). */
    public function storeMobileVerdict(int $id): void
    {
        $complaint = $this->repository->find($id);

        if ($complaint === null) {
            $this->renderNotFound();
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

        // TODO lab 7: zapis werdyktu w bazie.
        $this->redirect('/m/expert/' . $id . '?saved=1', 303);
    }

    private function renderPanel(array $current, array $old = [], array $errors = []): void
    {
        $verdictId = $this->queryString('verdict');
        $savedNumber = ctype_digit($verdictId) ? ($this->repository->find((int) $verdictId)['number'] ?? null) : null;

        $this->render('expert', [
            'pageTitle' => ($errors !== [] ? 'Popraw błędy: ' : '') . 'Panel rzeczoznawcy',
            'activeNav' => 'queue',
            'warehouse' => $this->repository->warehouse(),
            'kpis' => $this->repository->expertKpis(),
            'current' => $current,
            'verdicts' => $this->repository->verdicts(),
            'queue' => $this->repository->expertQueue(),
            'queueTotal' => 9,
            'today' => new \DateTimeImmutable('now', Validator::timezone()),
            'savedNumber' => $savedNumber,
            'old' => $old,
            'errors' => $errors,
        ], 'expert');
    }

    private function renderMobileVerdict(array $complaint, array $old = [], array $errors = [], bool $saved = false): void
    {
        $this->render('mobile/expert-verdict', [
            'pageTitle' => ($errors !== [] ? 'Popraw błędy: ' : '') . 'Ocena rzeczoznawcy ' . $complaint['number'],
            'complaint' => $complaint,
            'verdicts' => $this->repository->verdicts(),
            'queueLeft' => 3,
            'today' => new \DateTimeImmutable('now', Validator::timezone()),
            'saved' => $saved,
            'old' => $old,
            'errors' => $errors,
        ], 'base');
    }
}
