<?php

declare(strict_types=1);

namespace App\Validator;

/**
 * Walidacja werdyktu rzeczoznawcy — wspólna dla panelu (POST /expert/{id}/verdict)
 * i widoku mobilnego (POST /m/expert/{id}). Na telefonie nie ma pól z datą decyzji
 * i zwrotu, więc są tam opcjonalne.
 */
final class VerdictValidator extends Validator
{
    private const MIN_REJECTION_JUSTIFICATION = 10;
    private const MAX_JUSTIFICATION = 1000;

    /**
     * @param string[] $verdicts klucze verdicts()
     * @param bool $mobile true → pole decided_at nie jest wymagane
     */
    public function __construct(
        private readonly array $verdicts,
        private readonly bool $mobile = false,
        ?\DateTimeImmutable $now = null,
    ) {
        parent::__construct($now);
    }

    public function validate(array $input): array
    {
        $errors = [];
        $verdict = $input['verdict'] ?? '';

        if (!in_array($verdict, $this->verdicts, true)) {
            $errors['verdict'] = 'Wybierz wynik orzeczenia.';
        }

        $decidedAt = $input['decided_at'] ?? '';
        if ($decidedAt === '' && !$this->mobile) {
            $errors['decided_at'] = 'Podaj datę rozpatrzenia.';
        }

        if ($verdict === 'repair' && ($input['repair_sent_at'] ?? '') === '') {
            $errors['repair_sent_at'] = 'Przy naprawie podaj datę przekazania do szewca.';
        }

        // Format i "nie z przyszłości" dla każdej wypełnionej daty
        foreach (['decided_at', 'returned_at', 'repair_sent_at', 'repair_returned_at'] as $field) {
            $value = $input[$field] ?? '';

            if ($value !== '' && !isset($errors[$field])) {
                $error = $this->dateError($value);
                if ($error !== null) {
                    $errors[$field] = $error;
                }
            }
        }

        $this->checkOrder($input, $errors, 'decided_at', 'returned_at', 'Data zwrotu nie może być wcześniejsza niż data rozpatrzenia.');
        $this->checkOrder($input, $errors, 'repair_sent_at', 'repair_returned_at', 'Data odbioru od szewca nie może być wcześniejsza niż data przekazania.');

        $justification = $input['justification'] ?? '';
        if ($verdict === 'rejected' && self::length($justification) < self::MIN_REJECTION_JUSTIFICATION) {
            $errors['justification'] = 'Przy odrzuceniu reklamacji podaj uzasadnienie (min. '
                . self::MIN_REJECTION_JUSTIFICATION . ' znaków).';
        } elseif (self::length($justification) > self::MAX_JUSTIFICATION) {
            $errors['justification'] = 'Uzasadnienie może mieć maksymalnie ' . self::MAX_JUSTIFICATION . ' znaków.';
        }

        return $errors;
    }

    /**
     * Pole $later nie może być wcześniejsze niż $earlier (sprawdzane tylko, gdy obie daty są poprawne).
     */
    private function checkOrder(array $input, array &$errors, string $earlier, string $later, string $message): void
    {
        if (isset($errors[$earlier]) || isset($errors[$later])) {
            return;
        }

        $earlierDate = self::parseDate($input[$earlier] ?? '');
        $laterDate = self::parseDate($input[$later] ?? '');

        if ($earlierDate !== null && $laterDate !== null && $laterDate < $earlierDate) {
            $errors[$later] = $message;
        }
    }
}
