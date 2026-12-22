    <div class="login">
        <header class="login__hero">
            <p class="login__badges">
                <span class="live-badge"><span class="status-dot">Oficjalny portal serwisowy</span></span>
                <span class="live-badge">Hub Małopolska</span>
            </p>
            <h1 class="login__title">
                <span class="login__logo">R-GOL<span class="brand__accent">.COM</span></span>
                <span class="login__subtitle">System obsługi reklamacji stacjonarnych</span>
            </h1>
            <ul class="login__places">
                <li>Sklep Kraków (Aleja Pokoju)</li>
                <li>Magazyn Centralny Gromadzka</li>
            </ul>
            <figure class="login__photo">
                <!-- TODO: zdjęcie salonu (public/images) — na razie dekoracyjne "boisko" z gradientów CSS -->
                <figcaption class="login__caption">Salon flagowy R-GOL Kraków • Aleja Pokoju 44</figcaption>
            </figure>
        </header>

        <main class="login__panel">
            <p class="live-badge login__terminal">Terminal <?= $this->e($terminal) ?> • stanowisko obsługi</p>
            <h2 class="login__heading">Zaloguj się do stanowiska</h2>
            <p class="lead">Wybierz profil uprawnień i wprowadź kod autoryzacji personelu.</p>

            <form class="login-form" action="/login" method="post">
                <input type="hidden" name="csrfToken" value="<?= $this->e($this->csrfToken()) ?>">
                <?php if ($error !== null): ?>
                    <p class="alert alert--danger" role="alert"><?= $this->e($error) ?></p>
                <?php endif; ?>

                <fieldset class="option-group">
                    <legend class="field-label">Wybierz profil stanowiska</legend>
                    <?php foreach ($profiles as $value => $profile): ?>
                        <label class="option-card option-card--stacked">
                            <input type="radio" name="profile" value="<?= $this->e($value) ?>"
                                <?= $value === $selectedProfile ? 'checked' : '' ?> required>
                            <span class="option-card__label">
                                <strong class="option-card__title"><?= $this->e($profile['name']) ?></strong>
                                <span class="label"><?= $this->e($profile['badge']) ?></span>
                            </span>
                            <small class="option-card__note"><?= $this->e($profile['description']) ?></small>
                        </label>
                    <?php endforeach; ?>
                </fieldset>

                <p class="field">
                    <label for="password">Hasło dostępu stanowiska</label>
                    <input type="password" id="password" name="password" autocomplete="current-password" required>
                </p>

                <p>
                    <label class="checkbox">
                        <input type="checkbox" name="remember" value="1">
                        Zapamiętaj stanowisko na tym komputerze
                    </label>
                </p>

                <button class="btn btn--primary btn--lg" type="submit">Zaloguj do systemu</button>
            </form>
        </main>

        <footer class="login__footer">
            <p class="status-dot">Połączenie szyfrowane SSL</p>
            <p>
                <small>
                    Wersja <?= $this->e($appVersion) ?> MVC • Wszelkie próby nieautoryzowanego logowania
                    są rejestrowane przez dział IT.
                </small>
            </p>
        </footer>
    </div>
