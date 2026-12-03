<?php

declare(strict_types=1);

namespace App\Validator;

/**
 * Wspólne reguły dla walidatorów formularzy.
 *
 * Każdy walidator przyjmuje tablicę danych z formularza (same stringi lub tablice stringów,
 * przygotowane przez AppController::postString()/postArray()) i zwraca tablicę błędów
 * 'pole' => 'komunikat po polsku'. Pusta tablica oznacza poprawne dane.
 */
abstract class Validator
{
    public const DATE_FORMAT = 'Y-m-d';
    public const DATETIME_FORMAT = 'Y-m-d\TH:i'; // format pola <input type="datetime-local">

    protected readonly \DateTimeImmutable $now;

    public function __construct(?\DateTimeImmutable $now = null)
    {
        $this->now = $now ?? new \DateTimeImmutable('now', self::timezone());
    }

    /**
     * @param array<string, string|string[]> $input
     * @return array<string, string>
     */
    abstract public function validate(array $input): array;

    public static function timezone(): \DateTimeZone
    {
        return new \DateTimeZone('Europe/Warsaw');
    }

    /**
     * Zamienia tekst na datę tylko wtedy, gdy dokładnie pasuje do formatu
     * (odrzuca np. 2026-02-31 albo 2026-1-5). Niepoprawna wartość → null.
     */
    public static function parseDate(string $value, string $format = self::DATE_FORMAT): ?\DateTimeImmutable
    {
        if ($value === '') {
            return null;
        }

        // "!" zeruje pola, których nie ma w formacie (np. godzinę dla samej daty)
        $date = \DateTimeImmutable::createFromFormat('!' . $format, $value, self::timezone());
        $errors = \DateTimeImmutable::getLastErrors();

        if ($date === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
            return null;
        }

        return $date->format($format) === $value ? $date : null;
    }

    protected static function length(string $value): int
    {
        return mb_strlen($value, 'UTF-8');
    }

    protected static function isLengthBetween(string $value, int $min, int $max): bool
    {
        $length = self::length($value);

        return $length >= $min && $length <= $max;
    }

    /**
     * Pracownik wybrany z listy albo "other" + ręcznie wpisane imię i nazwisko.
     *
     * @param string[] $employees
     * @return array<string, string>
     */
    protected function validateEmployee(array $input, array $employees): array
    {
        $employee = $input['employee'] ?? '';

        if ($employee !== 'other' && !in_array($employee, $employees, true)) {
            return ['employee' => 'Wybierz pracownika.'];
        }

        if ($employee === 'other' && !self::isLengthBetween($input['employee_other'] ?? '', 3, 100)) {
            return ['employee_other' => 'Wpisz imię i nazwisko pracownika (3–100 znaków).'];
        }

        return [];
    }

    /**
     * Data w formacie Y-m-d, nie z przyszłości. Zwraca komunikat błędu albo null.
     */
    protected function dateError(
        string $value,
        string $invalidMessage = 'Podaj poprawną datę.',
        string $futureMessage = 'Data nie może być z przyszłości.',
    ): ?string {
        $date = self::parseDate($value);

        if ($date === null) {
            return $invalidMessage;
        }

        return $date > $this->now ? $futureMessage : null;
    }
}
