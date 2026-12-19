<?php

declare(strict_types=1);

namespace App\Validator;

/**
 * Walidacja formularza przyjęcia reklamacji (POST /complaints).
 * Dozwolone wartości pól wyboru przychodzą z repozytorium (biała lista kluczy).
 */
final class ComplaintValidator extends Validator
{
    public const PROTOCOL_NUMBER_PATTERN = '~^[A-Z]+/\d{4}/\d+$~';

    private const MAX_PRICE = 99999.99;

    /**
     * @param string[] $sources     klucze complaintSources()
     * @param string[] $assortments klucze assortments()
     * @param string[] $damages     klucze commonDamages()
     * @param string[] $claimTypes  klucze claimTypes()
     * @param string[] $employees   employees()
     */
    public function __construct(
        private readonly array $sources,
        private readonly array $assortments,
        private readonly array $damages,
        private readonly array $claimTypes,
        private readonly array $employees,
        ?\DateTimeImmutable $now = null,
    ) {
        parent::__construct($now);
    }

    public static function isProtocolNumber(string $value): bool
    {
        return preg_match(self::PROTOCOL_NUMBER_PATTERN, $value) === 1;
    }

    public function validate(array $input): array
    {
        $errors = [];

        // Numeru protokołu nie przyjmujemy z formularza — nadaje go baza przy zapisie (id).

        if (!in_array($input['source'] ?? '', $this->sources, true)) {
            $errors['source'] = 'Wybierz źródło zgłoszenia.';
        }

        // --- 1. Dane klienta ---
        if (!self::isLengthBetween($input['customer_name'] ?? '', 3, 100)) {
            $errors['customer_name'] = 'Podaj imię i nazwisko klienta (3–100 znaków).';
        }

        if (preg_match('~^\d{9}$~', str_replace(' ', '', $input['customer_phone'] ?? '')) !== 1) {
            $errors['customer_phone'] = 'Telefon musi mieć 9 cyfr.';
        }

        // E-mail jest opcjonalny (powiadomienia idą SMS-em); sprawdzamy go tylko, gdy go podano.
        // 255 znaków = limit kolumny customer_email w bazie.
        $email = $input['customer_email'] ?? '';
        if ($email !== '' && (self::length($email) > 255 || filter_var($email, FILTER_VALIDATE_EMAIL) === false)) {
            $errors['customer_email'] = 'Podaj poprawny adres e-mail.';
        }

        if (self::length($input['customer_address'] ?? '') > 255) {
            $errors['customer_address'] = 'Adres może mieć maksymalnie 255 znaków.';
        }

        // --- 2. Dane produktu ---
        $dateError = $this->dateError(
            $input['purchase_date'] ?? '',
            'Podaj poprawną datę zakupu.',
            'Data zakupu nie może być z przyszłości.',
        );
        if ($dateError !== null) {
            $errors['purchase_date'] = $dateError;
        }

        $receipt = $input['receipt_number'] ?? '';
        if ($receipt === '' || self::length($receipt) > 50) {
            $errors['receipt_number'] = 'Podaj numer paragonu (maks. 50 znaków).';
        }

        if (!$this->isValidPrice($input['price'] ?? '')) {
            $errors['price'] = 'Podaj poprawną cenę (większą od 0, maks. 99 999,99 zł).';
        }

        if (!in_array($input['assortment'] ?? '', $this->assortments, true)) {
            $errors['assortment'] = 'Wybierz asortyment.';
        }

        $manufacturerCode = $input['manufacturer_code'] ?? '';
        if ($manufacturerCode === '' || self::length($manufacturerCode) > 50) {
            $errors['manufacturer_code'] = 'Podaj kod producenta (maks. 50 znaków).';
        }

        foreach (['manufacturer', 'size', 'optima_code', 'product_name'] as $field) {
            if (self::length($input[$field] ?? '') > 100) {
                $errors[$field] = 'To pole może mieć maksymalnie 100 znaków.';
            }
        }

        // --- 3. Usterka, żądanie, pracownik ---
        $selectedDamages = $input['damages'] ?? [];
        foreach ($selectedDamages as $damage) {
            if (!in_array($damage, $this->damages, true)) {
                $errors['damages'] = 'Nieprawidłowa usterka.';
                break;
            }
        }

        // Ta sama reguła co w public/js/forms.js: opis wymagany, jeśli nie zaznaczono usterki z listy
        $description = $input['description'] ?? '';
        if ($description === '' && $selectedDamages === []) {
            $errors['description'] = 'Opisz usterkę lub zaznacz ją z listy.';
        } elseif (self::length($description) > 1000) {
            $errors['description'] = 'Opis może mieć maksymalnie 1000 znaków.';
        }

        $claimType = $input['claim_type'] ?? '';
        if (!in_array($claimType, $this->claimTypes, true)) {
            $errors['claim_type'] = 'Wybierz żądanie klienta.';
        }

        $bankAccount = $input['bank_account'] ?? '';
        if (($claimType === 'refund-transfer' || $bankAccount !== '') && !self::isBankAccount($bankAccount)) {
            $errors['bank_account'] = 'Podaj 26-cyfrowy numer konta.';
        }

        return $errors + $this->validateEmployee($input, $this->employees);
    }

    /**
     * Cena: liczba > 0 z maks. 2 miejscami po przecinku (akceptuje "12,50" i "12.50").
     */
    private function isValidPrice(string $value): bool
    {
        $normalized = str_replace(',', '.', $value);

        if (preg_match('~^\d{1,5}(\.\d{1,2})?$~', $normalized) !== 1) {
            return false;
        }

        $price = (float) $normalized;

        return $price > 0 && $price <= self::MAX_PRICE;
    }

    /**
     * 26 cyfr po usunięciu spacji, opcjonalnie z prefiksem PL.
     */
    private static function isBankAccount(string $value): bool
    {
        $digits = str_replace(' ', '', strtoupper($value));

        if (str_starts_with($digits, 'PL')) {
            $digits = substr($digits, 2);
        }

        return preg_match('~^\d{26}$~', $digits) === 1;
    }
}
