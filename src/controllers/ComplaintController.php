<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;
use App\Model\Complaint;
use App\Model\User;
use App\Repository\ComplaintRepository;
use App\Validator\ComplaintValidator;
use App\Validator\SettlementValidator;
use App\Validator\Validator;

final class ComplaintController extends StorePanelController
{
    private const DEFAULT_PER_PAGE = 25;
    private const MAX_QUERY_LENGTH = 100;

    /** Reklamacje z PostgreSQL (lab 7). Słowniki i dane sklepu nadal z $this->repository (Fake). */
    private ComplaintRepository $complaints;

    /**
     * Repozytorium można przekazać z zewnątrz (np. w teście). Router tworzy kontroler bez argumentów,
     * więc wtedy składamy je tutaj: Database → PDO → ComplaintRepository.
     */
    public function __construct(?ComplaintRepository $complaints = null)
    {
        parent::__construct();
        $this->complaints = $complaints ?? new ComplaintRepository((new Database())->connect());
    }

    /** Rejestr reklamacji z filtrami (ALP / GROM). */
    public function index(): void
    {
        $this->requireRole(User::ROLE_STORE, User::ROLE_ADMIN);

        $filters = $this->readListFilters();
        $allComplaints = $this->complaints->findAll();
        $complaints = $this->applyListFilters($allComplaints, $filters);

        $this->renderStore('complaints', [
            'pageTitle' => 'Rejestr reklamacji',
            'source' => $filters['source'],
            'activeFilter' => $filters['filter'],
            'query' => $filters,
            'filterNotice' => $filters['notice'],
            'isFiltered' => count($complaints) !== count($allComplaints),
            'perPageOptions' => $this->repository->perPageOptions(),
            'summary' => $this->repository->listSummary(),
            'filters' => $this->repository->listFilters(),
            'complaints' => array_slice($complaints, 0, $filters['per_page']),
            'matchedCount' => count($complaints),
            'totalCount' => count($allComplaints),
            'sources' => $this->repository->complaintSources(),
            'now' => new \DateTimeImmutable('now', Validator::timezone()),
            'createdNumber' => $this->createdNumber(),
            'finalizedNumber' => $this->finalizedNumber(),
        ], $filters['source']);
    }

    /** GET /complaints/new — formularz przyjęcia nowej reklamacji. */
    public function create(): void
    {
        $this->requireRole(User::ROLE_STORE, User::ROLE_ADMIN);

        $this->renderComplaintForm();
    }

    /**
     * POST /complaints — przyjęcie reklamacji (wzorzec Post/Redirect/Get).
     * Błędy → 422 + ten sam formularz; sukces → 303 na listę albo do wydruku.
     */
    public function store(): void
    {
        $this->requireRole(User::ROLE_STORE, User::ROLE_ADMIN);

        $old = [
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

        // Numer protokołu z formularza był tylko podglądem — prawdziwy wynika z id nadanego przez bazę
        $complaint = $this->complaintFromForm($old);
        $this->complaints->save($complaint);

        if ($old['print_protocol'] === '1') {
            $this->redirect(
                '/complaints/' . $complaint->getId() . '/print?created=' . urlencode((string) $complaint->getNumber()),
                303,
            );
            return;
        }

        $this->redirect('/complaints?created=' . urlencode((string) $complaint->getNumber()), 303);
    }

    /** GET /complaints/{id}/finalize — finalizacja: wydanie towaru / rozliczenie z klientem. */
    public function finalize(int $id): void
    {
        $this->requireRole(User::ROLE_STORE, User::ROLE_ADMIN);

        $complaint = $this->complaints->find($id);

        if ($complaint === null) {
            $this->renderNotFound();
            return;
        }

        if (!$complaint->canBeSettled()) {
            // Brak werdyktu albo już rozliczona — nie ma czego finalizować
            $this->redirect('/complaints', 303);
            return;
        }

        $this->renderFinalizeForm($complaint);
    }

    /** POST /complaints/{id}/finalize — zapis rozliczenia (PRG). */
    public function settle(int $id): void
    {
        $this->requireRole(User::ROLE_STORE, User::ROLE_ADMIN);

        $complaint = $this->complaints->find($id);

        if ($complaint === null) {
            $this->renderNotFound();
            return;
        }

        if (!$complaint->canBeSettled()) {
            $this->redirect('/complaints', 303);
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
            // Pole datetime-local ma dokładność do minuty, a created_at z bazy ma sekundy —
            // bez obcięcia rozliczenie w tej samej minucie co przyjęcie byłoby "wcześniejsze"
            self::toMinute($complaint->getCreatedAt() ?? new \DateTimeImmutable('now', Validator::timezone())),
        );
        $errors = $validator->validate($old);

        if ($errors !== []) {
            http_response_code(422);
            $this->renderFinalizeForm($complaint, $old, $errors);
            return;
        }

        $complaint->settle($old['settlement']);
        $this->complaints->update($complaint);

        $this->redirect('/complaints?finalized=' . $id, 303);
    }

    /** Podgląd formularza A4 do wydruku. */
    public function print(int $id): void
    {
        $this->requireRole(User::ROLE_STORE, User::ROLE_ADMIN);

        $complaint = $this->complaints->find($id);

        if ($complaint === null) {
            $this->renderNotFound();
            return;
        }

        // Baner "Przyjęto…" tylko po zapisie i tylko dla numeru tej właśnie reklamacji
        $createdNumber = $this->createdNumber();

        $this->render('complaint-print', [
            'pageTitle' => 'Wydruk zgłoszenia ' . $complaint->getNumber(),
            'complaint' => $complaint,
            'justCreated' => $createdNumber !== null && $createdNumber === $complaint->getNumber(),
            'store' => $this->repository->store(),
            'claimTypes' => $this->repository->claimTypes(),
            'commonDamages' => $this->repository->commonDamages(),
        ], 'base');
    }

    /** Widok mobilny: lista reklamacji dla pracownika sklepu. */
    public function mobileIndex(): void
    {
        $this->requireRole(User::ROLE_STORE, User::ROLE_ADMIN);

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
        // Numeru protokołu nie pokazujemy przed zapisem — nadaje go baza i trafia on na wydruk.
        $this->renderStore('complaint-form', [
            'pageTitle' => ($errors !== [] ? 'Popraw błędy: ' : '') . 'Nowe zgłoszenie reklamacyjne',
            'receivedAt' => $receivedAt,
            'deadline' => $receivedAt->modify('+' . Complaint::CONSIDERATION_DAYS . ' days'),
            'considerationDays' => Complaint::CONSIDERATION_DAYS,
            'sources' => $this->repository->complaintSources(),
            'assortments' => $this->repository->assortments(),
            'commonDamages' => $this->repository->commonDamages(),
            'claimTypes' => $this->repository->claimTypes(),
            'employees' => $this->repository->employees(),
            'old' => $old,
            'errors' => $errors,
        ], 'new');
    }

    /**
     * Zwalidowane dane formularza → nowy obiekt Complaint (bez id — nada go baza).
     *
     * @param array<string, string|string[]> $old
     */
    private function complaintFromForm(array $old): Complaint
    {
        $purchaseDate = Validator::parseDate($old['purchase_date']);
        if ($purchaseDate === null) {
            throw new \LogicException('Data zakupu powinna być już zwalidowana.');
        }

        return new Complaint(
            id: null,
            source: $old['source'],
            customerName: $old['customer_name'],
            customerPhone: $old['customer_phone'],
            customerEmail: $old['customer_email'],
            customerAddress: self::nullIfEmpty($old['customer_address']),
            bankAccount: self::nullIfEmpty($old['bank_account']),
            productName: self::nullIfEmpty($old['product_name']),
            manufacturer: self::nullIfEmpty($old['manufacturer']),
            manufacturerCode: $old['manufacturer_code'],
            optimaCode: self::nullIfEmpty($old['optima_code']),
            size: self::nullIfEmpty($old['size']),
            assortment: $old['assortment'],
            price: str_replace(',', '.', $old['price']),
            receiptNumber: $old['receipt_number'],
            purchaseDate: $purchaseDate,
            damages: array_values($old['damages']),
            description: self::nullIfEmpty($old['description']),
            claimType: $old['claim_type'],
            employee: $old['employee'] === 'other' ? $old['employee_other'] : $old['employee'],
        );
    }

    private static function nullIfEmpty(string $value): ?string
    {
        return $value === '' ? null : $value;
    }

    private static function toMinute(\DateTimeImmutable $date): \DateTimeImmutable
    {
        return $date->setTime((int) $date->format('H'), (int) $date->format('i'));
    }

    private function renderFinalizeForm(Complaint $complaint, array $old = [], array $errors = []): void
    {
        $this->renderStore('complaint-finalize', [
            'pageTitle' => ($errors !== [] ? 'Popraw błędy: ' : '') . 'Finalizacja reklamacji ' . $complaint->getNumber(),
            'complaint' => $complaint,
            'settlementOptions' => $this->repository->settlementOptions(),
            'employees' => $this->repository->employees(),
            'now' => new \DateTimeImmutable('now', Validator::timezone()),
            'old' => $old,
            'errors' => $errors,
        ], 'alp');
    }

    /**
     * Parametry GET rejestru. Niepoprawne wartości są ignorowane (zastępowane domyślnymi),
     * żeby zły adres nigdy nie kończył się błędem 500.
     *
     * @return array{source: string, filter: string, q: string, from: string, to: string, per_page: int, notice: ?string}
     */
    private function readListFilters(): array
    {
        $notice = null;

        $filter = $this->queryString('filter', 'all');
        if (!array_key_exists($filter, $this->repository->listFilters())) {
            $filter = 'all';
        }

        $q = $this->queryString('q');
        if (mb_strlen($q, 'UTF-8') > self::MAX_QUERY_LENGTH) {
            $q = mb_substr($q, 0, self::MAX_QUERY_LENGTH, 'UTF-8');
            $notice = 'Wyszukiwana fraza została skrócona do ' . self::MAX_QUERY_LENGTH . ' znaków.';
        }

        $from = $this->queryString('from');
        $to = $this->queryString('to');
        $fromDate = Validator::parseDate($from);
        $toDate = Validator::parseDate($to);

        if (($from !== '' && $fromDate === null) || ($to !== '' && $toDate === null)) {
            $notice = 'Pominięto niepoprawną datę w filtrze.';
        }

        if ($fromDate !== null && $toDate !== null && $fromDate > $toDate) {
            $notice = 'Data „od” jest późniejsza niż data „do” — pominięto zakres dat.';
            $fromDate = $toDate = null;
        }

        $perPage = $this->queryString('per_page', (string) self::DEFAULT_PER_PAGE);
        $perPage = ctype_digit($perPage) && in_array((int) $perPage, $this->repository->perPageOptions(), true)
            ? (int) $perPage
            : self::DEFAULT_PER_PAGE;

        return [
            'source' => $this->queryString('source', 'alp') === 'grom' ? 'grom' : 'alp',
            'filter' => $filter,
            'q' => $q,
            'from' => $fromDate?->format(Validator::DATE_FORMAT) ?? '',
            'to' => $toDate?->format(Validator::DATE_FORMAT) ?? '',
            'per_page' => $perPage,
            'notice' => $notice,
        ];
    }

    /**
     * Filtrowanie listy w PHP (TODO lab 8: zapytanie SQL z WHERE w repozytorium).
     *
     * @param list<Complaint> $complaints
     * @return list<Complaint>
     */
    private function applyListFilters(array $complaints, array $filters): array
    {
        $q = mb_strtolower($filters['q'], 'UTF-8');
        // Fraza z samych cyfr (np. "501 234") szuka też w telefonie, niezależnie od spacji i +48
        $isPhoneQuery = preg_match('~^[\d\s+\-]{3,}$~', $q) === 1;
        $qDigits = preg_replace('~\D~', '', $q) ?? '';

        return array_values(array_filter($complaints, static function (Complaint $complaint) use ($filters, $q, $isPhoneQuery, $qDigits): bool {
            $receivedDate = $complaint->getCreatedAt()?->format(Validator::DATE_FORMAT) ?? '';

            if ($filters['from'] !== '' && $receivedDate < $filters['from']) {
                return false;
            }

            if ($filters['to'] !== '' && $receivedDate > $filters['to']) {
                return false;
            }

            if ($q === '') {
                return true;
            }

            $phoneDigits = preg_replace('~\D~', '', $complaint->getCustomerPhone()) ?? '';

            return str_contains(mb_strtolower((string) $complaint->getNumber(), 'UTF-8'), $q)
                || str_contains(mb_strtolower($complaint->getCustomerName(), 'UTF-8'), $q)
                || ($isPhoneQuery && $qDigits !== '' && str_contains($phoneDigits, $qDigits));
        }));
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

        return $this->complaints->find((int) $id)?->getNumber();
    }
}
