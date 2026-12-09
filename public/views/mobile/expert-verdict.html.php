<?php
/** @var \App\Model\Complaint $complaint */
$daysLeft = $complaint->getDaysLeft($today);
$urgent = $daysLeft <= 1;
// Usterki z listy (klucze → etykiety) + opis własny klienta
$damageTexts = [];
if ($complaint !== null) {
    $damageTexts = array_map(static fn (string $key): string => $commonDamages[$key] ?? $key, $complaint->getDamages());
    if ($complaint->getDescription() !== null) {
        $damageTexts[] = $complaint->getDescription();
    }
}

// Dodatkowa klasa karty wyniku (prezentacja, więc mapowanie zostaje w widoku)
$verdictModifiers = ['rejected' => ' option-card--danger'];

// Pierwsze wejście (GET): puste tablice → wartości domyślne
$errors ??= [];
$old ??= [];
$saved ??= false;
// Sekcja z datami szewca jest rozwinięta, gdy ma wartości albo błędy (bez JS też je widać)
$repairOpen = ($old['repair_sent_at'] ?? '') !== '' || ($old['repair_returned_at'] ?? '') !== ''
    || isset($errors['repair_sent_at']) || isset($errors['repair_returned_at']);

$errorAnchors = [
    'verdict' => 'm-verdict-' . array_key_first($verdicts),
    'repair_sent_at' => 'm-repair-sent',
    'repair_returned_at' => 'm-repair-returned',
    'justification' => 'm-justification',
];
$errorFallbackAnchor = 'verdict-claim';
?>
    <div class="m-app">
        <header class="m-header">
            <a class="m-header__back" href="/m/complaints" aria-label="Wróć">←</a>
            <div class="m-header__title">
                <p class="eyebrow"><span class="status-dot">Magazyn GROM • live</span></p>
                <h1>Decyzja rzeczoznawcy</h1>
            </div>
            <div class="m-header__actions">
                <a class="btn btn--ghost btn--sm" href="/m/expert/<?= (int) $complaint->getId() ?>?scan=1">Skanuj kod (Zebra)</a>
                <a class="topbar__link topbar__link--account" href="/login">Moje konto</a>
            </div>
        </header>

        <main class="m-main">
            <?php if ($saved): ?>
                <p class="alert alert--success" role="status">Zapisano ocenę reklamacji <?= $this->e($complaint->getNumber()) ?>.</p>
            <?php elseif (!$complaint->canReceiveVerdict()): ?>
                <p class="notice" role="status">Ta reklamacja ma już werdykt: <?= $this->e($complaint->getVerdictLabel()) ?> (<?= $this->e($complaint->getStatusLabel()) ?>).</p>
            <?php endif; ?>

            <p class="m-sla" role="alert">
                SLA reklamacji:
                <span class="tag<?= $urgent ? ' tag--danger' : '' ?>"><?= $urgent ? 'Pilne: kończy się jutro!' : 'Pozostało ' . (int) $daysLeft . ' dni' ?></span>
            </p>

            <article class="m-card" aria-labelledby="verdict-claim">
                <header class="m-card__head">
                    <h2 class="m-card__title" id="verdict-claim"><?= $this->e($complaint->getNumber()) ?> <small class="label label--brand">Kraków GROM</small></h2>
                    <p class="label">Termin: <time datetime="<?= $complaint->getDeadline()->format('Y-m-d') ?>"><?= $complaint->getDeadline()->format('d.m.Y') ?></time></p>
                </header>

                <div class="m-row m-row--block">
                    <h3 class="m-card__product"><?= $this->e($complaint->getProductName() ?? 'Produkt bez nazwy') ?></h3>
                    <p class="m-card__meta">Rozmiar <?= $this->e($complaint->getSize() ?? '—') ?> | SKU: <?= $this->e($complaint->getManufacturerCode()) ?></p>
                    <p class="m-card__meta">
                        <?= $complaint->getPurchaseDate()->format('d.m.Y') ?>
                        (<?= number_format((float) $complaint->getPrice(), 2, ',', ' ') ?> zł) • <strong><?= $this->e($claimTypes[$complaint->getClaimType()] ?? $complaint->getClaimType()) ?></strong>
                    </p>
                </div>

                <section class="m-row m-row--block" aria-labelledby="reported-damage">
                    <h3 class="subheading" id="reported-damage">⚠ Zgłoszona usterka</h3>
                    <p><?= $this->e(implode('. ', $damageTexts)) ?></p>
                    <p class="m-card__meta">Załączone zdjęcia: <a href="#photos">3 zdjęcia</a></p>
                    <!-- TODO: miniatury zdjęć -->
                </section>
            </article>

            <form class="m-card m-form" action="/m/expert/<?= (int) $complaint->getId() ?>" method="post">
                <?php require __DIR__ . '/../partials/form-errors.html.php'; ?>

                <fieldset class="option-group">
                    <legend class="m-card__title">Wybierz wynik oceny rzeczoznawcy <small class="label">(krok 1/2)</small></legend>
                    <?= $this->errorMessage($errors, 'verdict', 'm-verdict') ?>
                    <?php foreach ($verdicts as $value => $verdict): ?>
                        <label class="option-card option-card--stacked<?= $verdictModifiers[$value] ?? '' ?>">
                            <input type="radio" id="m-verdict-<?= $this->e($value) ?>" name="verdict" value="<?= $this->e($value) ?>"
                                <?= ($old['verdict'] ?? '') === $value ? 'checked' : '' ?> required<?= $this->errorAttributes($errors, 'verdict', 'm-verdict') ?>>
                            <span class="option-card__label"><strong class="option-card__title"><?= $this->e($verdict['label']) ?></strong></span>
                            <small class="option-card__note"><?= $this->e($verdict['hint']) ?></small>
                        </label>
                    <?php endforeach; ?>
                </fieldset>

                <details class="m-details"<?= $repairOpen ? ' open' : '' ?>>
                    <summary>+ Dodaj daty szewca (do szewca / od szewca)</summary>
                    <div class="field-row">
                        <p class="field">
                            <label for="m-repair-sent">Do szewca</label>
                            <input type="date" id="m-repair-sent" name="repair_sent_at" max="<?= $today->format('Y-m-d') ?>"
                                value="<?= $this->e($old['repair_sent_at'] ?? '') ?>"<?= $this->errorAttributes($errors, 'repair_sent_at', 'm-repair-sent') ?>>
                            <?= $this->errorMessage($errors, 'repair_sent_at', 'm-repair-sent') ?>
                        </p>
                        <p class="field">
                            <label for="m-repair-returned">Od szewca</label>
                            <input type="date" id="m-repair-returned" name="repair_returned_at" max="<?= $today->format('Y-m-d') ?>"
                                value="<?= $this->e($old['repair_returned_at'] ?? '') ?>"<?= $this->errorAttributes($errors, 'repair_returned_at', 'm-repair-returned') ?>>
                            <?= $this->errorMessage($errors, 'repair_returned_at', 'm-repair-returned') ?>
                        </p>
                    </div>
                </details>

                <section class="m-row m-row--block" aria-labelledby="logistics-heading">
                    <h3 class="subheading" id="logistics-heading"><span class="status-dot">Logistyka magazynowa GROM</span></h3>
                    <p>
                        Rozpatrzono: <time datetime="<?= $today->format('Y-m-d') ?>"><?= $today->format('d.m.Y') ?></time> |
                        Zwrot do sklepu ALP: <time datetime="<?= $today->format('Y-m-d') ?>"><?= $today->format('d.m.Y') ?></time>
                    </p>
                    <p class="m-card__meta">Najbliższy transport kurierski: <time>14:00</time> (rampa B3)</p>
                </section>

                <p class="field">
                    <label for="m-justification">Informacje dodatkowe / uzasadnienie (wymagane przy odrzuceniu)</label>
                    <textarea id="m-justification" name="justification" rows="3" maxlength="1000"
                        placeholder="Wpisz uzasadnienie decyzji rzeczoznawcy lub instrukcję dla salonu…"<?= $this->errorAttributes($errors, 'justification', 'm-justification') ?>><?= $this->e($old['justification'] ?? '') ?></textarea>
                    <?= $this->errorMessage($errors, 'justification', 'm-justification') ?>
                </p>

                <footer class="m-submit">
                    <p class="m-submit__info">Kolejka rzeczoznawcy: <span class="label">pozostało <?= (int) $queueLeft ?></span></p>
                    <button class="btn btn--primary btn--lg" type="submit">Zatwierdź ocenę i przejdź do następnej</button>
                </footer>
            </form>
        </main>
    </div>
