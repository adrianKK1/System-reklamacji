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
            <input type="hidden" name="protocol_number" value="<?= $this->e($protocolNumber) ?>">

            <fieldset class="card source-picker">
                <legend class="field-label">Od kogo przyjęte</legend>
                <div class="chip-group">
                    <?php foreach ($sources as $value => $label): ?>
                        <label class="chip">
                            <input type="radio" name="source" value="<?= $this->e($value) ?>"
                                <?= $value === 'alp' ? 'checked' : '' ?> required>
                            <?= $this->e($label) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <fieldset class="card form-section form-section--customer">
                <legend class="form-section__legend"><h2 class="section-title">1. Dane klienta i kontakt</h2></legend>

                <p class="field field--full">
                    <label for="customer-name">Imię i nazwisko klienta *</label>
                    <input type="text" id="customer-name" name="customer_name" autocomplete="name" required>
                </p>

                <p class="field field--full">
                    <label for="customer-phone">Telefon kontaktowy (9 cyfr) *</label>
                    <input type="tel" id="customer-phone" name="customer_phone"
                        pattern="\d{3} ?\d{3} ?\d{3}" placeholder="512 890 341"
                        autocomplete="tel-national" required>
                </p>

                <p class="field field--full">
                    <label for="customer-email">E-mail do powiadomień *</label>
                    <input type="email" id="customer-email" name="customer_email" autocomplete="email" required>
                </p>

                <p class="field field--full">
                    <label for="customer-address">Adres do korespondencji papierowej</label>
                    <input type="text" id="customer-address" name="customer_address"
                        autocomplete="street-address" placeholder="brak">
                </p>
            </fieldset>

            <fieldset class="card form-section form-section--product">
                <legend class="form-section__legend"><h2 class="section-title">2. Dane produktu</h2></legend>

                <p class="field field--third">
                    <label for="purchase-date">Data zakupu *</label>
                    <input type="date" id="purchase-date" name="purchase_date"
                        max="<?= $receivedAt->format('Y-m-d') ?>" required>
                </p>

                <p class="field field--third">
                    <label for="receipt-number">Dowód sprzedaży (Optima) *</label>
                    <input type="text" id="receipt-number" name="receipt_number" placeholder="PA/2026/03/01492" required>
                </p>

                <p class="field field--third">
                    <label for="price">Cena towaru brutto (PLN) *</label>
                    <input class="input--price" type="number" id="price" name="price" min="0" step="0.01" required>
                </p>

                <p class="field field--half">
                    <label for="assortment">Rodzaj asortymentu *</label>
                    <select id="assortment" name="assortment" required>
                        <?php foreach ($assortments as $value => $label): ?>
                            <option value="<?= $this->e($value) ?>"><?= $this->e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </p>

                <p class="field field--half">
                    <label for="manufacturer-code">Kod producenta *</label>
                    <input class="input--mono" type="text" id="manufacturer-code" name="manufacturer_code" placeholder="DJ2837-001" required>
                </p>

                <!-- TODO: komunikat o znalezieniu kodu w historii i autouzupełnieniu pól poniżej -->
                <p class="notice field--full" role="status"></p>

                <p class="field field--third">
                    <label for="manufacturer">Producent</label>
                    <input type="text" id="manufacturer" name="manufacturer">
                </p>

                <p class="field field--third">
                    <label for="size">Rozmiar</label>
                    <input type="text" id="size" name="size" placeholder="43 EU (9.5 US / 27.5 cm)">
                </p>

                <p class="field field--third">
                    <label for="optima-code">Kod Optima (formuła)</label>
                    <input class="input--mono" type="text" id="optima-code" name="optima_code">
                </p>

                <p class="field field--full">
                    <label for="product-name">Nazwa produktu w katalogu R-GOL</label>
                    <input class="input--upper" type="text" id="product-name" name="product_name">
                </p>

                <p class="hint field--full"><small>Towar objęty 24-miesięczną rękojmią konsumencką.</small></p>
            </fieldset>

            <fieldset class="card form-section form-section--details">
                <legend class="form-section__legend"><h2 class="section-title">3. Opis usterki, oczekiwania i przyjmujący pracownik</h2></legend>

                <fieldset class="choice-group field--full" data-quick-damages>
                    <legend class="field-label">Szybki wybór typowych uszkodzeń</legend>
                    <div class="chip-group">
                        <?php foreach ($commonDamages as $value => $label): ?>
                            <label class="chip chip--toggle">
                                <input type="checkbox" name="damages[]" value="<?= $this->e($value) ?>">
                                <?= $this->e($label) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <p class="field field--full">
                    <label for="description">
                        Szczegółowy opis uszkodzenia / zgłoszenia reklamacyjnego<span data-required-mark> *</span>
                        <small class="hint" data-optional-hint hidden>(opcjonalny — wybrano usterkę z szybkiego wyboru)</small>
                    </label>
                    <textarea id="description" name="description" rows="4" maxlength="1000" required data-damage-description></textarea>
                </p>

                <fieldset class="choice-group field--full">
                    <legend class="field-label">Żądanie / oczekiwania reklamacyjne klienta *</legend>
                    <div class="choice-grid">
                        <?php foreach ($claimTypes as $value => $label): ?>
                            <label class="choice-card">
                                <input type="radio" name="claim_type" value="<?= $this->e($value) ?>" required>
                                <?= $this->e($label) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <p class="field field--full field--highlight">
                    <label for="bank-account">Numer rachunku bankowego (26 cyfr — wymagany przy przelewie)</label>
                    <input class="input--iban" type="text" id="bank-account" name="bank_account"
                        inputmode="numeric" placeholder="PL 88 1050 1445 1000 0090 8123 4567">
                </p>

                <fieldset class="choice-group field--full" data-other>
                    <legend class="field-label">Przyjął (pracownik salonu) *</legend>
                    <div class="chip-group">
                        <?php foreach ($employees as $employee): ?>
                            <label class="chip">
                                <input type="radio" name="employee" value="<?= $this->e($employee) ?>" required>
                                <?= $this->e($employee) ?>
                            </label>
                        <?php endforeach; ?>
                        <label class="chip">
                            <input type="radio" name="employee" value="other" required>
                            Inna osoba…
                        </label>
                    </div>
                    <p class="field other-entry" data-other-entry hidden>
                        <label for="employee-other">Imię i nazwisko pracownika *</label>
                        <input type="text" id="employee-other" name="employee_other" maxlength="100" autocomplete="off" disabled>
                    </p>
                </fieldset>
            </fieldset>

            <footer class="form-actions">
                <label class="checkbox">
                    <input type="checkbox" name="print_protocol" value="1" checked>
                    Wydrukuj protokół dla klienta (A4)
                </label>

                <div class="form-actions__buttons">
                    <a class="btn btn--secondary" href="/complaints">Anuluj / wróć do listy</a>
                    <button class="btn btn--primary btn--lg" type="submit">Zapisz zgłoszenie i wygeneruj formularz A4 do druku</button>
                </div>
            </footer>
        </form>
