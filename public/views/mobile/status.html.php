<?php
$product = $complaint['product'];
$phoneLink = 'tel:+48' . str_replace(' ', '', $store['phone']);
?>
    <div class="m-app">
        <header class="m-header">
            <a class="brand m-header__brand" href="/status/<?= (int) $complaint['id'] ?>"><strong class="brand__name">R-GOL</strong> <span class="brand__tagline"><?= $this->e($store['city']) ?> – <?= $this->e($store['street']) ?></span></a>
        </header>

        <main class="m-main">
            <p class="m-row">Zeskanowano QR • protokół salonowy <strong class="status-dot">na żywo</strong></p>

            <article class="m-card" aria-labelledby="status-claim">
                <header class="m-card__intro">
                    <p class="m-card__meta"><span class="label label--brand">Zgłoszenie: <?= $this->e($complaint['number']) ?></span> Salon <?= $this->e($store['city']) ?></p>
                    <h1 class="m-heading" id="status-claim"><small><?= $this->e($product['brand']) ?></small> <?= $this->e($product['name']) ?></h1>
                    <p class="m-card__meta">Rozmiar: <strong><?= $this->e($product['size']) ?></strong> • SKU: <?= $this->e($product['code']) ?></p>
                </header>
                <dl class="summary-card__facts">
                    <div class="summary-card__fact">
                        <dt>Data przyjęcia</dt>
                        <dd><time datetime="<?= $complaint['receivedAt']->format('Y-m-d') ?>"><?= $complaint['receivedAt']->format('d.m.Y') ?></time></dd>
                    </div>
                    <div class="summary-card__fact summary-card__fact--price">
                        <dt>Termin decyzji do</dt>
                        <dd><time datetime="<?= $complaint['deadline']->format('Y-m-d') ?>"><?= $complaint['deadline']->format('d.m.Y') ?></time></dd>
                    </div>
                </dl>
            </article>

            <section class="m-card" id="timeline" aria-labelledby="timeline-heading">
                <h2 class="m-card__title" id="timeline-heading">Aktualny etap reklamacji <small class="label label--brand">Krok <?= (int) $currentStep ?> z <?= count($timeline) ?></small></h2>
                <ol class="timeline">
                    <?php foreach ($timeline as $step): ?>
                        <li class="timeline__step<?= $step['done'] ? ' timeline__step--done' : '' ?>"<?= !empty($step['current']) ? ' aria-current="step"' : '' ?>>
                            <h3 class="timeline__title"><?= $this->e($step['label']) ?> <?= $step['done'] ? '<small class="label label--brand">OK</small>' : '' ?></h3>
                            <p class="m-card__meta">
                                <?= $this->e($step['details']) ?>
                                <?php if ($step['date'] !== null): ?>
                                    <?php $date = new DateTimeImmutable($step['date']); ?>
                                    • <time datetime="<?= $date->format('Y-m-d\TH:i') ?>"><?= $date->format('d.m.Y, H:i') ?></time>
                                <?php endif; ?>
                            </p>
                            <?php if (!empty($step['current'])): ?>
                                <aside class="callout timeline__note" aria-label="Decyzja">
                                    <h4 class="subheading">Decyzja pozytywna</h4>
                                    <p>Twoje zgłoszenie uznano za zasadne. Przysługuje Ci bezpłatna wymiana na nowy egzemplarz lub zwrot środków w salonie stacjonarnym.</p>
                                    <p><strong>Sprzęt oczekuje na Ciebie w kasie głównej salonu.</strong></p>
                                </aside>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </section>

            <section class="m-card" id="branch" aria-labelledby="branch-heading">
                <h2 class="m-heading" id="branch-heading">Salon <?= $this->e($store['city']) ?> <small><?= $this->e($store['street']) ?> 44</small></h2>
                <!-- TODO: mapa z lokalizacją salonu -->
                <p class="m-row"><span class="status-dot">Wejście od parkingu B</span></p>
                <?php
                $dayOfWeek = (int) date('N');
                $todayHours = match (true) {
                    $dayOfWeek === 7 => null,
                    $dayOfWeek === 6 => $store['openingHours']['Sobota'],
                    default => $store['openingHours']['Poniedziałek – Piątek'],
                };
                ?>
                <dl class="summary-card__facts">
                    <div class="summary-card__fact">
                        <dt>Otwarte dzisiaj</dt>
                        <dd><?= $todayHours === null ? 'Dziś nieczynne' : $this->e($todayHours) ?></dd>
                    </div>
                    <div class="summary-card__fact">
                        <dt>Infolinia salonu</dt>
                        <dd><a href="<?= $this->e($phoneLink) ?>"><?= $this->e($store['phone']) ?></a></dd>
                    </div>
                </dl>
            </section>

            <div class="m-actions">
                <a class="btn btn--primary btn--lg m-actions__main" href="/status/<?= (int) $complaint['id'] ?>/decision">Instrukcja i odbiór w sklepie</a>
                <a class="btn btn--secondary" href="/complaints/<?= (int) $complaint['id'] ?>/print">Pobierz PDF</a>
                <a class="btn btn--secondary" href="<?= $this->e($phoneLink) ?>">Zadzwoń</a>
            </div>
        </main>

        <nav class="m-tabbar" aria-label="Menu klienta">
            <ul class="m-tabbar__list">
                <li><a class="m-tabbar__link" href="/status/<?= (int) $complaint['id'] ?>" aria-current="page">Status</a></li>
                <li><a class="m-tabbar__link" href="#timeline">Timeline</a></li>
                <li><a class="m-tabbar__link" href="#branch">Salon</a></li>
                <li><a class="m-tabbar__link" href="/status/<?= (int) $complaint['id'] ?>/decision">Pomoc</a></li>
            </ul>
        </nav>
    </div>
