<?php
/** @var \App\Model\Complaint $complaint */
// Kolor tagu decyzji rzeczoznawcy (prezentacja, więc mapowanie zostaje w widoku)
$verdictTones = ['accepted' => 'success', 'rejected' => 'danger'];
$verdictTone = $verdictTones[$complaint->getVerdict() ?? ''] ?? null;

// Pierwsze wejście (GET): puste tablice → wartości domyślne
$errors ??= [];
$old ??= [];
$selectedSettlement = $old['settlement'] ?? 'exchange';
$selectedEmployee = $old['employee'] ?? '';
$otherEmployee = $selectedEmployee === 'other';

$errorAnchors = [
    'settlement' => 'settlement-' . array_key_first($settlementOptions),
    'employee' => 'employee-0',
    'employee_other' => 'employee-other',
    'settled_at' => 'settled-at',
];
$errorFallbackAnchor = 'finalize-heading';
?>
        <dialog class="modal" open aria-labelledby="finalize-heading">
            <header class="modal__header">
                <p class="modal__context">
                    <span class="label label--brand">Punkt: <?= $this->e($store['name']) ?> (<?= $this->e($store['code']) ?>)</span>
                    <?= $this->e($store['city'] . ' ' . $store['street']) ?>
                </p>
                <h1 class="modal__title" id="finalize-heading">Finalizacja reklamacji <span class="page-title__accent">Protokół: <?= $this->e($complaint->getNumber()) ?></span></h1>
                <a class="modal__close" href="/complaints" aria-label="Zamknij">×</a>
            </header>

            <form class="modal__form" action="/complaints/<?= (int) $complaint->getId() ?>/finalize" method="post"
                data-confirm="Zamknąć reklamację <?= $this->e($complaint->getNumber()) ?>? Tej operacji nie można cofnąć.">
                <div class="modal__body">
                    <?php require __DIR__ . '/partials/form-errors.html.php'; ?>

                    <article class="summary-card" aria-label="Podsumowanie reklamacji">
                        <h2 class="summary-card__title"><?= $this->e($complaint->getProductName() ?? 'Produkt bez nazwy') ?></h2>
                        <p class="summary-card__code">Kod Optima: <?= $this->e($complaint->getOptimaCode() ?? '—') ?> (rozmiar <?= $this->e($complaint->getSize() ?? '—') ?>)</p>
                        <dl class="summary-card__facts">
                            <div class="summary-card__fact summary-card__fact--price">
                                <dt>Cena zakupu (Optima)</dt>
                                <dd><data value="<?= $this->e($complaint->getPrice()) ?>"><?= number_format((float) $complaint->getPrice(), 2, ',', ' ') ?> PLN</data></dd>
                            </div>

                            <div class="summary-card__fact">
                                <dt>Klient</dt>
                                <dd><?= $this->e($complaint->getCustomerName()) ?> <small>tel. <?= $this->e($complaint->getCustomerPhone()) ?></small></dd>
                            </div>

                            <div class="summary-card__fact">
                                <dt>Decyzja rzeczoznawcy</dt>
                                <dd><span class="tag<?= $verdictTone !== null ? ' tag--' . $verdictTone : '' ?>"><?= $this->e($complaint->getVerdictLabel()) ?></span></dd>
                            </div>
                        </dl>
                    </article>

                    <fieldset class="option-group">
                        <legend class="field-label">Sposób rozliczenia <small class="option-group__hint">(wybierz jedną opcję)</small></legend>
                        <?= $this->errorMessage($errors, 'settlement', 'settlement') ?>
                        <?php foreach ($settlementOptions as $value => $option): ?>
                            <label class="option-card">
                                <input type="radio" id="settlement-<?= $this->e($value) ?>" name="settlement" value="<?= $this->e($value) ?>"
                                    <?= $value === $selectedSettlement ? 'checked' : '' ?> required<?= $this->errorAttributes($errors, 'settlement', 'settlement') ?>>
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
                            <?= $this->errorMessage($errors, 'employee', 'employee') ?>
                            <div class="chip-group">
                                <?php foreach ($employees as $index => $employee): ?>
                                    <label class="chip">
                                        <input type="radio" id="employee-<?= (int) $index ?>" name="employee" value="<?= $this->e($employee) ?>"
                                            <?= $selectedEmployee === $employee ? 'checked' : '' ?> required<?= $this->errorAttributes($errors, 'employee', 'employee') ?>>
                                        <?= $this->e($employee) ?>
                                    </label>
                                <?php endforeach; ?>
                                <label class="chip">
                                    <input type="radio" name="employee" value="other"
                                        <?= $otherEmployee ? 'checked' : '' ?> required<?= $this->errorAttributes($errors, 'employee', 'employee') ?>>
                                    Inna osoba…
                                </label>
                            </div>
                            <p class="field other-entry" data-other-entry<?= $otherEmployee ? '' : ' hidden' ?>>
                                <label for="employee-other">Imię i nazwisko pracownika *</label>
                                <input type="text" id="employee-other" name="employee_other" maxlength="100" autocomplete="off"
                                    value="<?= $this->e($old['employee_other'] ?? '') ?>"
                                    <?= $otherEmployee ? 'required' : 'disabled' ?><?= $this->errorAttributes($errors, 'employee_other', 'employee-other') ?>>
                                <?= $this->errorMessage($errors, 'employee_other', 'employee-other') ?>
                            </p>
                        </fieldset>

                        <p class="field">
                            <label for="settled-at">Data i czas rozliczenia</label>
                            <input type="datetime-local" id="settled-at" name="settled_at"
                                value="<?= $this->e($old['settled_at'] ?? $now->format('Y-m-d\TH:i')) ?>"
                                max="<?= $now->format('Y-m-d\TH:i') ?>" required<?= $this->errorAttributes($errors, 'settled_at', 'settled-at') ?>>
                            <?= $this->errorMessage($errors, 'settled_at', 'settled-at') ?>
                        </p>
                    </div>
                </div>

                <footer class="modal__footer">
                    <a class="btn btn--secondary" href="/complaints">Anuluj / zamknij</a>
                    <button class="btn btn--primary btn--lg" type="submit">Zatwierdź odbiór i zamknij reklamację</button>
                </footer>
            </form>
        </dialog>
