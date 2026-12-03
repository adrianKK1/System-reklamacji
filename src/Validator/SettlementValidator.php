<?php

declare(strict_types=1);

namespace App\Validator;

/**
 * Walidacja finalizacji reklamacji (POST /complaints/{id}/finalize).
 */
final class SettlementValidator extends Validator
{
    /**
     * @param string[] $settlementOptions klucze settlementOptions()
     * @param string[] $employees         employees()
     * @param \DateTimeImmutable $receivedAt data przyjęcia reklamacji — rozliczenie nie może być wcześniejsze
     */
    public function __construct(
        private readonly array $settlementOptions,
        private readonly array $employees,
        private readonly \DateTimeImmutable $receivedAt,
        ?\DateTimeImmutable $now = null,
    ) {
        parent::__construct($now);
    }

    public function validate(array $input): array
    {
        $errors = [];

        if (!in_array($input['settlement'] ?? '', $this->settlementOptions, true)) {
            $errors['settlement'] = 'Wybierz sposób rozliczenia.';
        }

        $errors += $this->validateEmployee($input, $this->employees);

        $settledAt = self::parseDate($input['settled_at'] ?? '', self::DATETIME_FORMAT);

        if ($settledAt === null) {
            $errors['settled_at'] = 'Podaj poprawną datę i godzinę rozliczenia.';
        } elseif ($settledAt > $this->now) {
            $errors['settled_at'] = 'Data rozliczenia nie może być z przyszłości.';
        } elseif ($settledAt < $this->receivedAt) {
            $errors['settled_at'] = 'Data rozliczenia nie może być wcześniejsza niż przyjęcie reklamacji ('
                . $this->receivedAt->format('d.m.Y H:i') . ').';
        }

        return $errors;
    }
}
