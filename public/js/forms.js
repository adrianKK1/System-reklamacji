/*
 * Drobne zachowania formularzy panelu sklepu.
 * Plik ładowany z defer — DOM jest już gotowy, gdy skrypt się wykonuje.
 */
(function () {
    /*
     * Wybór pracownika z listy LUB ręczny wpis.
     * Kontener [data-other] zawiera radio/option o wartości "other"
     * oraz pole [data-other-entry] z inputem tekstowym.
     * Po wybraniu "other" pole się pokazuje i staje się wymagane;
     * w przeciwnym razie jest ukryte i wyłączone (nie trafia do POST).
     */
    document.querySelectorAll('[data-other]').forEach(function (group) {
        var entry = group.querySelector('[data-other-entry]');
        var input = entry ? entry.querySelector('input') : null;
        if (!input) {
            return;
        }

        function isOtherSelected() {
            return group.querySelector('input[value="other"]:checked, option[value="other"]:checked') !== null;
        }

        function update(moveFocus) {
            var active = isOtherSelected();
            entry.hidden = !active;
            input.disabled = !active;
            input.required = active;
            if (active && moveFocus) {
                input.focus();
            }
        }

        group.addEventListener('change', function (event) {
            if (event.target !== input) {
                update(true);
            }
        });

        update(false); // stan po odświeżeniu strony (przeglądarka pamięta wybór)
    });

    /*
     * Opis usterki: obowiązkowy tylko wtedy, gdy nie zaznaczono żadnej
     * usterki z szybkiego wyboru [data-quick-damages].
     * Bez JS zostaje atrybut required z HTML (bezpieczny domyślny stan).
     */
    var damages = document.querySelector('[data-quick-damages]');
    var description = document.querySelector('[data-damage-description]');

    if (damages && description) {
        var field = description.closest('.field');
        var requiredMark = field.querySelector('[data-required-mark]');
        var optionalHint = field.querySelector('[data-optional-hint]');

        var updateDescription = function () {
            var hasQuickChoice = damages.querySelector('input:checked') !== null;
            description.required = !hasQuickChoice;
            if (requiredMark) {
                requiredMark.hidden = hasQuickChoice;
            }
            if (optionalHint) {
                optionalHint.hidden = !hasQuickChoice;
            }
        };

        damages.addEventListener('change', updateDescription);
        updateDescription();
    }

    /*
     * [data-print] — drukuje bieżącą stronę (protokół A4).
     */
    document.querySelectorAll('[data-print]').forEach((button) => {
        button.addEventListener('click', () => window.print());
    });

    /*
     * form[data-confirm] — przed wysłaniem pyta o potwierdzenie (window.confirm).
     * „Anuluj” zatrzymuje wysyłkę. Bez JS formularz wysyła się od razu.
     * Musi stać przed [data-submit-once], żeby anulowanie nie blokowało przycisku.
     */
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
                event.stopImmediatePropagation();
            }
        });
    });

    /*
     * Formularz [data-submit-once] wysyłamy tylko raz: po pierwszym submit
     * przycisk zostaje zablokowany i pokazuje [data-busy-label], a kolejne
     * kliknięcia / Enter są ignorowane — podwójne kliknięcie nie utworzy
     * dwóch reklamacji. Zdarzenie submit przychodzi dopiero po udanej
     * walidacji HTML, więc formularz z błędami pozostaje aktywny.
     * Bez JS formularz działa jak zwykle (to tylko dodatkowa ochrona).
     */
    document.querySelectorAll('form[data-submit-once]').forEach(function (form) {
        var submitting = false;
        var buttons = form.querySelectorAll('button[type="submit"]');

        form.addEventListener('submit', function (event) {
            if (submitting) {
                event.preventDefault();
                return;
            }
            submitting = true;

            buttons.forEach(function (button) {
                button.dataset.idleLabel = button.textContent;
                if (button.dataset.busyLabel) {
                    button.textContent = button.dataset.busyLabel;
                }
                button.setAttribute('aria-busy', 'true');
                // Blokada w następnym takcie: przycisk zdąży jeszcze wziąć udział w wysyłce.
                setTimeout(function () {
                    button.disabled = true;
                }, 0);
            });
        });

        // Powrót przyciskiem „Wstecz” (strona z pamięci bfcache) — odblokuj formularz.
        window.addEventListener('pageshow', function (event) {
            if (!event.persisted) {
                return;
            }
            submitting = false;
            buttons.forEach(function (button) {
                button.disabled = false;
                button.removeAttribute('aria-busy');
                if (button.dataset.idleLabel) {
                    button.textContent = button.dataset.idleLabel;
                }
            });
        });
    });
})();
