    <header>
        <a href="/m/complaints"><strong>R-GOL</strong> <span>Claim Pro</span></a>
        <nav aria-label="Punkt">
            <ul>
                <li><a href="/m/complaints?source=alp" aria-current="page">ALP (sklep)</a></li>
                <li><a href="/m/complaints?source=grom">GROM</a></li>
            </ul>
        </nav>
        <a href="/login">Moje konto</a>
    </header>

    <main>
        <h1>Lista reklamacji</h1>

        <form action="/m/complaints" method="get" role="search">
            <label for="mobile-search">Szukaj ID, nazwiska, telefonu, kodu</label>
            <input type="search" id="mobile-search" name="q">
        </form>
        <p>Hub <?= $this->e($store['city']) ?>: <?= $this->e($store['street']) ?> (<?= $this->e($store['prefix']) ?>)</p>

        <nav aria-label="Filtr">
            <ul>
                <li><a href="/m/complaints" aria-current="true">Wszystkie <span><?= (int) $totalCount ?></span></a></li>
                <li><a href="/m/complaints?filter=urgent">Pilne: jutro termin <span>2</span></a></li>
                <li><a href="/m/complaints?filter=pickup">Do odbioru</a></li>
            </ul>
        </nav>

        <ul>
            <?php foreach ($complaints as $complaint): ?>
                <li>
                    <article aria-labelledby="claim-<?= (int) $complaint['id'] ?>">
                        <header>
                            <h2 id="claim-<?= (int) $complaint['id'] ?>"><?= $this->e($complaint['number']) ?></h2>
                            <p>
                                <?php if ($complaint['daysLeft'] <= 1): ?>
                                    <strong>Termin jutro (<?= $complaint['deadline']->format('d.m') ?>)!</strong>
                                <?php else: ?>
                                    <?= $this->e($complaint['statusLabel']) ?>
                                <?php endif; ?>
                            </p>
                        </header>
                        <p><?= $this->e($complaint['product']['name']) ?></p>
                        <p><small>Kod: <?= $this->e($complaint['product']['code']) ?> • rozm. <?= $this->e($complaint['product']['size']) ?></small></p>
                        <p>
                            <?= $this->e($complaint['customer']['name']) ?>
                            <a href="tel:<?= $this->e(str_replace(' ', '', $complaint['customer']['phone'])) ?>"><?= $this->e($complaint['customer']['phone']) ?></a>
                        </p>
                        <footer>
                            <p>Wynik: <?= $this->e($complaint['verdictLabel']) ?> • <?= $this->e($complaint['notification']) ?></p>
                            <?php if ($complaint['verdict'] === null): ?>
                                <a href="/m/expert/<?= (int) $complaint['id'] ?>">Karta GROM</a>
                            <?php else: ?>
                                <a href="/status/<?= (int) $complaint['id'] ?>">Szczegóły reklamacji</a>
                            <?php endif; ?>
                        </footer>
                    </article>
                </li>
            <?php endforeach; ?>
        </ul>

        <p>Wyświetlono <?= count($complaints) ?> z <?= (int) $totalCount ?> spraw • R-GOL Kraków</p>
    </main>

    <nav aria-label="Menu aplikacji">
        <ul>
            <li><a href="/m/sms">Zadania / SMS</a></li>
            <li><a href="/m/complaints" aria-current="page">Lista reklamacji</a></li>
            <li><a href="/m/expert/92">Panel GROM</a></li>
        </ul>
    </nav>
