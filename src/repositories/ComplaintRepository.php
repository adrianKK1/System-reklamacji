<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Complaint;
use App\Validator\Validator;
use DateTimeImmutable;
use InvalidArgumentException;
use PDO;

/**
 * Cały SQL dotyczący reklamacji. Tylko ta klasa zna strukturę tabeli complaints
 * i mapuje wiersze PDO na obiekty Complaint.
 */
final class ComplaintRepository
{
    /** Kolumny pobierane przez SELECT; tablicę damages oddajemy jako JSON, żeby łatwo ją odczytać w PHP. */
    private const SELECT_COLUMNS = <<<'SQL'
        id, source, customer_name, customer_phone, customer_email, customer_address, bank_account,
        product_name, manufacturer, manufacturer_code, optima_code, size, assortment, price,
        receipt_number, purchase_date, array_to_json(damages) AS damages, description, claim_type,
        employee, status, verdict, settlement, created_at, updated_at
        SQL;

    public function __construct(private PDO $database)
    {
    }

    /** @return list<Complaint> od najnowszych */
    public function findAll(): array
    {
        $statement = $this->database->query(
            'SELECT ' . self::SELECT_COLUMNS . ' FROM complaints ORDER BY created_at DESC, id DESC'
        );

        $complaints = [];
        foreach ($statement->fetchAll() as $row) {
            $complaints[] = $this->mapRowToComplaint($row);
        }

        return $complaints;
    }

    /** @return list<Complaint> od najstarszych — najbliższy termin 14 dni pierwszy */
    public function findByStatus(string $status): array
    {
        $statement = $this->database->prepare(
            'SELECT ' . self::SELECT_COLUMNS . ' FROM complaints WHERE status = :status ORDER BY created_at, id'
        );
        $statement->execute(['status' => $status]);

        $complaints = [];
        foreach ($statement->fetchAll() as $row) {
            $complaints[] = $this->mapRowToComplaint($row);
        }

        return $complaints;
    }

    public function find(int $id): ?Complaint
    {
        $statement = $this->database->prepare(
            'SELECT ' . self::SELECT_COLUMNS . ' FROM complaints WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();

        return $row === false ? null : $this->mapRowToComplaint($row);
    }

    /**
     * Przewidywane id następnej reklamacji — tylko do podglądu numeru protokołu w formularzu.
     * Prawdziwe id nadaje baza przy INSERT (IDENTITY), więc numer może się różnić.
     */
    public function nextId(): int
    {
        return (int) $this->database->query('SELECT COALESCE(MAX(id), 0) + 1 FROM complaints')->fetchColumn();
    }

    /** INSERT nowej reklamacji; id i daty nadaje PostgreSQL. */
    public function save(Complaint $complaint): void
    {
        $statement = $this->database->prepare(<<<'SQL'
            INSERT INTO complaints (
                source, customer_name, customer_phone, customer_email, customer_address, bank_account,
                product_name, manufacturer, manufacturer_code, optima_code, size, assortment, price,
                receipt_number, purchase_date, damages, description, claim_type, employee,
                status, verdict, settlement
            ) VALUES (
                :source, :customer_name, :customer_phone, :customer_email, :customer_address, :bank_account,
                :product_name, :manufacturer, :manufacturer_code, :optima_code, :size, :assortment, :price,
                :receipt_number, :purchase_date, ARRAY(SELECT json_array_elements_text(CAST(:damages AS json))),
                :description, :claim_type, :employee,
                :status, :verdict, :settlement
            )
            RETURNING id, created_at, updated_at
            SQL);
        $statement->execute($this->complaintParameters($complaint));

        // Obiekt po zapisie dostaje id i daty nadane przez bazę (potrzebne m.in. do numeru protokołu)
        $row = $statement->fetch();
        $complaint->setId((int) $row['id']);
        $complaint->setTimestamps(
            self::timestamp((string) $row['created_at']),
            self::timestamp((string) $row['updated_at']),
        );
    }

    public function update(Complaint $complaint): void
    {
        if ($complaint->getId() === null) {
            throw new InvalidArgumentException('Nie można zaktualizować reklamacji bez id.');
        }

        $statement = $this->database->prepare(<<<'SQL'
            UPDATE complaints SET
                source = :source,
                customer_name = :customer_name,
                customer_phone = :customer_phone,
                customer_email = :customer_email,
                customer_address = :customer_address,
                bank_account = :bank_account,
                product_name = :product_name,
                manufacturer = :manufacturer,
                manufacturer_code = :manufacturer_code,
                optima_code = :optima_code,
                size = :size,
                assortment = :assortment,
                price = :price,
                receipt_number = :receipt_number,
                purchase_date = :purchase_date,
                damages = ARRAY(SELECT json_array_elements_text(CAST(:damages AS json))),
                description = :description,
                claim_type = :claim_type,
                employee = :employee,
                status = :status,
                verdict = :verdict,
                settlement = :settlement,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
            SQL);
        $statement->execute(['id' => $complaint->getId()] + $this->complaintParameters($complaint));
    }

    public function delete(int $id): void
    {
        $statement = $this->database->prepare('DELETE FROM complaints WHERE id = :id');
        $statement->execute(['id' => $id]);
    }

    /**
     * Parametry INSERT/UPDATE — wartości idą do bazy osobno od SQL (prepared statement).
     *
     * @return array<string, string|null>
     */
    private function complaintParameters(Complaint $complaint): array
    {
        return [
            'source' => $complaint->getSource(),
            'customer_name' => $complaint->getCustomerName(),
            'customer_phone' => $complaint->getCustomerPhone(),
            'customer_email' => $complaint->getCustomerEmail(),
            'customer_address' => $complaint->getCustomerAddress(),
            'bank_account' => $complaint->getBankAccount(),
            'product_name' => $complaint->getProductName(),
            'manufacturer' => $complaint->getManufacturer(),
            'manufacturer_code' => $complaint->getManufacturerCode(),
            'optima_code' => $complaint->getOptimaCode(),
            'size' => $complaint->getSize(),
            'assortment' => $complaint->getAssortment(),
            'price' => $complaint->getPrice(),
            'receipt_number' => $complaint->getReceiptNumber(),
            'purchase_date' => $complaint->getPurchaseDate()->format('Y-m-d'),
            'damages' => json_encode($complaint->getDamages(), JSON_THROW_ON_ERROR),
            'description' => $complaint->getDescription(),
            'claim_type' => $complaint->getClaimType(),
            'employee' => $complaint->getEmployee(),
            'status' => $complaint->getStatus(),
            'verdict' => $complaint->getVerdict(),
            'settlement' => $complaint->getSettlement(),
        ];
    }

    /** @param array<string, mixed> $row */
    private function mapRowToComplaint(array $row): Complaint
    {
        $damages = json_decode((string) $row['damages'], true, flags: JSON_THROW_ON_ERROR);

        return new Complaint(
            id: (int) $row['id'],
            source: (string) $row['source'],
            customerName: (string) $row['customer_name'],
            customerPhone: (string) $row['customer_phone'],
            customerEmail: (string) $row['customer_email'],
            customerAddress: self::nullableString($row['customer_address']),
            bankAccount: self::nullableString($row['bank_account']),
            productName: self::nullableString($row['product_name']),
            manufacturer: self::nullableString($row['manufacturer']),
            manufacturerCode: (string) $row['manufacturer_code'],
            optimaCode: self::nullableString($row['optima_code']),
            size: self::nullableString($row['size']),
            assortment: (string) $row['assortment'],
            price: (string) $row['price'],
            receiptNumber: (string) $row['receipt_number'],
            purchaseDate: new DateTimeImmutable((string) $row['purchase_date'], Validator::timezone()),
            damages: array_values(array_map('strval', is_array($damages) ? $damages : [])),
            description: self::nullableString($row['description']),
            claimType: (string) $row['claim_type'],
            employee: (string) $row['employee'],
            status: (string) $row['status'],
            verdict: self::nullableString($row['verdict']),
            settlement: self::nullableString($row['settlement']),
            createdAt: self::timestamp((string) $row['created_at']),
            updatedAt: self::timestamp((string) $row['updated_at']),
        );
    }

    private static function nullableString(mixed $value): ?string
    {
        return $value === null ? null : (string) $value;
    }

    /** TIMESTAMPTZ z bazy (np. "2026-12-09 14:05:00.123+00") w strefie Europe/Warsaw. */
    private static function timestamp(string $value): DateTimeImmutable
    {
        return (new DateTimeImmutable($value))->setTimezone(Validator::timezone());
    }
}
