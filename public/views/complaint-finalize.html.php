<?php
$product = $complaint['product'];
// Kolor tagu decyzji rzeczoznawcy (prezentacja, więc mapowanie zostaje w widoku)
$verdictTones = ['accepted' => 'success', 'rejected' => 'danger'];
$verdictTone = $verdictTones[$complaint['verdict'] ?? ''] ?? null;
?>
        <dialog class="modal" open aria-labelledby="finalize-heading">
            <header class="modal__header">
                <p class="modal__context">
                    <span class="label label--brand">Punkt: <?= $this->e($store['name']) ?> (<?= $this->e($store['code']) ?>)</span>
                    <?= $this->e($store['city'] . ' ' . $store['street']) ?>
                </p>
                <h1 class="modal__title" id="finalize-heading">Finalizacja reklamacji <span class="page-title__accent">Protokół: <?= $this->e($complaint['number']) ?></span></h1>
                <a class="modal__close" href="/complaints" aria-label="Zamknij">×</a>
            </header>

            <form class="modal__form" action="/complaints/<?= (int) $complaint['id'] ?>/finalize" method="post">
                <div class="modal__body">
                    <article class="summary-card" aria-label="Podsumowanie reklamacji">
                        <h2 class="summary-card__title"><?= $this->e($product['name']) ?></h2>
                        <p class="summary-card__code">Kod Optima: <?= $this->e($product['optimaCode']) ?> (rozmiar <?= $this->e($product['size']) ?>)</p>
                        <dl class="summary-card__facts">
                            <div class="summary-card__fact summary-card__fact--price">
                                <dt>Cena zakupu (Optima)</dt>
                                <dd><data value="<?= $this->e($product['price']) ?>"><?= number_format($product['price'], 2, ',', ' ') ?> PLN</data></dd>
                            </div>

                            <div class="summary-card__fact">
                                <dt>Klient</dt>
                                <dd><?= $this->e($complaint['customer']['name']) ?> <small>tel. <?= $this->e($complaint['customer']['phone']) ?></small></dd>
                            </div>

                            <div class="summary-card__fact">
                                <dt>Decyzja rzeczoznawcy</dt>
                                <dd><span class="tag<?= $verdictTone !== null ? ' tag--' . $verdictTone : '' ?>"><?= $this->e($complaint['verdictLabel']) ?></span></dd>
                            </div>
                        </dl>
                    </article>

                    <fieldset class="option-group">
                        <legend class="field-label">Sposób rozliczenia <small class="option-group__hint">(wybierz jedną opcję)</small></legend>
                        <?php foreach ($settlementOptions as $value => $option): ?>
                            <label class="option-card">
                                <input type="radio" name="settlement" value="<?= $this->e($value) ?>"
                                    <?= $value === 'exchange' ? 'checked' : '' ?> required>
                                <span class="option-card__label"><?= $this->e($option['label']) ?></span>
                                <?php if ($value === 'cash'): ?>
                                    <small class="option-card__note"><?= number_format($product['price'], 2, ',', ' ') ?> PLN</small>
                                <?php elseif ($option['note'] !== null): ?>
                                    <small class="option-card__note"><?= $this->e($option['note']) ?></small>
                                <?php endif; ?>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>

                    <div class="modal__row">
                        <fieldset class="choice-group" data-other>
                            <legend class="field-label">Odebrał / rozliczył (pracownik ALP)</legend>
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

                        <p class="field">
                            <label for="settled-at">Data i czas rozliczenia</label>
                            <input type="datetime-local" id="settled-at" name="settled_at"
                                value="<?= $now->format('Y-m-d\TH:i') ?>" required>
                        </p>
                    </div>
                </div>

                <footer class="modal__footer">
                    <a class="btn btn--secondary" href="/complaints">Anuluj / zamknij</a>
                    <button class="btn btn--primary btn--lg" type="submit">Zatwierdź odbiór i zamknij reklamację</button>
                </footer>
            </form>
        </dialog>
