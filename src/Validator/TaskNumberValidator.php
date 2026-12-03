<?php

declare(strict_types=1);

namespace App\Validator;

/**
 * Walidacja przycisków "Oznacz: …" z ukrytym polem "number"
 * (POST /m/sms — wysłany SMS, POST /complaints/notify — wykonane zadanie z dashboardu).
 * Numer protokołu musi należeć do bieżącej listy zadań.
 */
final class TaskNumberValidator extends Validator
{
    /**
     * @param string[] $taskNumbers numery protokołów z listy zadań (np. smsTasks(), returnedToday())
     */
    public function __construct(
        private readonly array $taskNumbers,
        ?\DateTimeImmutable $now = null,
    ) {
        parent::__construct($now);
    }

    public function validate(array $input): array
    {
        if (!in_array($input['number'] ?? '', $this->taskNumbers, true)) {
            return ['number' => 'Nie znaleziono zadania dla tego numeru reklamacji.'];
        }

        return [];
    }
}
