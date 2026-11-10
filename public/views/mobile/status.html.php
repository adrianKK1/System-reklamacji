<?php $product = $complaint['product']; ?>
    <header>
        <a href="/status/<?= (int) $complaint['id'] ?>"><strong>R-GOL</strong> <span><?= $this->e($store['city']) ?> – <?= $this->e($store['street']) ?></span></a>
    </header>

    <main>
        <p>Zeskanowano QR • protokół salonowy • <strong>na żywo</strong></p>

        <article aria-labelledby="status-claim">
            <header>
                <p>Zgłoszenie: <?= $this->e($complaint['number']) ?> • Salon <?= $this->e($store['city']) ?></p>
                <h1 id="status-claim"><small><?= $this->e($product['brand']) ?></small> <?= $this->e($product['name']) ?></h1>
                <p>Rozmiar: <?= $this->e($product['size']) ?> • SKU: <?= $this->e($product['code']) ?></p>
            </header>
            <dl>
                <dt>Data przyjęcia</dt>
                <dd><time datetime="<?= $complaint['receivedAt']->format('Y-m-d') ?>"><?= $complaint['receivedAt']->format('d.m.Y') ?></time></dd>
                <dt>Termin decyzji do</dt>
                <dd><time datetime="<?= $complaint['deadline']->format('Y-m-d') ?>"><?= $complaint['deadline']->format('d.m.Y') ?></time></dd>
            </dl>
        </article>

        <section id="timeline" aria-labelledby="timeline-heading">
            <h2 id="timeline-heading">Aktualny etap reklamacji <small>Krok <?= (int) $currentStep ?> z <?= count($timeline) ?></small></h2>
            <ol>
                <?php foreach ($timeline as $step): ?>
                    <li<?= !empty($step['current']) ? ' aria-current="step"' : '' ?>>
                        <h3><?= $this->e($step['label']) ?> <?= $step['done'] ? '<small>OK</small>' : '' ?></h3>
                        <p>
                            <?= $this->e($step['details']) ?>
                            <?php if ($step['date'] !== null): ?>
                                <?php $date = new DateTimeImmutable($step['date']); ?>
                                • <time datetime="<?= $date->format('Y-m-d\TH:i') ?>"><?= $date->format('d.m.Y, H:i') ?></time>
                            <?php endif; ?>
                        </p>
                        <?php if (!empty($step['current'])): ?>
                            <aside aria-label="Decyzja">
                                <h4>Decyzja pozytywna</h4>
                                <p>Twoje zgłoszenie uznano za zasadne. Przysługuje Ci bezpłatna wymiana na nowy egzemplarz lub zwrot środków w salonie stacjonarnym.</p>
                                <p>Sprzęt oczekuje na Ciebie w kasie głównej salonu.</p>
                            </aside>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>

        <section id="branch" aria-labelledby="branch-heading">
            <h2 id="branch-heading">Salon <?= $this->e($store['city']) ?> <small><?= $this->e($store['street']) ?> 44</small></h2>
            <!-- TODO: mapa z lokalizacją salonu -->
            <p>Wejście od parkingu B</p>
            <dl>
                <dt>Otwarte dzisiaj</dt>
                <?php
                $dayOfWeek = (int) date('N');
                $todayHours = match (true) {
                    $dayOfWeek === 7 => null,
                    $dayOfWeek === 6 => $store['openingHours']['Sobota'],
                    default => $store['openingHours']['Poniedziałek – Piątek'],
                };
                ?>
                <dd><?= $todayHours === null ? 'Dziś nieczynne' : $this->e($todayHours) ?></dd>
                <dt>Infolinia salonu</dt>
                <dd><a href="tel:+48<?= $this->e(str_replace(' ', '', $store['phone'])) ?>"><?= $this->e($store['phone']) ?></a></dd>
            </dl>
        </section>

        <a href="/status/<?= (int) $complaint['id'] ?>/decision">Instrukcja i odbiór w sklepie</a>
        <a href="/complaints/<?= (int) $complaint['id'] ?>/print">Pobierz PDF</a>
        <a href="tel:+48<?= $this->e(str_replace(' ', '', $store['phone'])) ?>">Zadzwoń</a>
    </main>

    <nav aria-label="Menu klienta">
        <ul>
            <li><a href="/status/<?= (int) $complaint['id'] ?>" aria-current="page">Status</a></li>
            <li><a href="#timeline">Timeline</a></li>
            <li><a href="#branch">Salon</a></li>
            <li><a href="/status/<?= (int) $complaint['id'] ?>/decision">Pomoc</a></li>
        </ul>
    </nav>
