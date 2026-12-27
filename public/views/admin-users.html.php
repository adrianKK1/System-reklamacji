        <header class="page-header page-header--dashboard">
            <div class="page-header__main">
                <p class="eyebrow">Administracja</p>
                <h1 class="page-title">Konta stanowisk</h1>
            </div>
        </header>

        <section class="card register" aria-label="Konta stanowisk" data-users-panel data-endpoint="/api/users"
            data-csrf-token="<?= $this->e($this->csrfToken()) ?>">
            <div class="section-header">
                <p class="hint" role="status" data-users-status>Pobieranie kont…</p>
                <button class="btn btn--ghost btn--sm" type="button" data-users-refresh>Odśwież</button>
            </div>
            <noscript><p class="alert alert--danger">Lista kont wymaga włączonego JavaScriptu.</p></noscript>

            <ul class="users-list" data-users-list aria-label="Lista kont"></ul>

            <!-- Wzór wiersza: users.js klonuje go i wypełnia przez textContent -->
            <template data-user-template>
                <li class="user-row">
                    <div class="user-row__identity">
                        <strong data-user-name></strong>
                        <span class="hint" data-user-status></span>
                    </div>
                    <button class="btn btn--ghost user-row__action" type="button" data-user-block>
                        <svg class="user-row__lock" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                            <path d="M5 11h14v10H5zM8 11V7a4 4 0 0 1 8 0v4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <svg class="user-row__unlock" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                            <path d="M5 11h14v10H5zM8 11V7a4 4 0 0 1 7.7-1.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <button class="btn btn--ghost user-row__action user-row__action--delete" type="button" data-user-delete>
                        <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                            <path d="M4 7h16M9 7V4h6v3M6 7l1 14h10l1-14M10 11v6M14 11v6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </li>
            </template>
        </section>
