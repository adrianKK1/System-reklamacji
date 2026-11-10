/*
 * Przełącznik motywu jasny / ciemny.
 * Plik ładowany w <head> BEZ defer — dzięki temu data-theme jest ustawione,
 * zanim przeglądarka narysuje stronę (brak mignięcia złego motywu).
 *
 * Kolejność wyboru: zapisany wybór → ustawienie systemu → ciemny (prototyp).
 */
(function () {
    var STORAGE_KEY = 'rgol-theme';
    var root = document.documentElement;

    function readSaved() {
        try {
            return localStorage.getItem(STORAGE_KEY);
        } catch (e) {
            return null; // np. tryb prywatny z zablokowanym storage
        }
    }

    function save(theme) {
        try {
            localStorage.setItem(STORAGE_KEY, theme);
        } catch (e) {
            /* wybór po prostu nie zostanie zapamiętany */
        }
    }

    function systemTheme() {
        return window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
    }

    var saved = readSaved();
    root.dataset.theme = saved === 'light' || saved === 'dark' ? saved : systemTheme();

    document.addEventListener('DOMContentLoaded', function () {
        var button = document.querySelector('[data-theme-toggle]');
        if (!button) {
            return;
        }

        function updateLabel() {
            var isDark = root.dataset.theme === 'dark';
            button.textContent = isDark ? 'Motyw jasny' : 'Motyw ciemny';
            button.setAttribute('aria-pressed', String(!isDark));
        }

        button.addEventListener('click', function () {
            var next = root.dataset.theme === 'dark' ? 'light' : 'dark';
            root.dataset.theme = next;
            save(next);
            updateLabel();
        });

        updateLabel();
        button.hidden = false; // przycisk pokazujemy dopiero, gdy JS działa
    });
})();
