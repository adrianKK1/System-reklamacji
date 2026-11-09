<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> — R-GOL System Reklamacji</title>
</head>
<body>
    <header>
        <a href="/">
            <strong>R-GOL.COM</strong>
            <span>System reklamacji</span>
            <span>Kraków Hub</span>
        </a>

        <p>
            Punkt: <?= htmlspecialchars($store['city'] . ' ' . $store['street']) ?>
            (<?= htmlspecialchars($store['code']) ?>)
        </p>

        <form action="/complaints" method="get" role="search">
            <label for="search-query">Szukaj numeru reklamacji</label>
            <input type="search" id="search-query" name="q" placeholder="np. ALP/2026/105">
            <button type="submit">Szukaj</button>
        </form>

        <a href="/notifications">Powiadomienia</a>
        <a href="/profile">Moje konto</a>
    </header>

    <nav aria-label="Menu główne">
        <a href="/complaints/new" aria-current="page">Przyjmij reklamację</a>
        <ul>
            <li>
                <a href="/today">
                    Co dziś do zrobienia
                    <span>(<?= (int) $todoCount ?>)</span>
                </a>
            </li>
            <li><a href="/complaints?source=alp">Reklamacje ALP</a></li>
            <li><a href="/complaints?source=grom">Reklamacje GROM</a></li>
            <li><a href="/shipments">Paczki do centrali</a></li>
            <li><a href="/reports">Statystyki i raporty</a></li>
        </ul>
    </nav>

    <aside aria-label="Aktywny punkt">
        <p>Status: <strong>online</strong></p>
        <p><strong><?= htmlspecialchars($store['name']) ?></strong></p>
        <p><?= htmlspecialchars($store['code']) ?> • <?= htmlspecialchars($store['street']) ?></p>
    </aside>

    <main>
        <header>
            <nav aria-label="Ścieżka nawigacji">
                <ol>
                    <li>Formularz przyjęcia od klienta</li>
                    <li aria-current="page">
                        <?= htmlspecialchars($store['city'] . ' ' . $store['street']) ?>
                        (<?= htmlspecialchars($store['code']) ?>)
                    </li>
                </ol>
            </nav>

            <h1>Nowe zgłoszenie reklamacyjne — <?= htmlspecialchars($store['name']) ?></h1>

            <dl>
                <dt>Numer protokołu (punkt/rok/ID)</dt>
                <dd><strong><?= htmlspecialchars($protocolNumber) ?></strong></dd>

                <dt>Przyjęto</dt>
                <dd>
                    <time datetime="<?= $receivedAt->format('Y-m-d\TH:i') ?>">
                        <?= $receivedAt->format('d.m.Y, H:i') ?>
                    </time>
                </dd>

                <dt>Termin rozpatrzenia (+<?= (int) $considerationDays ?> dni)</dt>
                <dd>
                    <time datetime="<?= $deadline->format('Y-m-d') ?>">
                        <?= $deadline->format('d.m.Y') ?>
                    </time>
                </dd>
            </dl>
        </header>

        <form id="complaint-form" action="/complaints" method="post">
            <input type="hidden" name="protocol_number" value="<?= htmlspecialchars($protocolNumber) ?>">

            <fieldset>
                <legend>Od kogo przyjęte</legend>
                <?php foreach ($sources as $value => $label): ?>
                    <label>
                        <input type="radio" name="source" value="<?= htmlspecialchars($value) ?>"
                            <?= $value === 'alp' ? 'checked' : '' ?> required>
                        <?= htmlspecialchars($label) ?>
                    </label>
                <?php endforeach; ?>
            </fieldset>

            <fieldset>
                <legend><h2>1. Dane klienta i kontakt</h2></legend>

                <p>
                    <label for="customer-name">Imię i nazwisko klienta *</label>
                    <input type="text" id="customer-name" name="customer_name"
                        autocomplete="name" required>
                </p>

                <p>
                    <label for="customer-phone">Telefon kontaktowy (9 cyfr) *</label>
                    <input type="tel" id="customer-phone" name="customer_phone"
                        pattern="\d{3} ?\d{3} ?\d{3}" placeholder="512 890 341"
                        autocomplete="tel-national" required>
                </p>

                <p>
                    <label for="customer-email">E-mail do powiadomień *</label>
                    <input type="email" id="customer-email" name="customer_email"
                        autocomplete="email" required>
                </p>

                <p>
                    <label for="customer-address">Adres do korespondencji papierowej</label>
                    <input type="text" id="customer-address" name="customer_address"
                        autocomplete="street-address" placeholder="brak">
                </p>
            </fieldset>

            <fieldset>
                <legend><h2>2. Dane produktu</h2></legend>

                <p>
                    <label for="purchase-date">Data zakupu *</label>
                    <input type="date" id="purchase-date" name="purchase_date"
                        max="<?= $receivedAt->format('Y-m-d') ?>" required>
                </p>

                <p>
                    <label for="receipt-number">Dowód sprzedaży (Optima) *</label>
                    <input type="text" id="receipt-number" name="receipt_number"
                        placeholder="PA/2026/03/01492" required>
                </p>

                <p>
                    <label for="price">Cena towaru brutto (PLN) *</label>
                    <input type="number" id="price" name="price" min="0" step="0.01" required>
                </p>

                <p>
                    <label for="assortment">Rodzaj asortymentu *</label>
                    <select id="assortment" name="assortment" required>
                        <?php foreach ($assortments as $value => $label): ?>
                            <option value="<?= htmlspecialchars($value) ?>"><?= htmlspecialchars($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </p>

                <p>
                    <label for="manufacturer-code">Kod producenta *</label>
                    <input type="text" id="manufacturer-code" name="manufacturer_code"
                        placeholder="DJ2837-001" required>
                </p>

                <!-- TODO: komunikat o znalezieniu kodu w historii i autouzupełnieniu pól poniżej -->
                <p role="status"></p>

                <p>
                    <label for="manufacturer">Producent</label>
                    <input type="text" id="manufacturer" name="manufacturer">
                </p>

                <p>
                    <label for="size">Rozmiar</label>
                    <input type="text" id="size" name="size" placeholder="43 EU (9.5 US / 27.5 cm)">
                </p>

                <p>
                    <label for="optima-code">Kod Optima (formuła)</label>
                    <input type="text" id="optima-code" name="optima_code">
                </p>

                <p>
                    <label for="product-name">Nazwa produktu w katalogu R-GOL</label>
                    <input type="text" id="product-name" name="product_name">
                </p>

                <p><small>Towar objęty 24-miesięczną rękojmią konsumencką.</small></p>
            </fieldset>

            <fieldset>
                <legend><h2>3. Opis usterki, oczekiwania i przyjmujący pracownik</h2></legend>

                <fieldset>
                    <legend>Szybki wybór typowych uszkodzeń</legend>
                    <?php foreach ($commonDamages as $value => $label): ?>
                        <label>
                            <input type="checkbox" name="damages[]" value="<?= htmlspecialchars($value) ?>">
                            <?= htmlspecialchars($label) ?>
                        </label>
                    <?php endforeach; ?>
                </fieldset>

                <p>
                    <label for="description">Szczegółowy opis uszkodzenia / zgłoszenia reklamacyjnego *</label>
                    <textarea id="description" name="description" rows="4" maxlength="1000" required></textarea>
                </p>

                <fieldset>
                    <legend>Żądanie / oczekiwania reklamacyjne klienta *</legend>
                    <?php foreach ($claimTypes as $value => $label): ?>
                        <label>
                            <input type="radio" name="claim_type" value="<?= htmlspecialchars($value) ?>" required>
                            <?= htmlspecialchars($label) ?>
                        </label>
                    <?php endforeach; ?>
                </fieldset>

                <p>
                    <label for="bank-account">Numer rachunku bankowego (26 cyfr — wymagany przy przelewie)</label>
                    <input type="text" id="bank-account" name="bank_account"
                        inputmode="numeric" placeholder="PL 88 1050 1445 1000 0090 8123 4567">
                </p>

                <fieldset>
                    <legend>Przyjął (pracownik salonu) *</legend>
                    <?php foreach ($employees as $employee): ?>
                        <label>
                            <input type="radio" name="employee" value="<?= htmlspecialchars($employee) ?>" required>
                            <?= htmlspecialchars($employee) ?>
                        </label>
                    <?php endforeach; ?>
                </fieldset>
            </fieldset>

            <footer>
                <label>
                    <input type="checkbox" name="print_protocol" value="1" checked>
                    Wydrukuj protokół dla klienta (A4)
                </label>

                <a href="/complaints">Anuluj / wróć do listy</a>
                <button type="submit">Zapisz zgłoszenie i wygeneruj formularz A4 do druku</button>
            </footer>
        </form>
    </main>
</body>
</html>
