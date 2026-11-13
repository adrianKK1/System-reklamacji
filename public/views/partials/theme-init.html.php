<?php
/*
 * Anty-FOUC: ustawia data-theme na <html>, ZANIM przeglądarka zacznie rysować stronę.
 * Musi stać w <head> przed pierwszym <link rel="stylesheet"> i nie może mieć defer.
 * Pełna logika przełącznika jest w /js/theme.js (ładowanym z defer).
 */
?>
    <script>
        (function () {
            var storageKey = 'theme';
            var savedTheme = null;

            try {
                savedTheme = localStorage.getItem(storageKey);
            } catch (error) {
                savedTheme = null; // np. zablokowany storage w trybie prywatnym
            }

            var hasSavedTheme = savedTheme === 'light' || savedTheme === 'dark';
            /* Pytamy o "light", bo domyślnym motywem prototypu jest ciemny:
               gdy system nie zgłasza preferencji, zostajemy przy dark. */
            var systemPrefersLight = window.matchMedia('(prefers-color-scheme: light)').matches;

            document.documentElement.dataset.theme = hasSavedTheme
                ? savedTheme
                : (systemPrefersLight ? 'light' : 'dark');
        })();
    </script>
