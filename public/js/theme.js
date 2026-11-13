/*
 * Przełącznik motywu jasny / ciemny.
 * Ładowany z defer — DOM jest gotowy. Początkowe data-theme ustawił już
 * skrypt anty-FOUC w <head> (views/partials/theme-init.html.php).
 *
 * Priorytet: zapisany wybór użytkownika → ustawienie systemu.
 */
(function () {
    var storageKey = 'theme'; // ten sam klucz co w theme-init.html.php
    var root = document.documentElement;
    var themeToggle = document.querySelector('[data-theme-toggle]');
    var colorSchemeQuery = window.matchMedia('(prefers-color-scheme: light)');

    function getCurrentTheme() {
        return root.dataset.theme === 'light' ? 'light' : 'dark';
    }

    function getSavedTheme() {
        try {
            var theme = localStorage.getItem(storageKey);
            return theme === 'light' || theme === 'dark' ? theme : null;
        } catch (error) {
            return null;
        }
    }

    function saveTheme(theme) {
        try {
            localStorage.setItem(storageKey, theme);
        } catch (error) {
            // Motyw nadal działa w bieżącym dokumencie, tylko nie zostanie zapamiętany.
        }
    }

    function syncThemeToggle() {
        if (!themeToggle) {
            return;
        }

        // Ikonę przełącza CSS (html[data-theme]); tu tylko opis dla czytnika ekranu.
        var isDark = getCurrentTheme() === 'dark';
        themeToggle.setAttribute('aria-pressed', String(isDark));
        themeToggle.setAttribute(
            'aria-label',
            isDark ? 'Włącz jasny motyw' : 'Włącz ciemny motyw'
        );
    }

    function setTheme(theme, remember) {
        root.dataset.theme = theme;

        if (remember) {
            saveTheme(theme);
        }

        syncThemeToggle();
    }

    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            setTheme(getCurrentTheme() === 'dark' ? 'light' : 'dark', true);
        });
        themeToggle.hidden = false; // przycisk pokazujemy dopiero, gdy JS działa
    }

    // Zmiana motywu w systemie — tylko gdy użytkownik nie zapisał własnego wyboru.
    colorSchemeQuery.addEventListener('change', function (event) {
        if (getSavedTheme() !== null) {
            return;
        }

        setTheme(event.matches ? 'light' : 'dark', false);
    });

    syncThemeToggle();
})();
