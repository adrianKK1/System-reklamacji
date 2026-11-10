<?php
$product = $complaint['product'];
$urgent = $complaint['daysLeft'] <= 1;
// Dodatkowa klasa karty wyniku (prezentacja, więc mapowanie zostaje w widoku)
$verdictModifiers = ['rejected' => ' option-card--danger'];
?>
    <div class="m-app">
        <header class="m-header">
            <a class="m-header__back" href="/m/complaints" aria-label="Wróć">←</a>
            <div class="m-header__title">
                <p class="eyebrow"><span class="status-dot">Magazyn GROM • live</span></p>
                <h1>Decyzja rzeczoznawcy</h1>
            </div>
            <div class="m-header__actions">
                <a class="btn btn--ghost btn--sm" href="/m/expert/<?= (int) $complaint['id'] ?>?scan=1">Skanuj kod (Zebra)</a>
                <a class="topbar__link topbar__link--account" href="/login">Moje konto</a>
            </div>
        </header>

        <main class="m-main">
            <p class="m-sla" role="alert">
                SLA reklamacji:
                <span class="tag<?= $urgent ? ' tag--danger' : '' ?>"><?= $urgent ? 'Pilne: kończy się jutro!' : 'Pozostało ' . (int) $complaint['daysLeft'] . ' dni' ?></span>
            </p>

            <article class="m-card" aria-labelledby="verdict-claim">
                <header class="m-card__head">
                    <h2 class="m-card__title" id="verdict-claim"><?= $this->e($complaint['number']) ?> <small class="label label--brand">Kraków GROM</small></h2>
                    <p class="label">Termin: <time datetime="<?= $complaint['deadline']->format('Y-m-d') ?>"><?= $complaint['deadline']->format('d.m.Y') ?></time></p>
                </header>

                <div class="m-row m-row--block">
                    <h3 class="m-card__product"><?= $this->e($product['name']) ?></h3>
                    <p class="m-card__meta">Rozmiar <?= $this->e($product['size']) ?> | SKU: <?= $this->e($product['code']) ?></p>
                    <p class="m-card__meta">
                        <?= (new DateTimeImmutable($product['purchaseDate']))->format('d.m.Y') ?>
                        (<?= number_format($product['price'], 2, ',', ' ') ?> zł) • <strong><?= $this->e($complaint['claimType']) ?></strong>
                    </p>
                </div>

                <section class="m-row m-row--block" aria-labelledby="reported-damage">
                    <h3 class="subheading" id="reported-damage">⚠ Zgłoszona usterka</h3>
                    <p><?= $this->e($complaint['damage']) ?></p>
                    <p class="m-card__meta">Załączone zdjęcia: <a href="#photos">3 zdjęcia</a></p>
                    <!-- TODO: miniatury zdjęć -->
                </section>
            </article>

            <form class="m-card m-form" action="/m/expert/<?= (int) $complaint['id'] ?>" method="post">
                <fieldset class="option-group">
                    <legend class="m-card__title">Wybierz wynik oceny rzeczoznawcy <small class="label">(krok 1/2)</small></legend>
                    <?php foreach ($verdicts as $value => $verdict): ?>
                        <label class="option-card option-card--stacked<?= $verdictModifiers[$value] ?? '' ?>">
                            <input type="radio" name="verdict" value="<?= $this->e($value) ?>" required>
                            <span class="option-card__label"><strong class="option-card__title"><?= $this->e($verdict['label']) ?></strong></span>
                            <small class="option-card__note"><?= $this->e($verdict['hint']) ?></small>
                        </label>
                    <?php endforeach; ?>
                </fieldset>

                <details class="m-details">
                    <summary>+ Dodaj daty szewca (do szewca / od szewca)</summary>
                    <div class="field-row">
                        <p class="field">
                            <label for="m-repair-sent">Do szewca</label>
                            <input type="date" id="m-repair-sent" name="repair_sent_at">
                        </p>
                        <p class="field">
                            <label for="m-repair-returned">Od szewca</label>
                            <input type="date" id="m-repair-returned" name="repair_returned_at">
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
                    <label for="m-justification">Informacje dodatkowe / uzasadnienie (opcjonalnie)</label>
                    <textarea id="m-justification" name="justification" rows="3"
                        placeholder="Wpisz uzasadnienie decyzji rzeczoznawcy lub instrukcję dla salonu…"></textarea>
                </p>

                <footer class="m-submit">
                    <p class="m-submit__info">Kolejka rzeczoznawcy: <span class="label">pozostało <?= (int) $queueLeft ?></span></p>
                    <button class="btn btn--primary btn--lg" type="submit">Zatwierdź ocenę i przejdź do następnej</button>
                </footer>
            </form>
        </main>
    </div>
