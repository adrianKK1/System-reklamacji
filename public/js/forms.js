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
})();
