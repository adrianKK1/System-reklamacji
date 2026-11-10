<?php $product = $complaint['product']; ?>
    <header>
        <a href="/m/complaints" aria-label="Wróć">←</a>
        <p>Magazyn GROM • live</p>
        <h1>Decyzja rzeczoznawcy</h1>
        <a href="/m/expert/<?= (int) $complaint['id'] ?>?scan=1">Skanuj kod (Zebra)</a>
        <a href="/login">Moje konto</a>
    </header>

    <main>
        <p role="alert">
            SLA reklamacji:
            <?= $complaint['daysLeft'] <= 1 ? '<strong>Pilne: kończy się jutro!</strong>' : 'Pozostało ' . (int) $complaint['daysLeft'] . ' dni' ?>
        </p>

        <article aria-labelledby="verdict-claim">
            <header>
                <h2 id="verdict-claim"><?= $this->e($complaint['number']) ?> <small>Kraków GROM</small></h2>
                <p>Termin: <time datetime="<?= $complaint['deadline']->format('Y-m-d') ?>"><?= $complaint['deadline']->format('d.m.Y') ?></time></p>
            </header>

            <h3><?= $this->e($product['name']) ?></h3>
            <p>Rozmiar <?= $this->e($product['size']) ?> | SKU: <?= $this->e($product['code']) ?></p>
            <p>
                <?= (new DateTimeImmutable($product['purchaseDate']))->format('d.m.Y') ?>
                (<?= number_format($product['price'], 2, ',', ' ') ?> zł) • <?= $this->e($complaint['claimType']) ?>
            </p>

            <section aria-labelledby="reported-damage">
                <h3 id="reported-damage">Zgłoszona usterka</h3>
                <p><?= $this->e($complaint['damage']) ?></p>
                <p>Załączone zdjęcia: <a href="#photos">3 zdjęcia</a></p>
                <!-- TODO: miniatury zdjęć -->
            </section>
        </article>

        <form action="/m/expert/<?= (int) $complaint['id'] ?>" method="post">
            <fieldset>
                <legend>Wybierz wynik oceny rzeczoznawcy <small>(krok 1/2)</small></legend>
                <?php foreach ($verdicts as $value => $verdict): ?>
                    <label>
                        <input type="radio" name="verdict" value="<?= $this->e($value) ?>" required>
                        <strong><?= $this->e($verdict['label']) ?></strong>
                        <small><?= $this->e($verdict['hint']) ?></small>
                    </label>
                <?php endforeach; ?>
            </fieldset>

            <details>
                <summary>Dodaj daty szewca (do szewca / od szewca)</summary>
                <p>
                    <label for="m-repair-sent">Do szewca</label>
                    <input type="date" id="m-repair-sent" name="repair_sent_at">
                </p>
                <p>
                    <label for="m-repair-returned">Od szewca</label>
                    <input type="date" id="m-repair-returned" name="repair_returned_at">
                </p>
            </details>

            <section aria-labelledby="logistics-heading">
                <h3 id="logistics-heading">Logistyka magazynowa GROM</h3>
                <p>
                    Rozpatrzono: <time datetime="<?= $today->format('Y-m-d') ?>"><?= $today->format('d.m.Y') ?></time> |
                    Zwrot do sklepu ALP: <time datetime="<?= $today->format('Y-m-d') ?>"><?= $today->format('d.m.Y') ?></time>
                </p>
                <p>Najbliższy transport kurierski: <time>14:00</time> (rampa B3)</p>
            </section>

            <p>
                <label for="m-justification">Informacje dodatkowe / uzasadnienie (opcjonalnie)</label>
                <textarea id="m-justification" name="justification" rows="3"
                    placeholder="Wpisz uzasadnienie decyzji rzeczoznawcy lub instrukcję dla salonu…"></textarea>
            </p>

            <footer>
                <p>Kolejka rzeczoznawcy: pozostało <?= (int) $queueLeft ?></p>
                <button type="submit">Zatwierdź ocenę i przejdź do następnej</button>
            </footer>
        </form>
    </main>
