<?php
/** @var \App\Model\Complaint $complaint */
$receivedAt = $complaint->getCreatedAt();
$deadline = $complaint->getDeadline();
// Usterki zaznaczone z listy (klucze → etykiety) + opis własny
$damageTexts = array_map(static fn (string $key): string => $commonDamages[$key] ?? $key, $complaint->getDamages());
if ($complaint->getDescription() !== null) {
    $damageTexts[] = $complaint->getDescription();
}
?>
    <header class="print-bar">
        <a class="brand print-bar__brand" href="/"><strong class="brand__name">R-GOL<span class="brand__accent"> Kraków</span></strong></a>
        <p class="brand__tagline">Kraków Hub • Serwis reklamacji</p>
        <nav class="print-bar__nav" aria-label="Menu główne">
            <ul class="main-nav__list">
                <li><a class="main-nav__link" href="/complaints">Zgłoszenia</a></li>
                <li><a class="main-nav__link" href="/complaints/new">Nowy protokół</a></li>
                <li><a class="main-nav__link" href="/complaints/<?= (int) $complaint->getId() ?>/print" aria-current="page">Wydruk protokołu</a></li>
                <li><a class="main-nav__link" href="/expert">Magazyn Kraków</a></li>
            </ul>
        </nav>
        <a class="topbar__link topbar__link--account" href="/login">Moje konto</a>
    </header>

    <main class="print-page">
        <header class="print-toolbar">
            <?php if ($justCreated ?? false): ?>
                <p class="alert alert--success print-toolbar__notice" role="status">Przyjęto reklamację <?= $this->e($complaint->getNumber()) ?>. Protokół jest gotowy do druku i podpisu klienta.</p>
            <?php endif; ?>

            <a class="btn btn--ghost btn--sm print-toolbar__back" href="/complaints">← Wróć do listy</a>
            <div class="print-toolbar__title">
                <h1 class="page-title">Zgłoszenie <?= $this->e($complaint->getNumber()) ?> <span class="label label--brand">Oryginał</span></h1>
                <p class="hint">Podgląd formularza A4 przed przekazaniem do podpisu i kserowania.</p>
            </div>

            <div class="print-toolbar__actions">
                <form class="per-page" action="/complaints/<?= (int) $complaint->getId() ?>/print" method="get">
                    <p class="field field--inline">
                        <label for="zoom">Dopasuj do strony</label>
                        <select id="zoom" name="zoom">
                            <option>75%</option>
                            <option selected>100%</option>
                            <option>125%</option>
                        </select>
                    </p>
                </form>
                <a class="btn btn--secondary" href="/complaints/<?= (int) $complaint->getId() ?>/print.pdf">Pobierz PDF</a>
                <button class="btn btn--primary btn--lg" type="button" data-print>Drukuj formularz A4</button>
            </div>

            <dl class="print-meta">
                <div>
                    <dt>Drukarka</dt>
                    <dd>HP LaserJet P1102 / szuflada 1</dd>
                </div>
                <div>
                    <dt>Tryb</dt>
                    <dd>1 egzemplarz (oryginał dla sklepu, kopia dla klienta)</dd>
                </div>
                <div>
                    <dt>Marginesy</dt>
                    <dd>5 mm (A4)</dd>
                </div>
            </dl>
        </header>

        <article class="sheet" aria-labelledby="document-title">
            <header class="sheet__header">
                <address class="sheet__address">
                    <strong class="sheet__logo">R-GOL<span class="brand__accent">.COM</span></strong><br>
                    Salon piłkarski <?= $this->e($store['city']) ?> • <?= $this->e($store['address']) ?><br>
                    Infolinia serwisu: <a href="tel:+48<?= $this->e(str_replace(' ', '', $store['phone'])) ?>"><?= $this->e($store['phone']) ?></a><br>
                    <a href="mailto:<?= $this->e($store['email']) ?>"><?= $this->e($store['email']) ?></a>
                </address>

                <h2 class="sheet__title" id="document-title">Zgłoszenie reklamacyjne <small>Protokół przyjęcia towaru do ekspertyzy • oryginał</small></h2>

                <dl class="sheet__id">
                    <div>
                        <dt>Identyfikator</dt>
                        <dd class="sheet__number"><?= $this->e($complaint->getNumber()) ?></dd>
                    </div>
                    <div>
                        <dt>Data</dt>
                        <dd><time datetime="<?= $receivedAt->format('Y-m-d') ?>"><?= $receivedAt->format('d.m.Y') ?></time></dd>
                    </div>
                    <div>
                        <dt>Termin opinii</dt>
                        <dd><time datetime="<?= $deadline->format('Y-m-d') ?>"><?= $deadline->format('d.m.Y') ?></time></dd>
                    </div>
                </dl>
            </header>

            <section class="sheet__section" aria-labelledby="print-customer">
                <h3 class="sheet__heading" id="print-customer">1. Dane zgłaszającego reklamację <small>Konsument</small></h3>
                <dl class="sheet__facts">
                    <div><dt>Imię i nazwisko</dt><dd><?= $this->e($complaint->getCustomerName()) ?></dd></div>
                    <div><dt>Telefon kontaktowy</dt><dd><?= $this->e($complaint->getCustomerPhone()) ?></dd></div>
                    <div><dt>Adres e-mail</dt><dd><?= $this->e($complaint->getCustomerEmail() !== '' ? $complaint->getCustomerEmail() : 'brak (powiadomienia SMS)') ?></dd></div>
                    <div><dt>Adres korespondencyjny</dt><dd><?= $this->e($complaint->getCustomerAddress() ?? 'brak (odbiór osobisty w salonie)') ?></dd></div>
                    <div><dt>Rachunek bankowy do ewentualnego zwrotu</dt><dd><?= $this->e($complaint->getBankAccount() ?? 'brak') ?></dd></div>
                </dl>
            </section>

            <section class="sheet__section" aria-labelledby="print-product">
                <h3 class="sheet__heading" id="print-product">2. Dane reklamowanego produktu</h3>
                <dl class="sheet__facts">
                    <div class="sheet__fact--wide"><dt>Nazwa produktu / model</dt><dd><?= $this->e($complaint->getProductName() ?? '—') ?></dd></div>
                    <div><dt>Producent</dt><dd><?= $this->e($complaint->getManufacturer() ?? '—') ?></dd></div>
                    <div><dt>Kod katalogowy</dt><dd><?= $this->e($complaint->getOptimaCode() ?? $complaint->getManufacturerCode()) ?></dd></div>
                    <div><dt>Rozmiar</dt><dd><?= $this->e($complaint->getSize() ?? '—') ?></dd></div>
                    <div><dt>Data zakupu</dt><dd><time datetime="<?= $complaint->getPurchaseDate()->format('Y-m-d') ?>"><?= $complaint->getPurchaseDate()->format('d.m.Y') ?></time></dd></div>
                    <div><dt>Dowód zakupu (paragon/faktura)</dt><dd><?= $this->e($complaint->getReceiptNumber()) ?></dd></div>
                    <div><dt>Cena brutto</dt><dd><?= number_format((float) $complaint->getPrice(), 2, ',', ' ') ?> PLN</dd></div>
                </dl>
            </section>

            <section class="sheet__section" aria-labelledby="print-reason">
                <h3 class="sheet__heading" id="print-reason">3. Przyczyna oraz przedmiot reklamacji <small>Opis wad</small></h3>
                <h4 class="sheet__label">Szczegółowy opis uszkodzenia</h4>
                <p class="sheet__box"><?= $this->e(implode('. ', $damageTexts)) ?></p>

                <h4 class="sheet__label">Żądanie reklamującego (oczekiwania klienta)</h4>
                <ul class="sheet__claims">
                    <?php foreach ($claimTypes as $value => $label): ?>
                        <?php $checked = $value === $complaint->getClaimType(); ?>
                        <li class="sheet__claim<?= $checked ? ' sheet__claim--checked' : '' ?>"><?= $checked ? '☑' : '☐' ?> <?= $this->e($label) ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <section class="sheet__signatures" aria-labelledby="print-signatures">
                <h3 class="visually-hidden" id="print-signatures">Podpisy</h3>
                <div class="sheet__section">
                    <h4 class="sheet__label">Oświadczenie klienta</h4>
                    <p class="sheet__small">Potwierdzam zgodność powyższych danych oraz przekazanie czystego obuwia do weryfikacji przez rzeczoznawcę R-GOL.</p>
                    <p class="sheet__sign">Data i czytelny podpis klienta: <span class="sheet__blank"></span></p>
                </div>
                <div class="sheet__section">
                    <h4 class="sheet__label">Przyjęcie w salonie <?= $this->e($store['city']) ?></h4>
                    <p class="sheet__small">Pracownik przyjmujący: <strong><?= $this->e($complaint->getEmployee()) ?></strong> | Data: <?= $receivedAt->format('d.m.Y') ?></p>
                    <p class="sheet__sign">Pieczątka salonu i podpis doradcy: <span class="sheet__blank"></span></p>
                </div>
            </section>

            <div class="sheet__bottom">
                <section class="sheet__section" aria-labelledby="print-expert">
                    <h3 class="sheet__heading" id="print-expert">Sposób rozpatrzenia (wypełnia rzeczoznawca R-GOL)</h3>
                    <p class="sheet__sign">Decyzja: <span class="sheet__blank"></span></p>
                    <p class="sheet__sign">Uzasadnienie: <span class="sheet__blank"></span></p>
                    <p class="sheet__sign">Data ekspertyzy: <span class="sheet__blank sheet__blank--short"></span> Podpis rzeczoznawcy: <span class="sheet__blank"></span></p>
                </section>

                <aside class="sheet__section sheet__qr" aria-labelledby="print-qr">
                    <!-- TODO: obraz kodu QR prowadzącego do strony statusu -->
                    <div class="sheet__qr-code" aria-hidden="true"></div>
                    <div>
                        <h3 class="sheet__qr-title" id="print-qr">Śledź status online</h3>
                        <p class="sheet__small">Zeskanuj aparatem telefonu, aby śledzić etap rozpatrzenia reklamacji w hubie Kraków.</p>
                        <a class="sheet__url" href="/status/<?= (int) $complaint->getId() ?>">reklamacje.r-gol.com/status/<?= (int) $complaint->getId() ?></a>
                    </div>
                </aside>
            </div>

            <footer class="sheet__footer">
                <p>R-GOL sp. z o.o. • Górka 3D, 14-100 Ostróda</p>
                <p>Egz. 1/1</p>
            </footer>
        </article>
    </main>

    <footer class="site-footer">
        <p>R-GOL Kraków Hub</p>
        <p>System operacyjny reklamacji sprzętu piłkarskiego © <?= date('Y') ?></p>
    </footer>
