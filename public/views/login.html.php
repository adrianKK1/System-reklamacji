    <header>
        <p>
            <span>Oficjalny portal serwisowy</span>
            <span>Hub Małopolska</span>
        </p>
        <h1>
            <span>R-GOL.COM</span>
            <span>System obsługi reklamacji stacjonarnych</span>
        </h1>
        <ul>
            <li>Sklep Kraków (Aleja Pokoju)</li>
            <li>Magazyn Centralny Gromadzka</li>
        </ul>
        <figure>
            <!-- TODO: zdjęcie salonu (public/images) dodamy razem ze stylami CSS -->
            <figcaption>Salon flagowy R-GOL Kraków • Aleja Pokoju 44</figcaption>
        </figure>
    </header>

    <main>
        <p>Terminal <?= $this->e($terminal) ?> • stanowisko obsługi</p>
        <h2>Zaloguj się do stanowiska</h2>
        <p>Wybierz profil uprawnień i wprowadź kod autoryzacji personelu.</p>

        <form action="/login" method="post">
            <fieldset>
                <legend>Wybierz profil stanowiska</legend>
                <?php foreach ($profiles as $value => $profile): ?>
                    <label>
                        <input type="radio" name="profile" value="<?= $this->e($value) ?>"
                            <?= $value === 'store' ? 'checked' : '' ?> required>
                        <strong><?= $this->e($profile['name']) ?></strong>
                        <span><?= $this->e($profile['badge']) ?></span>
                        <small><?= $this->e($profile['description']) ?></small>
                    </label>
                <?php endforeach; ?>
            </fieldset>

            <p>
                <label for="password">Hasło dostępu stanowiska</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
            </p>

            <p>
                <label>
                    <input type="checkbox" name="remember" value="1">
                    Zapamiętaj stanowisko na tym komputerze
                </label>
            </p>

            <button type="submit">Zaloguj do systemu</button>
        </form>
    </main>

    <footer>
        <p>Połączenie szyfrowane SSL</p>
        <p>
            <small>
                Wersja <?= $this->e($appVersion) ?> MVC • Wszelkie próby nieautoryzowanego logowania
                są rejestrowane przez dział IT.
            </small>
        </p>
    </footer>
