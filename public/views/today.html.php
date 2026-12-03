        <header class="page-header page-header--dashboard">
            <div class="page-header__main">
                <p class="eyebrow">Dashboard operacyjny • Centrum reklamacji Kraków</p>
                <h1 class="page-title">
                    Co dziś do zrobienia
                    <span class="page-title__accent">— zadania <?= $this->e($store['name']) ?></span>
                </h1>
                <p class="lead">Priorytetowe akcje, upływające terminy 14-dniowe i powiadomienia klientów stacjonarnych.</p>
            </div>
            <p class="page-header__aside">
                <span class="live-badge">Dzisiaj: <time datetime="<?= $today->format('Y-m-d') ?>"><?= $today->format('d.m.Y') ?></time></span>
                <a class="btn btn--ghost btn--sm" href="/">Odśwież listę</a>
            </p>
        </header>

        <?php if (($error ?? null) !== null): ?>
            <p class="alert alert--danger" role="alert"><?= $this->e($error) ?></p>
        <?php endif; ?>

        <?php if (($notifiedNumber ?? null) !== null): ?>
            <p class="alert alert--success" role="status">Oznaczono zadanie dla reklamacji <?= $this->e($notifiedNumber) ?> jako wykonane.</p>
        <?php endif; ?>

        <nav class="filter-bar" aria-label="Filtr zadań">
            <ul class="pills__list">
                <li><a class="pill" href="/" aria-current="page">Wszystkie (<?= (int) $todoCount ?>)</a></li>
                <li><a class="pill pill--danger" href="/?filter=urgent">Pilne 14 dni (<?= count($urgent) ?>)</a></li>
                <li><a class="pill" href="/?filter=notify">Do powiadomienia (<?= count($returned) ?>)</a></li>
            </ul>
            <form class="filter-bar__search" action="/complaints" method="get" role="search">
                <p class="field">
                    <label class="visually-hidden" for="today-search">Szukaj po ID, nazwisku lub telefonie</label>
                    <input type="search" id="today-search" name="q" placeholder="Szukaj po ID, nazwisku lub telefonie…">
                </p>
            </form>
        </nav>

        <section aria-labelledby="summary-heading">
            <h2 class="visually-hidden" id="summary-heading">Podsumowanie dnia</h2>
            <ul class="stats">
                <?php foreach ($summary as $card): ?>
                    <li>
                        <article class="stat<?= $card['tone'] !== null ? ' stat--' . $this->e($card['tone']) : '' ?>">
                            <h3 class="stat__label"><?= $this->e($card['label']) ?></h3>
                            <p class="stat__value">
                                <data value="<?= (int) $card['value'] ?>"><?= (int) $card['value'] ?></data>
                                <small class="stat__note"><?= $this->e($card['unit']) ?></small>
                            </p>
                            <p class="stat__hint"><?= $this->e($card['note']) ?></p>
                        </article>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="urgent" aria-labelledby="urgent-heading">
            <header class="alert alert--danger">
                <h2 class="alert__title" id="urgent-heading">Pilne: jutro mija ustawowy termin 14 dni na rozpatrzenie! (<?= count($urgent) ?> zgłoszenia)</h2>
                <p role="alert">
                    Brak rejestracji decyzji w systemie w terminie 14 dni skutkuje prawnym uznaniem roszczenia
                    klienta wraz z pełnym kosztem.
                </p>
            </header>

            <?php foreach ($urgent as $complaint): ?>
                <?php $phoneLink = 'tel:' . str_replace(' ', '', $complaint['customer']['phone']); ?>
                <article class="task-card">
                    <header class="task-card__head">
                        <h3><a class="task-card__number" href="/complaints/<?= (int) $complaint['id'] ?>/print"><?= $this->e($complaint['number']) ?></a></h3>
                        <p class="task-card__day">Dzień <?= 14 - (int) $complaint['daysLeft'] ?>/14</p>
                    </header>
                    <p class="task-card__customer">
                        <strong><?= $this->e($complaint['customer']['name']) ?></strong>
                        <a href="<?= $this->e($phoneLink) ?>"><?= $this->e($complaint['customer']['phone']) ?></a>
                        <span class="label"><?= $this->e($complaint['product']['brand']) ?></span>
                    </p>
                    <p class="task-card__product"><?= $this->e($complaint['product']['name']) ?> (rozm. <?= $this->e($complaint['product']['size']) ?>)</p>
                    <p class="task-card__status"><?= $this->e($complaint['statusLabel']) ?></p>
                    <p class="task-card__deadline">
                        <span class="task-card__deadline-label">Nieprzekraczalny termin</span>
                        <time datetime="<?= $complaint['deadline']->format('Y-m-d') ?>T23:59"><?= $complaint['deadline']->format('d.m') ?> 23:59</time>
                    </p>
                    <a class="btn btn--secondary btn--sm task-card__call" href="<?= $this->e($phoneLink) ?>">Zadzwoń</a>
                </article>
            <?php endforeach; ?>
        </section>

        <section class="card register" aria-labelledby="returned-heading">
            <header class="section-header">
                <div>
                    <h2 class="section-title" id="returned-heading">Wróciły dziś z Gromadzkiej — wyślij powiadomienie / zleć przelew (<?= count($returned) ?>)</h2>
                    <p class="hint">Paczka kurierska z magazynu centralnego Gromadzka odebrana o 09:15. Wymagane powiadomienie klientów o decyzji.</p>
                </div>
                <a class="btn btn--primary btn--sm" href="/m/sms">Wyślij zbiorczo SMS-y</a>
            </header>

            <div class="table-wrap" role="region" aria-labelledby="returned-heading" tabindex="0">
                <table class="data-table">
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
                                <th scope="row"><span class="data-table__id"><?= $this->e($row['number']) ?></span> <small><?= $this->e($row['receivedAt']) ?></small></th>
                                <td>
                                    <span class="data-table__primary"><?= $this->e($row['customer']) ?></span>
                                    <a href="tel:<?= $this->e(str_replace(' ', '', $row['phone'])) ?>"><?= $this->e($row['phone']) ?></a>
                                </td>
                                <td>
                                    <span class="data-table__primary"><?= $this->e($row['product']) ?></span>
                                    <small>Wada: <?= $this->e($row['damage']) ?></small>
                                </td>
                                <td>
                                    <span class="tag tag--multiline<?= $row['verdictTone'] !== null ? ' tag--' . $this->e($row['verdictTone']) : '' ?>"><?= $this->e($row['verdict']) ?></span>
                                </td>
                                <td>
                                    <strong class="data-table__primary"><?= $this->e($row['settlement']) ?></strong>
                                    <small><?= $this->e($row['task']) ?></small>
                                </td>
                                <td>
                                    <form action="/complaints/notify" method="post">
                                        <input type="hidden" name="number" value="<?= $this->e($row['number']) ?>">
                                        <button class="btn btn--primary btn--sm" type="submit"><?= $this->e($row['action']) ?></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <footer class="table-footer">
                <p>Sklep stacjonarny ALP: po wysłaniu SMS towar automatycznie przechodzi do statusu „Gotowy do wydania”.</p>
            </footer>
        </section>
