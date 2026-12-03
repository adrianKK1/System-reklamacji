<?php
// Przy pierwszym wejściu (GET) obie tablice są puste — widok działa wtedy na wartościach domyślnych.
$errors ??= [];
$old ??= [];

$selectedSource = $old['source'] ?? 'alp';
$selectedDamages = $old['damages'] ?? [];
$selectedEmployee = $old['employee'] ?? '';
$otherEmployee = $selectedEmployee === 'other';
// Bez JS: opis nie jest wymagany w HTML, jeśli usterkę zaznaczono z listy (ta sama reguła co w walidatorze)
$descriptionRequired = $selectedDamages === [];

// Do którego elementu prowadzi link z podsumowania błędów
$errorAnchors = [
    'source' => 'source-' . array_key_first($sources),
    'customer_name' => 'customer-name',
    'customer_phone' => 'customer-phone',
    'customer_email' => 'customer-email',
    'customer_address' => 'customer-address',
    'purchase_date' => 'purchase-date',
    'receipt_number' => 'receipt-number',
    'price' => 'price',
    'assortment' => 'assortment',
    'manufacturer_code' => 'manufacturer-code',
    'manufacturer' => 'manufacturer',
    'size' => 'size',
    'optima_code' => 'optima-code',
    'product_name' => 'product-name',
    'damages' => 'damage-' . array_key_first($commonDamages),
    'description' => 'description',
    'claim_type' => 'claim-type-' . array_key_first($claimTypes),
    'bank_account' => 'bank-account',
    'employee' => 'employee-0',
    'employee_other' => 'employee-other',
];
$errorFallbackAnchor = 'complaint-form';
?>
        <header class="card form-hero">
            <nav class="breadcrumb" aria-label="Ścieżka nawigacji">
                <ol class="breadcrumb__list">
                    <li>Formularz przyjęcia od klienta</li>
                    <li aria-current="page">
                        <?= $this->e($store['city'] . ' ' . $store['street']) ?> (<?= $this->e($store['code']) ?>)
                    </li>
                </ol>
            </nav>

            <h1 class="page-title">
                Nowe zgłoszenie reklamacyjne
                <span class="page-title__accent">— <?= $this->e($store['name']) ?></span>
            </h1>

            <dl class="meta">
                <div class="meta__item meta__item--protocol">
                    <dt>Numer protokołu (punkt/rok/ID)</dt>
                    <dd><strong><?= $this->e($protocolNumber) ?></strong></dd>
                </div>

                <div class="meta__item">
                    <dt>Przyjęto</dt>
                    <dd><time datetime="<?= $receivedAt->format('Y-m-d\TH:i') ?>"><?= $receivedAt->format('d.m.Y, H:i') ?></time></dd>
                </div>

                <div class="meta__item meta__item--deadline">
                    <dt>Termin rozpatrzenia (+<?= (int) $considerationDays ?> dni)</dt>
                    <dd><time datetime="<?= $deadline->format('Y-m-d') ?>"><?= $deadline->format('d.m.Y') ?></time></dd>
                </div>
            </dl>
        </header>

        <form class="complaint-form" id="complaint-form" action="/complaints" method="post">
            <?php require __DIR__ . '/partials/form-errors.html.php'; ?>

            <input type="hidden" name="protocol_number" value="<?= $this->e($protocolNumber) ?>">

            <fieldset class="card source-picker">
                <legend class="field-label">Od kogo przyjęte</legend>
                <?= $this->errorMessage($errors, 'source', 'source') ?>
                <div class="chip-group">
                    <?php foreach ($sources as $value => $label): ?>
                        <label class="chip">
                            <input type="radio" id="source-<?= $this->e($value) ?>" name="source" value="<?= $this->e($value) ?>"
                                <?= $value === $selectedSource ? 'checked' : '' ?> required<?= $this->errorAttributes($errors, 'source', 'source') ?>>
                            <?= $this->e($label) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <fieldset class="card form-section form-section--customer">
                <legend class="form-section__legend"><h2 class="section-title">1. Dane klienta i kontakt</h2></legend>

                <p class="field field--full">
                    <label for="customer-name">Imię i nazwisko klienta *</label>
                    <input type="text" id="customer-name" name="customer_name" autocomplete="name"
                        value="<?= $this->e($old['customer_name'] ?? '') ?>" maxlength="100" required<?= $this->errorAttributes($errors, 'customer_name', 'customer-name') ?>>
                    <?= $this->errorMessage($errors, 'customer_name', 'customer-name') ?>
                </p>

                <p class="field field--full">
                    <label for="customer-phone">Telefon kontaktowy (9 cyfr) *</label>
                    <input type="tel" id="customer-phone" name="customer_phone"
                        pattern="\d{3} ?\d{3} ?\d{3}" placeholder="512 890 341"
                        autocomplete="tel-national" value="<?= $this->e($old['customer_phone'] ?? '') ?>" required<?= $this->errorAttributes($errors, 'customer_phone', 'customer-phone') ?>>
                    <?= $this->errorMessage($errors, 'customer_phone', 'customer-phone') ?>
                </p>

                <p class="field field--full">
                    <label for="customer-email">E-mail do powiadomień *</label>
                    <input type="email" id="customer-email" name="customer_email" autocomplete="email"
                        value="<?= $this->e($old['customer_email'] ?? '') ?>" required<?= $this->errorAttributes($errors, 'customer_email', 'customer-email') ?>>
                    <?= $this->errorMessage($errors, 'customer_email', 'customer-email') ?>
                </p>

                <p class="field field--full">
                    <label for="customer-address">Adres do korespondencji papierowej</label>
                    <input type="text" id="customer-address" name="customer_address"
                        autocomplete="street-address" placeholder="brak" maxlength="255"
                        value="<?= $this->e($old['customer_address'] ?? '') ?>"<?= $this->errorAttributes($errors, 'customer_address', 'customer-address') ?>>
                    <?= $this->errorMessage($errors, 'customer_address', 'customer-address') ?>
                </p>
            </fieldset>

            <fieldset class="card form-section form-section--product">
                <legend class="form-section__legend"><h2 class="section-title">2. Dane produktu</h2></legend>

                <p class="field field--third">
                    <label for="purchase-date">Data zakupu *</label>
                    <input type="date" id="purchase-date" name="purchase_date"
                        max="<?= $receivedAt->format('Y-m-d') ?>" value="<?= $this->e($old['purchase_date'] ?? '') ?>"
                        required<?= $this->errorAttributes($errors, 'purchase_date', 'purchase-date') ?>>
                    <?= $this->errorMessage($errors, 'purchase_date', 'purchase-date') ?>
                </p>

                <p class="field field--third">
                    <label for="receipt-number">Dowód sprzedaży (Optima) *</label>
                    <input type="text" id="receipt-number" name="receipt_number" placeholder="PA/2026/03/01492" maxlength="50"
                        value="<?= $this->e($old['receipt_number'] ?? '') ?>" required<?= $this->errorAttributes($errors, 'receipt_number', 'receipt-number') ?>>
                    <?= $this->errorMessage($errors, 'receipt_number', 'receipt-number') ?>
                </p>

                <p class="field field--third">
                    <label for="price">Cena towaru brutto (PLN) *</label>
                    <input class="input--price" type="number" id="price" name="price" min="0.01" max="99999.99" step="0.01"
                        value="<?= $this->e($old['price'] ?? '') ?>" required<?= $this->errorAttributes($errors, 'price', 'price') ?>>
                    <?= $this->errorMessage($errors, 'price', 'price') ?>
                </p>

                <p class="field field--half">
                    <label for="assortment">Rodzaj asortymentu *</label>
                    <select id="assortment" name="assortment" required<?= $this->errorAttributes($errors, 'assortment', 'assortment') ?>>
                        <?php foreach ($assortments as $value => $label): ?>
                            <option value="<?= $this->e($value) ?>"<?= ($old['assortment'] ?? '') === $value ? ' selected' : '' ?>><?= $this->e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= $this->errorMessage($errors, 'assortment', 'assortment') ?>
                </p>

                <p class="field field--half">
                    <label for="manufacturer-code">Kod producenta *</label>
                    <input class="input--mono" type="text" id="manufacturer-code" name="manufacturer_code" placeholder="DJ2837-001" maxlength="50"
                        value="<?= $this->e($old['manufacturer_code'] ?? '') ?>" required<?= $this->errorAttributes($errors, 'manufacturer_code', 'manufacturer-code') ?>>
                    <?= $this->errorMessage($errors, 'manufacturer_code', 'manufacturer-code') ?>
                </p>

                <!-- TODO: komunikat o znalezieniu kodu w historii i autouzupełnieniu pól poniżej -->
                <p class="notice field--full" role="status"></p>

                <p class="field field--third">
                    <label for="manufacturer">Producent</label>
                    <input type="text" id="manufacturer" name="manufacturer" maxlength="100"
                        value="<?= $this->e($old['manufacturer'] ?? '') ?>"<?= $this->errorAttributes($errors, 'manufacturer', 'manufacturer') ?>>
                    <?= $this->errorMessage($errors, 'manufacturer', 'manufacturer') ?>
                </p>

                <p class="field field--third">
                    <label for="size">Rozmiar</label>
                    <input type="text" id="size" name="size" placeholder="43 EU (9.5 US / 27.5 cm)" maxlength="100"
                        value="<?= $this->e($old['size'] ?? '') ?>"<?= $this->errorAttributes($errors, 'size', 'size') ?>>
                    <?= $this->errorMessage($errors, 'size', 'size') ?>
                </p>

                <p class="field field--third">
                    <label for="optima-code">Kod Optima (formuła)</label>
                    <input class="input--mono" type="text" id="optima-code" name="optima_code" maxlength="100"
                        value="<?= $this->e($old['optima_code'] ?? '') ?>"<?= $this->errorAttributes($errors, 'optima_code', 'optima-code') ?>>
                    <?= $this->errorMessage($errors, 'optima_code', 'optima-code') ?>
                </p>

                <p class="field field--full">
                    <label for="product-name">Nazwa produktu w katalogu R-GOL</label>
                    <input class="input--upper" type="text" id="product-name" name="product_name" maxlength="100"
                        value="<?= $this->e($old['product_name'] ?? '') ?>"<?= $this->errorAttributes($errors, 'product_name', 'product-name') ?>>
                    <?= $this->errorMessage($errors, 'product_name', 'product-name') ?>
                </p>

                <p class="hint field--full"><small>Towar objęty 24-miesięczną rękojmią konsumencką.</small></p>
            </fieldset>

            <fieldset class="card form-section form-section--details">
                <legend class="form-section__legend"><h2 class="section-title">3. Opis usterki, oczekiwania i przyjmujący pracownik</h2></legend>

                <fieldset class="choice-group field--full" data-quick-damages>
                    <legend class="field-label">Szybki wybór typowych uszkodzeń</legend>
                    <?= $this->errorMessage($errors, 'damages', 'damages') ?>
                    <div class="chip-group">
                        <?php foreach ($commonDamages as $value => $label): ?>
                            <label class="chip chip--toggle">
                                <input type="checkbox" id="damage-<?= $this->e($value) ?>" name="damages[]" value="<?= $this->e($value) ?>"
                                    <?= in_array($value, $selectedDamages, true) ? 'checked' : '' ?><?= $this->errorAttributes($errors, 'damages', 'damages') ?>>
                                <?= $this->e($label) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <p class="field field--full">
                    <label for="description">
                        Szczegółowy opis uszkodzenia / zgłoszenia reklamacyjnego<span data-required-mark<?= $descriptionRequired ? '' : ' hidden' ?>> *</span>
                        <small class="hint" data-optional-hint<?= $descriptionRequired ? ' hidden' : '' ?>>(opcjonalny — wybrano usterkę z szybkiego wyboru)</small>
                    </label>
                    <textarea id="description" name="description" rows="4" maxlength="1000"
                        <?= $descriptionRequired ? 'required' : '' ?> data-damage-description<?= $this->errorAttributes($errors, 'description', 'description') ?>><?= $this->e($old['description'] ?? '') ?></textarea>
                    <?= $this->errorMessage($errors, 'description', 'description') ?>
                </p>

                <fieldset class="choice-group field--full">
                    <legend class="field-label">Żądanie / oczekiwania reklamacyjne klienta *</legend>
                    <?= $this->errorMessage($errors, 'claim_type', 'claim-type') ?>
                    <div class="choice-grid">
                        <?php foreach ($claimTypes as $value => $label): ?>
                            <label class="choice-card">
                                <input type="radio" id="claim-type-<?= $this->e($value) ?>" name="claim_type" value="<?= $this->e($value) ?>"
                                    <?= ($old['claim_type'] ?? '') === $value ? 'checked' : '' ?> required<?= $this->errorAttributes($errors, 'claim_type', 'claim-type') ?>>
                                <?= $this->e($label) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <p class="field field--full field--highlight">
                    <label for="bank-account">Numer rachunku bankowego (26 cyfr — wymagany przy przelewie)</label>
                    <input class="input--iban" type="text" id="bank-account" name="bank_account"
                        inputmode="numeric" placeholder="PL 88 1050 1445 1000 0090 8123 4567"
                        value="<?= $this->e($old['bank_account'] ?? '') ?>"<?= $this->errorAttributes($errors, 'bank_account', 'bank-account') ?>>
                    <?= $this->errorMessage($errors, 'bank_account', 'bank-account') ?>
                </p>

                <fieldset class="choice-group field--full" data-other>
                    <legend class="field-label">Przyjął (pracownik salonu) *</legend>
                    <?= $this->errorMessage($errors, 'employee', 'employee') ?>
                    <div class="chip-group">
                        <?php foreach ($employees as $index => $employee): ?>
                            <label class="chip">
                                <input type="radio" id="employee-<?= (int) $index ?>" name="employee" value="<?= $this->e($employee) ?>"
                                    <?= $selectedEmployee === $employee ? 'checked' : '' ?> required<?= $this->errorAttributes($errors, 'employee', 'employee') ?>>
                                <?= $this->e($employee) ?>
                            </label>
                        <?php endforeach; ?>
                        <label class="chip">
                            <input type="radio" name="employee" value="other"
                                <?= $otherEmployee ? 'checked' : '' ?> required<?= $this->errorAttributes($errors, 'employee', 'employee') ?>>
                            Inna osoba…
                        </label>
                    </div>
                    <p class="field other-entry" data-other-entry<?= $otherEmployee ? '' : ' hidden' ?>>
                        <label for="employee-other">Imię i nazwisko pracownika *</label>
                        <input type="text" id="employee-other" name="employee_other" maxlength="100" autocomplete="off"
                            value="<?= $this->e($old['employee_other'] ?? '') ?>"
                            <?= $otherEmployee ? 'required' : 'disabled' ?><?= $this->errorAttributes($errors, 'employee_other', 'employee-other') ?>>
                        <?= $this->errorMessage($errors, 'employee_other', 'employee-other') ?>
                    </p>
                </fieldset>
            </fieldset>

            <footer class="form-actions">
                <label class="checkbox">
                    <input type="checkbox" name="print_protocol" value="1"
                        <?= ($old['print_protocol'] ?? '1') === '1' ? 'checked' : '' ?>>
                    Wydrukuj protokół dla klienta (A4)
                </label>

                <div class="form-actions__buttons">
                    <a class="btn btn--secondary" href="/complaints">Anuluj / wróć do listy</a>
                    <button class="btn btn--primary btn--lg" type="submit">Zapisz zgłoszenie i wygeneruj formularz A4 do druku</button>
                </div>
            </footer>
        </form>
