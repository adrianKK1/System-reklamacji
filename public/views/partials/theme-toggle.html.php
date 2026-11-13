<?php
/*
 * Przełącznik motywu — wspólny dla wszystkich layoutów.
 * $themeToggleFloating = true → przycisk przyklejony do rogu ekranu (layout bez nawigacji).
 * Ukryty (hidden), dopóki theme.js go nie obsłuży; aria-label i aria-pressed ustawia JS.
 * Ikona pokazuje DZIAŁANIE: księżyc włącza ciemny, słońce włącza jasny (przełącza CSS).
 */
$themeToggleClass = 'theme-toggle' . (!empty($themeToggleFloating) ? ' theme-toggle--floating' : '');
?>
<button class="<?= $themeToggleClass ?>" type="button" data-theme-toggle
    aria-label="Włącz ciemny motyw" aria-pressed="false" title="Zmień motyw" hidden>
    <svg class="theme-toggle__icon theme-toggle__icon--moon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <svg class="theme-toggle__icon theme-toggle__icon--sun" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
        <g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <circle cx="12" cy="12" r="4"/>
            <path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>
        </g>
    </svg>
</button>
