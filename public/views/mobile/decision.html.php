<?php $phoneLink = 'tel:+48' . str_replace(' ', '', $store['phone']); ?>
    <div class="m-app">
        <header class="m-header">
            <a class="m-header__back" href="/status/<?= (int) $complaint['id'] ?>" aria-label="Wróć do statusu">←</a>
            <div class="m-header__title">
                <p class="eyebrow">Rozpatrzenie reklamacji</p>
                <h1>Szczegóły decyzji</h1>
            </div>
        </header>

        <main class="m-main">
            <nav class="m-crumbs" aria-label="Ścieżka nawigacji">
                <a href="/status/<?= (int) $complaint['id'] ?>#timeline">← Powrót do osi czasu</a>
                <span class="live-badge"><span class="status-dot"><?= $this->e($complaint['number']) ?></span></span>
            </nav>

            <article class="m-hero" aria-labelledby="decision-result">
                <p class="m-hero__badge">Decyzja pozytywna • gotowe do rozliczenia</p>
                <h2 class="m-heading" id="decision-result"><small>Wynik ekspertyzy</small> Reklamacja: <?= $this->e(mb_strtolower($complaint['verdictLabel'])) ?></h2>
                <p>Data rozpatrzenia przez rzeczoznawcę: <strong><time datetime="<?= $decidedAt->format('Y-m-d') ?>"><?= $decidedAt->format('d.m.Y') ?></time></strong></p>
                <p class="m-hero__product">Reklamowany model: <strong><?= $this->e($complaint['product']['name']) ?></strong>, rozmiar katalogowy: <?= $this->e($complaint['product']['size']) ?></p>
            </article>

            <section class="m-card" aria-labelledby="todo-heading">
                <h2 class="m-card__title" id="todo-heading">Co musisz zrobić, aby odebrać zwrot lub wymienić produkt?</h2>
                <aside class="callout" aria-label="Ważne wymaganie">
                    <h3 class="subheading">Ważne wymaganie</h3>
                    <p>Udając się do naszego sklepu stacjonarnego, koniecznie zabierz ze sobą papierowy <strong>formularz Zgłoszenia Reklamacyjnego</strong>, który otrzymałeś przy oddawaniu produktu!</p>
                </aside>

                <h3 class="subheading">Dostępne formy finalizacji</h3>
                <dl class="m-options">
                    <?php foreach ($finalizeOptions as $title => $description): ?>
                        <div class="m-row m-row--block">
                            <dt class="m-card__product"><?= $this->e($title) ?> ✓</dt>
                            <dd class="m-card__meta"><?= $this->e($description) ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </section>

            <section class="m-card" aria-labelledby="pickup-heading">
                <h2 class="m-heading" id="pickup-heading"><small>Lokalizacja odbioru</small> Sklep R-GOL <?= $this->e($store['city']) ?></h2>
                <address class="m-row m-row--block"><strong><?= $this->e($store['address']) ?></strong><span class="m-card__meta">Salon piłkarski R-GOL</span></address>

                <table class="m-hours">
                    <caption class="subheading">Godziny otwarcia</caption>
                    <tbody>
                        <?php foreach ($store['openingHours'] as $days => $hours): ?>
                            <tr>
                                <th scope="row"><?= $this->e($days) ?></th>
                                <td<?= $hours === null ? ' class="m-hours__closed"' : '' ?>><?= $hours === null ? 'Nieczynne' : $this->e($hours) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <p class="hint"><small>Jeśli przy zgłoszeniu wybrałeś zwrot przelewem na konto bankowe, nie musisz przychodzić do sklepu – przelew został przekazany do realizacji.</small></p>
            </section>

            <section class="m-card" aria-labelledby="map-heading">
                <h2 class="m-card__title" id="map-heading">Mapa z lokalizacją salonu</h2>
                <!-- TODO: osadzona mapa -->
                <p class="m-row"><strong>R-GOL Football Store Kraków</strong> <span class="m-card__meta">bezpłatny parking B</span></p>
                <div class="m-actions m-actions--pair">
                    <a class="btn btn--secondary" href="https://maps.google.com/?q=<?= rawurlencode($store['address']) ?>">Google Maps</a>
                    <a class="btn btn--secondary" href="<?= $this->e($phoneLink) ?>"><?= $this->e($store['phone']) ?></a>
                </div>
            </section>

            <footer class="m-actions m-actions--pair">
                <a class="btn btn--secondary" href="/complaints/<?= (int) $complaint['id'] ?>/print">Pobierz PDF</a>
                <a class="btn btn--secondary" href="<?= $this->e($phoneLink) ?>">Zadzwoń</a>
            </footer>
        </main>
    </div>
