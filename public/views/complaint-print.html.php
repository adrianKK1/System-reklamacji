<?php
$customer = $complaint['customer'];
$product = $complaint['product'];
?>
    <header>
        <a href="/"><strong>R-GOL Kraków</strong></a>
        <p>Kraków Hub • Serwis reklamacji</p>
        <nav aria-label="Menu główne">
            <ul>
                <li><a href="/complaints">Zgłoszenia</a></li>
                <li><a href="/complaints/new">Nowy protokół</a></li>
                <li><a href="/complaints/<?= (int) $complaint['id'] ?>/print" aria-current="page">Wydruk protokołu</a></li>
                <li><a href="/expert">Magazyn Kraków</a></li>
            </ul>
        </nav>
        <a href="/login">Moje konto</a>
    </header>

    <main>
        <header>
            <a href="/complaints">Wróć do listy</a>
            <h1>Zgłoszenie <?= $this->e($complaint['number']) ?> <span>Oryginał</span></h1>
            <p>Podgląd formularza A4 przed przekazaniem do podpisu i kserowania.</p>

            <form action="/complaints/<?= (int) $complaint['id'] ?>/print" method="get">
                <label for="zoom">Dopasuj do strony</label>
                <select id="zoom" name="zoom">
                    <option>75%</option>
                    <option selected>100%</option>
                    <option>125%</option>
                </select>
            </form>
            <a href="/complaints/<?= (int) $complaint['id'] ?>/print.pdf">Pobierz PDF</a>
            <button type="button">Drukuj formularz A4</button>

            <dl>
                <dt>Drukarka</dt>
                <dd>HP LaserJet P1102 / szuflada 1</dd>
                <dt>Tryb</dt>
                <dd>1 egzemplarz (oryginał dla sklepu, kopia dla klienta)</dd>
                <dt>Marginesy</dt>
                <dd>5 mm (A4)</dd>
            </dl>
        </header>

        <article aria-labelledby="document-title">
            <header>
                <address>
                    <strong>R-GOL.COM</strong><br>
                    Salon piłkarski <?= $this->e($store['city']) ?> • <?= $this->e($store['address']) ?><br>
                    Infolinia serwisu: <a href="tel:+48<?= $this->e(str_replace(' ', '', $store['phone'])) ?>"><?= $this->e($store['phone']) ?></a><br>
                    <a href="mailto:<?= $this->e($store['email']) ?>"><?= $this->e($store['email']) ?></a>
                </address>

                <h2 id="document-title">Zgłoszenie reklamacyjne <small>Protokół przyjęcia towaru do ekspertyzy • oryginał</small></h2>

                <dl>
                    <dt>Identyfikator</dt>
                    <dd><?= $this->e($complaint['number']) ?></dd>
                    <dt>Data</dt>
                    <dd><time datetime="<?= $complaint['receivedAt']->format('Y-m-d') ?>"><?= $complaint['receivedAt']->format('d.m.Y') ?></time></dd>
                    <dt>Termin opinii</dt>
                    <dd><time datetime="<?= $complaint['deadline']->format('Y-m-d') ?>"><?= $complaint['deadline']->format('d.m.Y') ?></time></dd>
                </dl>
            </header>

            <section aria-labelledby="print-customer">
                <h3 id="print-customer">1. Dane zgłaszającego reklamację <small>Konsument</small></h3>
                <dl>
                    <dt>Imię i nazwisko</dt>
                    <dd><?= $this->e($customer['name']) ?></dd>
                    <dt>Telefon kontaktowy</dt>
                    <dd><?= $this->e($customer['phone']) ?></dd>
                    <dt>Adres e-mail</dt>
                    <dd><?= $this->e($customer['email']) ?></dd>
                    <dt>Adres korespondencyjny</dt>
                    <dd><?= $this->e($customer['address']) ?></dd>
                    <dt>Rachunek bankowy do ewentualnego zwrotu</dt>
                    <dd><?= $this->e($customer['bankAccount'] ?? 'brak') ?></dd>
                </dl>
            </section>

            <section aria-labelledby="print-product">
                <h3 id="print-product">2. Dane reklamowanego produktu</h3>
                <dl>
                    <dt>Nazwa produktu / model</dt>
                    <dd><?= $this->e($product['name']) ?></dd>
                    <dt>Producent</dt>
                    <dd><?= $this->e($product['brand']) ?></dd>
                    <dt>Kod katalogowy</dt>
                    <dd><?= $this->e($product['optimaCode']) ?></dd>
                    <dt>Rozmiar</dt>
                    <dd><?= $this->e($product['size']) ?></dd>
                    <dt>Data zakupu</dt>
                    <dd><time datetime="<?= $this->e($product['purchaseDate']) ?>"><?= (new DateTimeImmutable($product['purchaseDate']))->format('d.m.Y') ?></time></dd>
                    <dt>Dowód zakupu (paragon/faktura)</dt>
                    <dd><?= $this->e($product['receipt']) ?></dd>
                    <dt>Cena brutto</dt>
                    <dd><?= number_format($product['price'], 2, ',', ' ') ?> PLN</dd>
                </dl>
            </section>

            <section aria-labelledby="print-reason">
                <h3 id="print-reason">3. Przyczyna oraz przedmiot reklamacji <small>Opis wad</small></h3>
                <h4>Szczegółowy opis uszkodzenia</h4>
                <p><?= $this->e($complaint['damage']) ?></p>

                <h4>Żądanie reklamującego (oczekiwania klienta)</h4>
                <ul>
                    <?php foreach ($claimOptions as $option): ?>
                        <li><?= $option === $complaint['claimType'] ? '☑' : '☐' ?> <?= $this->e($option) ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <section aria-labelledby="print-signatures">
                <h3 id="print-signatures">Podpisy</h3>
                <div>
                    <h4>Oświadczenie klienta</h4>
                    <p>Potwierdzam zgodność powyższych danych oraz przekazanie czystego obuwia do weryfikacji przez rzeczoznawcę R-GOL.</p>
                    <p>Data i czytelny podpis klienta: ____________________</p>
                </div>
                <div>
                    <h4>Przyjęcie w salonie <?= $this->e($store['city']) ?></h4>
                    <p>Pracownik przyjmujący: <?= $this->e($complaint['employee']) ?> | Data: <?= $complaint['receivedAt']->format('d.m.Y') ?></p>
                    <p>Pieczątka salonu i podpis doradcy: ____________________</p>
                </div>
            </section>

            <section aria-labelledby="print-expert">
                <h3 id="print-expert">Sposób rozpatrzenia (wypełnia rzeczoznawca R-GOL)</h3>
                <p>Decyzja: ____________________</p>
                <p>Uzasadnienie: ____________________</p>
                <p>Data ekspertyzy: ________ Podpis rzeczoznawcy: ____________________</p>
            </section>

            <aside aria-labelledby="print-qr">
                <h3 id="print-qr">Śledź status online</h3>
                <!-- TODO: obraz kodu QR prowadzącego do strony statusu -->
                <p>Zeskanuj aparatem telefonu, aby śledzić etap rozpatrzenia reklamacji w hubie Kraków.</p>
                <a href="/status/<?= (int) $complaint['id'] ?>">reklamacje.r-gol.com/status/<?= (int) $complaint['id'] ?></a>
            </aside>

            <footer>
                <p>R-GOL sp. z o.o. • Górka 3D, 14-100 Ostróda</p>
                <p>Egz. 1/1</p>
            </footer>
        </article>
    </main>

    <footer>
        <p>R-GOL Kraków Hub</p>
        <p>System operacyjny reklamacji sprzętu piłkarskiego © <?= date('Y') ?></p>
    </footer>
