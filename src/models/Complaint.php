<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Reklamacja — jeden wiersz tabeli complaints. Model nie zna PDO ani SQL
 * (mapowaniem zajmuje się ComplaintRepository), za to pilnuje reguł domeny:
 * numer protokołu, termin 14 dni i przejścia statusów.
 */
final class Complaint
{
    public const NUMBER_PREFIX = 'ALP';
    public const CONSIDERATION_DAYS = 14;

    /** Status => etykieta (te same wartości co CHECK complaints_status_check). */
    public const STATUSES = [
        'expert' => 'U rzeczoznawcy',
        'repair' => 'Gotowe po naprawie',
        'ready' => 'Gotowe do wydania',
        'pickup' => 'Oczekuje na odbiór (odrzucona)',
        'closed' => 'Zakończona',
    ];

    /** Werdykt => etykieta (CHECK complaints_verdict_check). */
    public const VERDICTS = [
        'accepted' => 'Zasadna',
        'rejected' => 'Odrzucona',
        'repair' => 'Szewc (naprawa)',
    ];

    /** Status, w który przechodzi reklamacja po werdykcie rzeczoznawcy. */
    private const STATUS_AFTER_VERDICT = [
        'accepted' => 'ready',
        'rejected' => 'pickup',
        'repair' => 'repair',
    ];

    /**
     * @param list<string> $damages klucze usterek zaznaczonych z listy
     * @param string       $price   kwota jako tekst ("499.99") — NUMERIC z bazy bez zaokrągleń float
     */
    public function __construct(
        private ?int $id,
        private string $source,
        private string $customerName,
        private string $customerPhone,
        private string $customerEmail,
        private ?string $customerAddress,
        private ?string $bankAccount,
        private ?string $productName,
        private ?string $manufacturer,
        private string $manufacturerCode,
        private ?string $optimaCode,
        private ?string $size,
        private string $assortment,
        private string $price,
        private string $receiptNumber,
        private DateTimeImmutable $purchaseDate,
        private array $damages,
        private ?string $description,
        private string $claimType,
        private string $employee,
        private string $status = 'expert',
        private ?string $verdict = null,
        private ?string $settlement = null,
        private ?DateTimeImmutable $createdAt = null,
        private ?DateTimeImmutable $updatedAt = null,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    /** Daty nadane przez bazę przy INSERT (DEFAULT CURRENT_TIMESTAMP). */
    public function setTimestamps(DateTimeImmutable $createdAt, DateTimeImmutable $updatedAt): void
    {
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    /** Numer protokołu, np. ALP/2026/007 — wyliczany z id i roku przyjęcia. */
    public function getNumber(): ?string
    {
        if ($this->id === null) {
            return null;
        }

        $year = ($this->createdAt ?? new DateTimeImmutable())->format('Y');

        return sprintf('%s/%s/%03d', self::NUMBER_PREFIX, $year, $this->id);
    }

    public function getSource(): string
    {
        return $this->source;
    }

    public function getCustomerName(): string
    {
        return $this->customerName;
    }

    public function getCustomerPhone(): string
    {
        return $this->customerPhone;
    }

    public function getCustomerEmail(): string
    {
        return $this->customerEmail;
    }

    public function getCustomerAddress(): ?string
    {
        return $this->customerAddress;
    }

    public function getBankAccount(): ?string
    {
        return $this->bankAccount;
    }

    public function getProductName(): ?string
    {
        return $this->productName;
    }

    public function getManufacturer(): ?string
    {
        return $this->manufacturer;
    }

    public function getManufacturerCode(): string
    {
        return $this->manufacturerCode;
    }

    public function getOptimaCode(): ?string
    {
        return $this->optimaCode;
    }

    public function getSize(): ?string
    {
        return $this->size;
    }

    public function getAssortment(): string
    {
        return $this->assortment;
    }

    public function getPrice(): string
    {
        return $this->price;
    }

    public function getReceiptNumber(): string
    {
        return $this->receiptNumber;
    }

    public function getPurchaseDate(): DateTimeImmutable
    {
        return $this->purchaseDate;
    }

    /** @return list<string> */
    public function getDamages(): array
    {
        return $this->damages;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getClaimType(): string
    {
        return $this->claimType;
    }

    public function getEmployee(): string
    {
        return $this->employee;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getStatusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getVerdict(): ?string
    {
        return $this->verdict;
    }

    public function getVerdictLabel(): string
    {
        return $this->verdict === null ? 'W trakcie (GROM)' : (self::VERDICTS[$this->verdict] ?? $this->verdict);
    }

    public function getSettlement(): ?string
    {
        return $this->settlement;
    }

    public function getCreatedAt(): ?DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?DateTimeImmutable
    {
        return $this->updatedAt;
    }

    /** Ustawowy termin rozpatrzenia: 14 dni od przyjęcia. */
    public function getDeadline(): ?DateTimeImmutable
    {
        return $this->createdAt?->modify('+' . self::CONSIDERATION_DAYS . ' days');
    }

    /** Pełne dni do terminu (0, gdy termin minął). */
    public function getDaysLeft(DateTimeImmutable $now): int
    {
        $deadline = $this->getDeadline();

        if ($deadline === null || $deadline <= $now) {
            return 0;
        }

        return (int) $now->diff($deadline)->days;
    }

    /** Werdykt wydaje się raz — gdy reklamacja czeka u rzeczoznawcy. */
    public function canReceiveVerdict(): bool
    {
        return $this->status === 'expert';
    }

    /** Werdykt rzeczoznawcy zmienia też status (zasadna → do wydania, odrzucona → do odbioru, szewc → naprawa). */
    public function recordVerdict(string $verdict): void
    {
        if (!$this->canReceiveVerdict()) {
            throw new \LogicException('Reklamacja nie czeka na werdykt rzeczoznawcy.');
        }

        if (!array_key_exists($verdict, self::STATUS_AFTER_VERDICT)) {
            throw new InvalidArgumentException('Nieznany werdykt: ' . $verdict);
        }

        $this->verdict = $verdict;
        $this->status = self::STATUS_AFTER_VERDICT[$verdict];
    }

    /** Rozliczyć i wydać towar można dopiero po werdykcie i tylko raz. */
    public function canBeSettled(): bool
    {
        return $this->verdict !== null && $this->status !== 'closed';
    }

    /** Wydanie towaru i rozliczenie z klientem kończy reklamację. */
    public function settle(string $settlement): void
    {
        if (!$this->canBeSettled()) {
            throw new \LogicException('Reklamacji bez werdyktu lub już zakończonej nie można rozliczyć.');
        }

        $this->settlement = $settlement;
        $this->status = 'closed';
    }
}
