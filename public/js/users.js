/*
 * Panel kont stanowisk (/admin/users): lista, blokada i usuwanie przez /api/users.
 * DOM zmieniamy dopiero po poprawnej odpowiedzi serwera.
 */
(() => {
    const panel = document.querySelector('[data-users-panel]');
    if (!panel) {
        return;
    }

    const { endpoint, csrfToken } = panel.dataset;
    const list = panel.querySelector('[data-users-list]');
    const status = panel.querySelector('[data-users-status]');
    const refreshButton = panel.querySelector('[data-users-refresh]');
    const template = panel.querySelector('[data-user-template]');

    const setStatus = (message, isError = false) => {
        status.textContent = message;
        status.className = isError ? 'alert alert--danger' : 'hint';
    };

    /* fetch() odrzuca obietnicę tylko przy błędzie sieci — kody 4xx/5xx sprawdzamy sami. */
    const request = async (url, options = {}) => {
        let response;
        try {
            response = await fetch(url, options);
        } catch {
            throw new Error('Brak połączenia z serwerem. Spróbuj ponownie.');
        }
        if (!response.ok) {
            const payload = await response.json().catch(() => ({})); // strona 500 to HTML
            throw new Error(payload.error ?? `Błąd serwera (HTTP ${response.status}).`);
        }
        return response;
    };

    /* Blokuje przycisk na czas żądania i pokazuje błąd w regionie statusu. */
    const run = async (button, message, action) => {
        button.disabled = true;
        setStatus(message);
        try {
            await action();
        } catch (error) {
            setStatus(error.message, true);
        } finally {
            button.disabled = false;
        }
    };

    const createRow = (user) => {
        const row = template.content.firstElementChild.cloneNode(true);
        const blockButton = row.querySelector('[data-user-block]');
        const deleteButton = row.querySelector('[data-user-delete]');

        const setLabel = (button, label) => {
            button.setAttribute('aria-label', label);
            button.title = label;
        };
        const showBlocked = () => {
            row.dataset.blocked = String(user.isBlocked);
            row.querySelector('[data-user-status]').textContent = user.role + (user.isBlocked ? ' • zablokowane' : '');
            setLabel(blockButton, `${user.isBlocked ? 'Odblokuj' : 'Zablokuj'} konto: ${user.name}`);
        };

        row.querySelector('[data-user-name]').textContent = user.name;
        setLabel(deleteButton, `Usuń konto: ${user.name}`);
        showBlocked();

        blockButton.addEventListener('click', () => run(blockButton, 'Zapisywanie blokady…', async () => {
            const response = await request(`${endpoint}/${user.id}/block`, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
                body: JSON.stringify({ isBlocked: !user.isBlocked }),
            });
            user.isBlocked = (await response.json()).data.isBlocked;
            showBlocked();
            setStatus(`Konto ${user.name} ${user.isBlocked ? 'zablokowane' : 'odblokowane'}.`);
        }));

        deleteButton.addEventListener('click', () => {
            if (!window.confirm(`Usunąć konto „${user.name}”? To stanowisko nie będzie mogło się zalogować.`)) {
                return;
            }
            run(deleteButton, 'Usuwanie konta…', async () => {
                await request(`${endpoint}/${user.id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-Token': csrfToken },
                });
                row.remove();
                refreshButton.focus(); // przycisk z fokusem właśnie zniknął
                setStatus(`Konto ${user.name} usunięte. Pozostało: ${list.children.length}.`);
            });
        });

        return row;
    };

    const loadUsers = () => run(refreshButton, 'Pobieranie kont…', async () => {
        const { data } = await (await request(endpoint)).json();
        list.replaceChildren(...data.map(createRow));
        setStatus(data.length === 0 ? 'Brak kont.' : `Liczba kont: ${data.length}.`);
    });

    refreshButton.addEventListener('click', loadUsers);
    loadUsers();
})();
