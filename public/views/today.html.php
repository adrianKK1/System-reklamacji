        <header>
            <p>Dashboard operacyjny • Centrum reklamacji Kraków</p>
            <h1>Co dziś do zrobienia — zadania <?= $this->e($store['name']) ?></h1>
            <p>Priorytetowe akcje, upływające terminy 14-dniowe i powiadomienia klientów stacjonarnych.</p>
            <p>
                Dzisiaj: <time datetime="<?= $today->format('Y-m-d') ?>"><?= $today->format('d.m.Y') ?></time>
                <a href="/">Odśwież listę</a>
            </p>
        </header>

        <nav aria-label="Filtr zadań">
            <ul>
                <li><a href="/" aria-current="page">Wszystkie (<?= (int) $todoCount ?>)</a></li>
                <li><a href="/?filter=urgent">Pilne 14 dni (<?= count($urgent) ?>)</a></li>
                <li><a href="/?filter=notify">Do powiadomienia (<?= count($returned) ?>)</a></li>
            </ul>
            <form action="/complaints" method="get" role="search">
                <label for="today-search">Szukaj po ID, nazwisku lub telefonie</label>
                <input type="search" id="today-search" name="q">
            </form>
        </nav>

        <section aria-labelledby="summary-heading">
            <h2 id="summary-heading">Podsumowanie dnia</h2>
            <ul>
                <?php foreach ($summary as $card): ?>
                    <li>
                        <article>
                            <h3><?= $this->e($card['label']) ?></h3>
                            <p><data value="<?= (int) $card['value'] ?>"><?= (int) $card['value'] ?></data> <?= $this->e($card['unit']) ?></p>
                            <p><?= $this->e($card['note']) ?></p>
                        </article>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section aria-labelledby="urgent-heading">
            <h2 id="urgent-heading">Pilne: jutro mija ustawowy termin 14 dni na rozpatrzenie! (<?= count($urgent) ?> zgłoszenia)</h2>
            <p role="alert">
                Brak rejestracji decyzji w systemie w terminie 14 dni skutkuje prawnym uznaniem roszczenia
                klienta wraz z pełnym kosztem.
            </p>

            <?php foreach ($urgent as $complaint): ?>
                <article>
                    <header>
                        <h3><a href="/complaints/<?= (int) $complaint['id'] ?>/print"><?= $this->e($complaint['number']) ?></a></h3>
                        <p>Dzień <?= 14 - (int) $complaint['daysLeft'] ?>/14</p>
                    </header>
                    <p>
                        <strong><?= $this->e($complaint['customer']['name']) ?></strong>
                        <a href="tel:<?= $this->e(str_replace(' ', '', $complaint['customer']['phone'])) ?>"><?= $this->e($complaint['customer']['phone']) ?></a>
                        <span><?= $this->e($complaint['product']['brand']) ?></span>
                    </p>
                    <p><?= $this->e($complaint['product']['name']) ?> (rozm. <?= $this->e($complaint['product']['size']) ?>)</p>
                    <p><?= $this->e($complaint['statusLabel']) ?></p>
                    <p>
                        Nieprzekraczalny termin:
                        <time datetime="<?= $complaint['deadline']->format('Y-m-d') ?>T23:59"><?= $complaint['deadline']->format('d.m') ?> 23:59</time>
                    </p>
                    <a href="tel:<?= $this->e(str_replace(' ', '', $complaint['customer']['phone'])) ?>">Zadzwoń</a>
                </article>
            <?php endforeach; ?>
        </section>

        <section aria-labelledby="returned-heading">
            <header>
                <h2 id="returned-heading">Wróciły dziś z Gromadzkiej — wyślij powiadomienie / zleć przelew (<?= count($returned) ?>)</h2>
                <p>Paczka kurierska z magazynu centralnego Gromadzka odebrana o 09:15. Wymagane powiadomienie klientów o decyzji.</p>
                <a href="/m/sms">Wyślij zbiorczo SMS-y</a>
            </header>

            <table>
                <thead>
                    <tr>
                        <th scope="col">ID zgłoszenia</th>
                        <th scope="col">Klient i kontakt</th>
                        <th scope="col">Produkt i zgłoszona wada</th>
                        <th scope="col">Wynik rzeczoznawcy</th>
                        <th scope="col">Rozliczenie / zadanie</th>
                        <th scope="col">Akcja operacyjna</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($returned as $row): ?>
                        <tr>
                            <th scope="row"><?= $this->e($row['number']) ?> <small><?= $this->e($row['receivedAt']) ?></small></th>
                            <td><?= $this->e($row['customer']) ?> <a href="tel:<?= $this->e(str_replace(' ', '', $row['phone'])) ?>"><?= $this->e($row['phone']) ?></a></td>
                            <td><?= $this->e($row['product']) ?> <small>Wada: <?= $this->e($row['damage']) ?></small></td>
                            <td><?= $this->e($row['verdict']) ?></td>
                            <td><strong><?= $this->e($row['settlement']) ?></strong> <?= $this->e($row['task']) ?></td>
                            <td>
                                <form action="/complaints/notify" method="post">
                                    <input type="hidden" name="number" value="<?= $this->e($row['number']) ?>">
                                    <button type="submit"><?= $this->e($row['action']) ?></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <footer>
                <p>Sklep stacjonarny ALP: po wysłaniu SMS towar automatycznie przechodzi do statusu „Gotowy do wydania”.</p>
            </footer>
        </section>
