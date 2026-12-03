<?php

declare(strict_types=1);

namespace App\Controller;

use App\Validator\ComplaintValidator;
use App\Validator\SettlementValidator;
use App\Validator\Validator;

final class ComplaintController extends StorePanelController
{
    private const CONSIDERATION_DAYS = 14;

    /** Rejestr reklamacji z filtrami (ALP / GROM). */
    public function index(): void
    {
        $source = $this->queryString('source', 'alp') === 'grom' ? 'grom' : 'alp';
        $filter = $this->queryString('filter', 'all');

        $this->renderStore('complaints', [
            'pageTitle' => 'Rejestr reklamacji',
            'source' => $source,
            'activeFilter' => $filter,
            'summary' => $this->repository->listSummary(),
            'filters' => $this->repository->listFilters(),
            'complaints' => $this->repository->complaints(),
            'totalCount' => 18,
            'createdNumber' => $this->createdNumber(),
            'finalizedNumber' => $this->finalizedNumber(),
        ], $source);
    }

    /** GET /complaints/new — formularz przyjęcia nowej reklamacji. */
    public function create(): void
    {
        $this->renderComplaintForm();
    }

    /**
     * POST /complaints — przyjęcie reklamacji (wzorzec Post/Redirect/Get).
     * Błędy → 422 + ten sam formularz; sukces → 303 na listę albo do wydruku.
     */
    public function store(): void
    {
        $old = [
            'protocol_number' => $this->postString('protocol_number'),
            'source' => $this->postString('source'),
            'customer_name' => $this->postString('customer_name'),
            'customer_phone' => $this->postString('customer_phone'),
            'customer_email' => $this->postString('customer_email'),
            'customer_address' => $this->postString('customer_address'),
            'purchase_date' => $this->postString('purchase_date'),
            'receipt_number' => $this->postString('receipt_number'),
            'price' => $this->postString('price'),
            'assortment' => $this->postString('assortment'),
            'manufacturer_code' => $this->postString('manufacturer_code'),
            'manufacturer' => $this->postString('manufacturer'),
            'size' => $this->postString('size'),
            'optima_code' => $this->postString('optima_code'),
            'product_name' => $this->postString('product_name'),
            'damages' => $this->postArray('damages'),
            'description' => $this->postString('description'),
            'claim_type' => $this->postString('claim_type'),
            'bank_account' => $this->postString('bank_account'),
            'employee' => $this->postString('employee'),
            'employee_other' => $this->postString('employee_other'),
            'print_protocol' => $this->postString('print_protocol'),
        ];

        $validator = new ComplaintValidator(
            array_keys($this->repository->complaintSources()),
            array_keys($this->repository->assortments()),
            array_keys($this->repository->commonDamages()),
            array_keys($this->repository->claimTypes()),
            $this->repository->employees(),
        );
        $errors = $validator->validate($old);

        if ($errors !== []) {
            http_response_code(422);
            $this->renderComplaintForm($old, $errors);
            return;
        }

        // TODO lab 7: zapis reklamacji w PostgreSQL (INSERT … RETURNING id).
        if ($old['print_protocol'] === '1') {
            // TODO lab 7: ID nowo zapisanej reklamacji zamiast pierwszej z danych przykładowych.
            $id = (int) array_key_first($this->repository->complaints());
            $this->redirect('/complaints/' . $id . '/print', 303);
            return;
        }

        $this->redirect('/complaints?created=' . urlencode($old['protocol_number']), 303);
    }

    /** GET /complaints/{id}/finalize — finalizacja: wydanie towaru / rozliczenie z klientem. */
    public function finalize(int $id): void
    {
        $complaint = $this->repository->find($id);

        if ($complaint === null) {
            $this->renderNotFound();
            return;
        }

        $this->renderFinalizeForm($complaint);
    }

    /** POST /complaints/{id}/finalize — zapis rozliczenia (PRG). */
    public function settle(int $id): void
    {
        $complaint = $this->repository->find($id);

        if ($complaint === null) {
            $this->renderNotFound();
            return;
        }

        $old = [
            'settlement' => $this->postString('settlement'),
            'employee' => $this->postString('employee'),
            'employee_other' => $this->postString('employee_other'),
            'settled_at' => $this->postString('settled_at'),
        ];

        $validator = new SettlementValidator(
            array_keys($this->repository->settlementOptions()),
            $this->repository->employees(),
            $complaint['receivedAt'],
        );
        $errors = $validator->validate($old);

        if ($errors !== []) {
            http_response_code(422);
            $this->renderFinalizeForm($complaint, $old, $errors);
            return;
        }

        // TODO lab 7: zapis rozliczenia i zmiana statusu reklamacji w bazie.
        $this->redirect('/complaints?finalized=' . $id, 303);
    }

    /** Podgląd formularza A4 do wydruku. */
    public function print(int $id): void
    {
        $complaint = $this->repository->find($id);

        if ($complaint === null) {
            $this->renderNotFound();
            return;
        }

        $this->render('complaint-print', [
            'pageTitle' => 'Wydruk zgłoszenia ' . $complaint['number'],
            'complaint' => $complaint,
            'store' => $this->repository->store(),
            'claimOptions' => ['Naprawa', 'Wymiana na nowy', 'Zwrot gotówki', 'Obniżenie ceny'],
        ], 'base');
    }

    /** Widok mobilny: lista reklamacji dla pracownika sklepu. */
    public function mobileIndex(): void
    {
        $this->render('mobile/complaints', [
            'pageTitle' => 'Lista reklamacji',
            'store' => $this->repository->store(),
            'complaints' => $this->repository->complaints(),
            'totalCount' => 142,
        ], 'base');
    }

    /**
     * Wspólne dane formularza przyjęcia — dla GET (puste $old/$errors) i po błędach walidacji.
     */
    private function renderComplaintForm(array $old = [], array $errors = []): void
    {
        $receivedAt = new \DateTimeImmutable('now', Validator::timezone());
        $store = $this->repository->store();
        $nextId = 106; // TODO lab 7: kolejny numer z bazy danych

        $this->renderStore('complaint-form', [
            'pageTitle' => ($errors !== [] ? 'Popraw błędy: ' : '') . 'Nowe zgłoszenie reklamacyjne',
            'protocolNumber' => sprintf('%s/%s/%d', $store['prefix'], $receivedAt->format('Y'), $nextId),
            'receivedAt' => $receivedAt,
            'deadline' => $receivedAt->modify('+' . self::CONSIDERATION_DAYS . ' days'),
            'considerationDays' => self::CONSIDERATION_DAYS,
            'sources' => $this->repository->complaintSources(),
            'assortments' => $this->repository->assortments(),
            'commonDamages' => $this->repository->commonDamages(),
            'claimTypes' => $this->repository->claimTypes(),
            'employees' => $this->repository->employees(),
            'old' => $old,
            'errors' => $errors,
        ], 'new');
    }

    private function renderFinalizeForm(array $complaint, array $old = [], array $errors = []): void
    {
        $this->renderStore('complaint-finalize', [
            'pageTitle' => ($errors !== [] ? 'Popraw błędy: ' : '') . 'Finalizacja reklamacji ' . $complaint['number'],
            'complaint' => $complaint,
            'settlementOptions' => $this->repository->settlementOptions(),
            'employees' => $this->repository->employees(),
            'now' => new \DateTimeImmutable('now', Validator::timezone()),
            'old' => $old,
            'errors' => $errors,
        ], 'alp');
    }

    /** Numer protokołu z ?created=… (po udanym POST /complaints); zły format → null. */
    private function createdNumber(): ?string
    {
        $number = $this->queryString('created');

        return ComplaintValidator::isProtocolNumber($number) ? $number : null;
    }

    /** Numer reklamacji z ?finalized={id} (po udanym POST /complaints/{id}/finalize). */
    private function finalizedNumber(): ?string
    {
        $id = $this->queryString('finalized');

        if (!ctype_digit($id)) {
            return null;
        }

        return $this->repository->find((int) $id)['number'] ?? null;
    }
}
