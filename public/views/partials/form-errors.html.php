<?php
/*
 * Podsumowanie błędów walidacji na górze formularza (WCAG 3.3.1).
 * Wymaga zmiennych:
 *   $errors       — 'pole' => 'komunikat' (z walidatora)
 *   $errorAnchors — 'pole' => id elementu, do którego prowadzi link
 *   $errorFallbackAnchor — id elementu dla pól bez własnej kontrolki (np. pole ukryte)
 */
?>
<?php if ($errors !== []): ?>
    <div class="alert alert--danger error-summary" role="alert" aria-labelledby="error-summary-title">
        <h2 class="alert__title" id="error-summary-title">
            Formularz zawiera błędy (<?= count($errors) ?>) — popraw zaznaczone pola
        </h2>
        <ul class="error-summary__list">
            <?php foreach ($errors as $field => $message): ?>
                <li><a href="#<?= $this->e($errorAnchors[$field] ?? $errorFallbackAnchor) ?>"><?= $this->e($message) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
