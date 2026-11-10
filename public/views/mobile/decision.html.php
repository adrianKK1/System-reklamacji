<?php $phoneLink = 'tel:+48' . str_replace(' ', '', $store['phone']); ?>
    <header>
        <a href="/status/<?= (int) $complaint['id'] ?>" aria-label="Wróć do statusu">←</a>
        <p>Rozpatrzenie reklamacji</p>
        <h1>Szczegóły decyzji</h1>
    </header>

    <main>
        <nav aria-label="Ścieżka nawigacji">
            <a href="/status/<?= (int) $complaint['id'] ?>#timeline">Powrót do osi czasu</a>
            <span><?= $this->e($complaint['number']) ?></span>
        </nav>

        <article aria-labelledby="decision-result">
            <p>Decyzja pozytywna • gotowe do rozliczenia</p>
            <h2 id="decision-result"><small>Wynik ekspertyzy</small> Reklamacja: <?= $this->e(mb_strtolower($complaint['verdictLabel'])) ?></h2>
            <p>Data rozpatrzenia przez rzeczoznawcę: <time datetime="<?= $decidedAt->format('Y-m-d') ?>"><?= $decidedAt->format('d.m.Y') ?></time></p>
            <p>Reklamowany model: <strong><?= $this->e($complaint['product']['name']) ?></strong>, rozmiar katalogowy: <?= $this->e($complaint['product']['size']) ?></p>
        </article>

        <section aria-labelledby="todo-heading">
            <h2 id="todo-heading">Co musisz zrobić, aby odebrać zwrot lub wymienić produkt?</h2>
            <aside aria-label="Ważne wymaganie">
                <h3>Ważne wymaganie</h3>
                <p>Udając się do naszego sklepu stacjonarnego, koniecznie zabierz ze sobą papierowy <strong>formularz Zgłoszenia Reklamacyjnego</strong>, który otrzymałeś przy oddawaniu produktu!</p>
            </aside>

            <h3>Dostępne formy finalizacji</h3>
            <dl>
                <?php foreach ($finalizeOptions as $title => $description): ?>
                    <dt><?= $this->e($title) ?></dt>
                    <dd><?= $this->e($description) ?></dd>
                <?php endforeach; ?>
            </dl>
        </section>

        <section aria-labelledby="pickup-heading">
            <h2 id="pickup-heading"><small>Lokalizacja odbioru</small> Sklep R-GOL <?= $this->e($store['city']) ?></h2>
            <address><?= $this->e($store['address']) ?><br>Salon piłkarski R-GOL</address>

            <table>
                <caption>Godziny otwarcia</caption>
                <tbody>
                    <?php foreach ($store['openingHours'] as $days => $hours): ?>
                        <tr>
                            <th scope="row"><?= $this->e($days) ?></th>
                            <td><?= $hours === null ? 'Nieczynne' : $this->e($hours) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <p><small>Jeśli przy zgłoszeniu wybrałeś zwrot przelewem na konto bankowe, nie musisz przychodzić do sklepu – przelew został przekazany do realizacji.</small></p>
        </section>

        <section aria-labelledby="map-heading">
            <h2 id="map-heading">Mapa z lokalizacją salonu</h2>
            <!-- TODO: osadzona mapa -->
            <p>R-GOL Football Store Kraków • bezpłatny parking B</p>
            <a href="https://maps.google.com/?q=<?= rawurlencode($store['address']) ?>">Google Maps</a>
            <a href="<?= $this->e($phoneLink) ?>"><?= $this->e($store['phone']) ?></a>
        </section>

        <footer>
            <a href="/complaints/<?= (int) $complaint['id'] ?>/print">Pobierz PDF</a>
            <a href="<?= $this->e($phoneLink) ?>">Zadzwoń</a>
        </footer>
    </main>
