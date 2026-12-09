<?php
/** @var ?\App\Model\Complaint $current najstarsza reklamacja ze statusem "expert" (null = pusta kolejka) */
// Usterki z listy (klucze → etykiety) + opis własny klienta
$damageTexts = [];
if ($current !== null) {
    $damageTexts = array_map(static fn (string $key): string => $commonDamages[$key] ?? $key, $current->getDamages());
    if ($current->getDescription() !== null) {
        $damageTexts[] = $current->getDescription();
    }
}
// Dodatkowa klasa karty wyniku (prezentacja, więc mapowanie zostaje w widoku)
$verdictModifiers = ['rejected' => ' choice-card--danger'];

// Pierwsze wejście (GET): puste tablice → wartości domyślne
$errors ??= [];
$old ??= [];
$savedNumber ??= null;

$errorAnchors = [
    'verdict' => 'verdict-' . array_key_first($verdicts),
    'decided_at' => 'decided-at',
    'returned_at' => 'returned-at',
    'repair_sent_at' => 'repair-sent',
    'repair_returned_at' => 'repair-returned',
    'justification' => 'justification',
];
$errorFallbackAnchor = 'decision-heading';
?>
        <header class="page-header">
            <h1 class="page-title">Panel rzeczoznawcy <span class="page-title__accent">— <?= $this->e($warehouse['name']) ?></span></h1>
        </header>

        <?php if ($savedNumber !== null): ?>
            <p class="alert alert--success" role="status">Zapisano ocenę reklamacji <?= $this->e($savedNumber) ?> i przekazano ją na listę powiadomień sklepu ALP.</p>
        <?php endif; ?>

        <section aria-labelledby="expert-kpi">
            <h2 class="visually-hidden" id="expert-kpi">Stan kolejki</h2>
            <ul class="stats stats--accent">
                <?php foreach ($kpis as $kpi): ?>
                    <li>
                        <article class="stat<?= $kpi['tone'] !== null ? ' stat--' . $this->e($kpi['tone']) : '' ?>">
                            <h3 class="stat__label"><?= $this->e($kpi['label']) ?></h3>
                            <p class="stat__value"><strong><?= (int) $kpi['value'] ?></strong></p>
                            <p class="stat__hint"><?= $this->e($kpi['note']) ?></p>
                        </article>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="card priority" aria-labelledby="priority-heading">
            <header class="section-header">
                <div>
                    <h2 class="priority__title" id="priority-heading">Priorytet na dziś: jutro lub dziś mija 14 dni!</h2>
                    <p class="hint">
                        Rzeczoznawca ocenia rano – wewnętrzny transport kurierski do salonu R-GOL Kraków ALP
                        (Aleja Pokoju) wyjeżdża o godz. <time>13:00</time>.
                    </p>
                </div>
                <p class="tag tag--danger tag--multiline" role="alert">2 zgłoszenia wymagają decyzji przed godz. 12:00</p>
            </header>

            <?php if ($current === null): ?>
                <p class="notice" role="status">Brak reklamacji oczekujących na ocenę — kolejka jest pusta.</p>
            <?php else: ?>
            <article class="case" aria-labelledby="current-complaint">
                <header class="case__header">
                    <h3 class="case__number" id="current-complaint">Protokół: <?= $this->e($current->getNumber()) ?></h3>
                    <p class="label">Salon R-GOL Kraków (Aleja Pokoju 44)</p>
                    <p class="case__deadline">
                        <span class="tag tag--danger">
                            Termin UOKiK:
                            <time datetime="<?= $current->getDeadline()->format('Y-m-d') ?>"><?= $current->getDeadline()->format('d.m.Y') ?></time>
                        </span>
                        <span class="label">Kolejka: pilna #1</span>
                    </p>
                </header>

                <div class="case__body">
                    <section class="case__metrics" aria-labelledby="metrics-heading">
                        <h4 class="subheading" id="metrics-heading">Metryka zgłoszenia reklamacyjnego</h4>
                        <dl class="summary-card__facts">
                            <div class="summary-card__fact summary-card__fact--wide">
                                <dt>Model obuwia</dt>
                                <dd class="case__model"><?= $this->e($current->getProductName() ?? 'Produkt bez nazwy') ?></dd>
                            </div>
                            <div class="summary-card__fact">
                                <dt>Rozmiar</dt>
                                <dd><?= $this->e($current->getSize() ?? '—') ?></dd>
                            </div>
                            <div class="summary-card__fact">
                                <dt>SKU</dt>
                                <dd><?= $this->e($current->getManufacturerCode()) ?></dd>
                            </div>
                            <div class="summary-card__fact">
                                <dt>Cena</dt>
                                <dd><?= number_format((float) $current->getPrice(), 2, ',', ' ') ?> PLN</dd>
                            </div>
                            <div class="summary-card__fact">
                                <dt>Zgłaszający</dt>
                                <dd><?= $this->e($current->getCustomerName()) ?> <small><?= $this->e($current->getCustomerPhone()) ?></small></dd>
                            </div>
                            <div class="summary-card__fact">
                                <dt>Przyjęto w salonie ALP</dt>
                                <dd><time datetime="<?= $current->getCreatedAt()->format('Y-m-d\TH:i') ?>"><?= $current->getCreatedAt()->format('d.m.Y, H:i') ?></time></dd>
                            </div>
                            <div class="summary-card__fact">
                                <dt>Data i dowód zakupu</dt>
                                <dd><?= $current->getPurchaseDate()->format('d.m.Y') ?> <small><?= $this->e($current->getReceiptNumber()) ?></small></dd>
                            </div>
                            <div class="summary-card__fact summary-card__fact--wide">
                                <dt>Żądanie klienta</dt>
                                <dd><?= $this->e($claimTypes[$current->getClaimType()] ?? $current->getClaimType()) ?></dd>
                            </div>
                        </dl>

                        <h5 class="subheading">Opis uszkodzenia zgłoszony przez klienta w sklepie</h5>
                        <blockquote class="quote"><p><?= $this->e(implode('. ', $damageTexts)) ?></p></blockquote>

                        <h5 class="subheading">Zdjęcia wady z salonu (3 załączniki)</h5>
                        <!-- TODO: miniatury zdjęć wczytywane z bazy (public/uploads) -->
                        <ul class="chip-group photo-list">
                            <li><a class="chip" href="#photo-1">#1 Czub</a></li>
                            <li><a class="chip" href="#photo-2">#2 Kołek</a></li>
                            <li><a class="chip" href="#photo-3">#3 Profil</a></li>
                        </ul>
                    </section>

                    <section class="panel case__decision" aria-labelledby="decision-heading">
                        <h4 class="section-title" id="decision-heading">Decyzja i protokół rzeczoznawcy (GROM) <small class="label">Wymóg formalny art. 7a</small></h4>

                        <form class="decision-form" action="/expert/<?= (int) $current->getId() ?>/verdict" method="post">
                            <?php require __DIR__ . '/partials/form-errors.html.php'; ?>

                            <fieldset>
                                <legend class="field-label">Wynik orzeczenia merytorycznego</legend>
                                <?= $this->errorMessage($errors, 'verdict', 'verdict') ?>
                                <div class="choice-grid">
                                    <?php foreach ($verdicts as $value => $verdict): ?>
                                        <label class="choice-card<?= $verdictModifiers[$value] ?? '' ?>">
                                            <input type="radio" id="verdict-<?= $this->e($value) ?>" name="verdict" value="<?= $this->e($value) ?>"
                                                <?= ($old['verdict'] ?? '') === $value ? 'checked' : '' ?> required<?= $this->errorAttributes($errors, 'verdict', 'verdict') ?>>
                                            <?= $this->e($verdict['label']) ?>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </fieldset>

                            <div class="field-row">
                                <p class="field">
                                    <label for="decided-at">Rozpatrzono dnia</label>
                                    <input type="date" id="decided-at" name="decided_at" max="<?= $today->format('Y-m-d') ?>"
                                        value="<?= $this->e($old['decided_at'] ?? $today->format('Y-m-d')) ?>" required<?= $this->errorAttributes($errors, 'decided_at', 'decided-at') ?>>
                                    <?= $this->errorMessage($errors, 'decided_at', 'decided-at') ?>
                                </p>
                                <p class="field">
                                    <label for="returned-at">Zwrócono dnia (transport do salonu ALP)</label>
                                    <input type="date" id="returned-at" name="returned_at" max="<?= $today->format('Y-m-d') ?>"
                                        value="<?= $this->e($old['returned_at'] ?? $today->format('Y-m-d')) ?>"<?= $this->errorAttributes($errors, 'returned_at', 'returned-at') ?>>
                                    <?= $this->errorMessage($errors, 'returned_at', 'returned-at') ?>
                                </p>
                            </div>

                            <fieldset class="panel panel--inset">
                                <legend class="field-label">Procedura serwisowa: szewc Grzegórzki (KRK-REP) <small class="label">opcjonalne</small></legend>
                                <div class="field-row">
                                    <p class="field">
                                        <label for="repair-sent">Data przekazania do szewca</label>
                                        <input type="date" id="repair-sent" name="repair_sent_at" max="<?= $today->format('Y-m-d') ?>"
                                            value="<?= $this->e($old['repair_sent_at'] ?? '') ?>"<?= $this->errorAttributes($errors, 'repair_sent_at', 'repair-sent') ?>>
                                        <?= $this->errorMessage($errors, 'repair_sent_at', 'repair-sent') ?>
                                    </p>
                                    <p class="field">
                                        <label for="repair-returned">Data odbioru od szewca</label>
                                        <input type="date" id="repair-returned" name="repair_returned_at" max="<?= $today->format('Y-m-d') ?>"
                                            value="<?= $this->e($old['repair_returned_at'] ?? '') ?>"<?= $this->errorAttributes($errors, 'repair_returned_at', 'repair-returned') ?>>
                                        <?= $this->errorMessage($errors, 'repair_returned_at', 'repair-returned') ?>
                                    </p>
                                </div>
                                <p class="hint"><small>Wypełnij wyłącznie w przypadku wyboru statusu „Naprawa u szewca”. Czas standardowej naprawy w punkcie partnerskim wynosi do 48h roboczych.</small></p>
                            </fieldset>

                            <p class="field">
                                <label for="justification">Informacje dodatkowe / uzasadnienie decyzji dla klienta i salonu <small class="hint">(wymagane przy odrzuceniu, min. 10 znaków)</small></label>
                                <textarea id="justification" name="justification" rows="4" maxlength="1000"<?= $this->errorAttributes($errors, 'justification', 'justification') ?>><?= $this->e($old['justification'] ?? '') ?></textarea>
                                <?= $this->errorMessage($errors, 'justification', 'justification') ?>
                            </p>

                            <p class="signature">Podpis rzeczoznawcy: <strong><?= $this->e($warehouse['expert']) ?></strong></p>

                            <div class="decision-form__actions">
                                <button class="btn btn--primary btn--lg" type="submit">Zapisz ocenę i przekaż na listę powiadomień sklepu ALP</button>
                                <a class="btn btn--secondary" href="/complaints/<?= (int) $current->getId() ?>/print">Wydrukuj orzeczenie rzeczoznawcy (PDF/A4)</a>
                                <a class="btn btn--ghost" href="/expert?next=1">Następne z kolejki pilnej (1/2)</a>
                            </div>
                        </form>
                    </section>
                </div>
            </article>
            <?php endif; ?>
        </section>

        <section class="card register" aria-labelledby="queue-heading">
            <header class="section-header">
                <div>
                    <h2 class="section-title" id="queue-heading">Pozostała kolejka zgłoszeń do oceny</h2>
                    <p class="hint">Zgłoszenia w standardowym toku 14-dniowym (termin UOKiK: od 2 do 13 dni roboczych). <?= $this->e($warehouse['name']) ?> <?= $this->e($warehouse['code']) ?>.</p>
                </div>
                <nav class="pills" aria-label="Filtr kategorii">
                    <ul class="pills__list">
                        <li><a class="pill" href="/expert" aria-current="true">Wszystkie oczekujące <span class="pill__count"><?= (int) $queueTotal ?></span></a></li>
                        <li><a class="pill" href="/expert?category=boots">Buty piłkarskie <span class="pill__count">7</span></a></li>
                        <li><a class="pill" href="/expert?category=gloves">Rękawice <span class="pill__count">1</span></a></li>
                        <li><a class="pill" href="/expert?category=clothing">Odzież <span class="pill__count">1</span></a></li>
                    </ul>
                </nav>
            </header>

            <div class="table-wrap" role="region" aria-labelledby="queue-heading" tabindex="0">
                <table class="data-table">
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
                                <th scope="row"><span class="data-table__id"><?= $this->e($row['number']) ?></span> <span class="label"><?= $this->e($row['source']) ?></span></th>
                                <td>
                                    <time class="data-table__primary" datetime="<?= $receivedAt->format('Y-m-d\TH:i') ?>"><?= $receivedAt->format('d.m.Y') ?></time>
                                    <small><?= $receivedAt->format('H:i') ?></small>
                                </td>
                                <td><span class="tag<?= $row['daysLeft'] <= 2 ? ' tag--warning' : '' ?>">Pozostało: <?= (int) $row['daysLeft'] ?> dni</span></td>
                                <td><span class="data-table__primary"><?= $this->e($row['customer']) ?></span> <small><?= $this->e($row['phone']) ?></small></td>
                                <td><span class="data-table__primary"><?= $this->e($row['product']) ?></span> <small><?= $this->e($row['sku']) ?></small></td>
                                <td><?= $this->e($row['damage']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <footer class="table-footer">
                <p>Pokazano <?= count($queue) ?> z <?= (int) $queueTotal ?> oczekujących zgłoszeń • <?= $this->e($warehouse['name']) ?> <?= $this->e($warehouse['code']) ?></p>
                <nav class="pagination" aria-label="Stronicowanie">
                    <ul class="pagination__list">
                        <li><span class="pagination__link" aria-disabled="true">Poprzednia</span></li>
                        <li><a class="pagination__link" href="/expert?page=1" aria-current="page">1</a></li>
                        <li><a class="pagination__link" href="/expert?page=2">2</a></li>
                        <li><a class="pagination__link" href="/expert?page=2">Następna</a></li>
                    </ul>
                </nav>
            </footer>
        </section>
