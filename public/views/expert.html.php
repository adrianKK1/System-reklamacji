<?php
$customer = $current['customer'];
$product = $current['product'];
?>
        <h1>Panel rzeczoznawcy — <?= $this->e($warehouse['name']) ?></h1>

        <section aria-labelledby="expert-kpi">
            <h2 id="expert-kpi">Stan kolejki</h2>
            <ul>
                <?php foreach ($kpis as $kpi): ?>
                    <li>
                        <article>
                            <h3><?= $this->e($kpi['label']) ?></h3>
                            <p><strong><?= (int) $kpi['value'] ?></strong></p>
                            <p><?= $this->e($kpi['note']) ?></p>
                        </article>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section aria-labelledby="priority-heading">
            <header>
                <h2 id="priority-heading">Priorytet na dziś: jutro lub dziś mija 14 dni!</h2>
                <p>
                    Rzeczoznawca ocenia rano – wewnętrzny transport kurierski do salonu R-GOL Kraków ALP
                    (Aleja Pokoju) wyjeżdża o godz. <time>13:00</time>.
                </p>
                <p role="alert">2 zgłoszenia wymagają decyzji przed godz. 12:00</p>
            </header>

            <article aria-labelledby="current-complaint">
                <header>
                    <h3 id="current-complaint">Protokół: <?= $this->e($current['number']) ?></h3>
                    <p>Salon R-GOL Kraków (Aleja Pokoju 44)</p>
                    <p>
                        Termin UOKiK:
                        <time datetime="<?= $current['deadline']->format('Y-m-d') ?>"><?= $current['deadline']->format('d.m.Y') ?></time>
                        • Kolejka: pilna #1
                    </p>
                </header>

                <section aria-labelledby="metrics-heading">
                    <h4 id="metrics-heading">Metryka zgłoszenia reklamacyjnego</h4>
                    <dl>
                        <dt>Model obuwia</dt>
                        <dd><?= $this->e($product['name']) ?></dd>
                        <dt>Rozmiar</dt>
                        <dd><?= $this->e($product['size']) ?></dd>
                        <dt>SKU</dt>
                        <dd><?= $this->e($product['code']) ?></dd>
                        <dt>Cena</dt>
                        <dd><?= number_format($product['price'], 2, ',', ' ') ?> PLN</dd>
                        <dt>Zgłaszający</dt>
                        <dd><?= $this->e($customer['name']) ?>, <?= $this->e($customer['phone']) ?></dd>
                        <dt>Przyjęto w salonie ALP</dt>
                        <dd><time datetime="<?= $current['receivedAt']->format('Y-m-d\TH:i') ?>"><?= $current['receivedAt']->format('d.m.Y, H:i') ?></time></dd>
                        <dt>Data i dowód zakupu</dt>
                        <dd><?= (new DateTimeImmutable($product['purchaseDate']))->format('d.m.Y') ?>, <?= $this->e($product['receipt']) ?></dd>
                        <dt>Żądanie klienta</dt>
                        <dd><?= $this->e($current['claimType']) ?></dd>
                    </dl>

                    <h5>Opis uszkodzenia zgłoszony przez klienta w sklepie</h5>
                    <blockquote><p><?= $this->e($current['damage']) ?></p></blockquote>

                    <h5>Zdjęcia wady z salonu (3 załączniki)</h5>
                    <!-- TODO: miniatury zdjęć wczytywane z bazy (public/uploads) -->
                    <ul>
                        <li><a href="#photo-1">#1 Czub</a></li>
                        <li><a href="#photo-2">#2 Kołek</a></li>
                        <li><a href="#photo-3">#3 Profil</a></li>
                    </ul>
                </section>

                <section aria-labelledby="decision-heading">
                    <h4 id="decision-heading">Decyzja i protokół rzeczoznawcy (GROM) <small>Wymóg formalny art. 7a</small></h4>

                    <form action="/expert/<?= (int) $current['id'] ?>/verdict" method="post">
                        <fieldset>
                            <legend>Wynik orzeczenia merytorycznego</legend>
                            <?php foreach ($verdicts as $value => $verdict): ?>
                                <label>
                                    <input type="radio" name="verdict" value="<?= $this->e($value) ?>" required>
                                    <?= $this->e($verdict['label']) ?>
                                </label>
                            <?php endforeach; ?>
                        </fieldset>

                        <p>
                            <label for="decided-at">Rozpatrzono dnia</label>
                            <input type="date" id="decided-at" name="decided_at" value="<?= $today->format('Y-m-d') ?>" required>
                        </p>
                        <p>
                            <label for="returned-at">Zwrócono dnia (transport do salonu ALP)</label>
                            <input type="date" id="returned-at" name="returned_at" value="<?= $today->format('Y-m-d') ?>">
                        </p>

                        <fieldset>
                            <legend>Procedura serwisowa: szewc Grzegórzki (KRK-REP) <small>opcjonalne</small></legend>
                            <p>
                                <label for="repair-sent">Data przekazania do szewca</label>
                                <input type="date" id="repair-sent" name="repair_sent_at">
                            </p>
                            <p>
                                <label for="repair-returned">Data odbioru od szewca</label>
                                <input type="date" id="repair-returned" name="repair_returned_at">
                            </p>
                            <p><small>Wypełnij wyłącznie w przypadku wyboru statusu „Naprawa u szewca”. Czas standardowej naprawy w punkcie partnerskim wynosi do 48h roboczych.</small></p>
                        </fieldset>

                        <p>
                            <label for="justification">Informacje dodatkowe / uzasadnienie decyzji dla klienta i salonu</label>
                            <textarea id="justification" name="justification" rows="4"></textarea>
                        </p>

                        <p>Podpis rzeczoznawcy: <strong><?= $this->e($warehouse['expert']) ?></strong></p>

                        <button type="submit">Zapisz ocenę i przekaż na listę powiadomień sklepu ALP</button>
                        <a href="/complaints/<?= (int) $current['id'] ?>/print">Wydrukuj orzeczenie rzeczoznawcy (PDF/A4)</a>
                        <a href="/expert?next=1">Następne z kolejki pilnej (1/2)</a>
                    </form>
                </section>
            </article>
        </section>

        <section aria-labelledby="queue-heading">
            <header>
                <h2 id="queue-heading">Pozostała kolejka zgłoszeń do oceny</h2>
                <p>Zgłoszenia w standardowym toku 14-dniowym (termin UOKiK: od 2 do 13 dni roboczych). <?= $this->e($warehouse['name']) ?> <?= $this->e($warehouse['code']) ?>.</p>
                <nav aria-label="Filtr kategorii">
                    <ul>
                        <li><a href="/expert" aria-current="true">Wszystkie oczekujące <span><?= (int) $queueTotal ?></span></a></li>
                        <li><a href="/expert?category=boots">Buty piłkarskie (7)</a></li>
                        <li><a href="/expert?category=gloves">Rękawice (1)</a></li>
                        <li><a href="/expert?category=clothing">Odzież (1)</a></li>
                    </ul>
                </nav>
            </header>

            <table>
                <thead>
                    <tr>
                        <th scope="col">ID reklamacji</th>
                        <th scope="col">Data wpływu</th>
                        <th scope="col">Termin (14 dni)</th>
                        <th scope="col">Klient</th>
                        <th scope="col">Produkt / SKU</th>
                        <th scope="col">Zgłoszona wada</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($queue as $row): ?>
                        <?php $receivedAt = new DateTimeImmutable($row['receivedAt']); ?>
                        <tr>
                            <th scope="row"><?= $this->e($row['number']) ?> <small><?= $this->e($row['source']) ?></small></th>
                            <td><time datetime="<?= $receivedAt->format('Y-m-d\TH:i') ?>"><?= $receivedAt->format('d.m.Y H:i') ?></time></td>
                            <td>Pozostało: <?= (int) $row['daysLeft'] ?> dni</td>
                            <td><?= $this->e($row['customer']) ?> <small><?= $this->e($row['phone']) ?></small></td>
                            <td><?= $this->e($row['product']) ?> <small><?= $this->e($row['sku']) ?></small></td>
                            <td><?= $this->e($row['damage']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <footer>
                <p>Pokazano <?= count($queue) ?> z <?= (int) $queueTotal ?> oczekujących zgłoszeń • <?= $this->e($warehouse['name']) ?> <?= $this->e($warehouse['code']) ?></p>
                <nav aria-label="Stronicowanie">
                    <ul>
                        <li><span aria-disabled="true">Poprzednia</span></li>
                        <li><a href="/expert?page=1" aria-current="page">1</a></li>
                        <li><a href="/expert?page=2">2</a></li>
                        <li><a href="/expert?page=2">Następna</a></li>
                    </ul>
                </nav>
            </footer>
        </section>
