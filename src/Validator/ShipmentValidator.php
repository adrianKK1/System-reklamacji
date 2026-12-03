<?php

declare(strict_types=1);

namespace App\Validator;

/**
 * Walidacja paczki do centrali (POST /shipments).
 */
final class ShipmentValidator extends Validator
{
    /** Zgodnie z placeholderem w formularzu, np. WWW/2026/10/8941 */
    private const ORDER_PATTERN = '~^WWW/\d{4}/\d{2}/\d+$~';

    /**
     * @param string[] $employees employees()
     */
    public function __construct(
        private readonly array $employees,
        ?\DateTimeImmutable $now = null,
    ) {
        parent::__construct($now);
    }

    public function validate(array $input): array
    {
        $errors = [];

        if (!self::isLengthBetween($input['customer'] ?? '', 3, 100)) {
            $errors['customer'] = 'Podaj imię i nazwisko klienta (3–100 znaków).';
        }

        if (preg_match(self::ORDER_PATTERN, $input['order'] ?? '') !== 1) {
            $errors['order'] = 'Numer zamówienia musi mieć format WWW/RRRR/MM/numer.';
        }

        return $errors + $this->validateEmployee($input, $this->employees);
    }
}
