    <div class="m-app">
        <header class="m-header">
            <a class="brand m-header__brand" href="/m/complaints"><strong class="brand__name">R-GOL</strong> <span class="brand__tagline">Claim Pro</span></a>
            <nav class="segmented m-header__switch" aria-label="Punkt">
                <ul class="segmented__list">
                    <li><a class="segmented__link" href="/m/complaints?source=alp" aria-current="page">ALP (sklep)</a></li>
                    <li><a class="segmented__link" href="/m/complaints?source=grom">GROM</a></li>
                </ul>
            </nav>
            <a class="topbar__link topbar__link--account" href="/login">Moje konto</a>
        </header>

        <main class="m-main">
            <h1 class="visually-hidden">Lista reklamacji</h1>

            <form action="/m/complaints" method="get" role="search">
                <p class="field">
                    <label class="visually-hidden" for="mobile-search">Szukaj ID, nazwiska, telefonu, kodu</label>
                    <input type="search" id="mobile-search" name="q" placeholder="Szukaj ID, nazwiska, telefonu, kodu…">
                </p>
            </form>
            <p class="eyebrow"><span class="status-dot">Hub <?= $this->e($store['city']) ?>: <?= $this->e($store['street']) ?> (<?= $this->e($store['prefix']) ?>)</span></p>

            <nav class="pills" aria-label="Filtr">
                <ul class="pills__list">
                    <li><a class="pill" href="/m/complaints" aria-current="true">Wszystkie <span class="pill__count"><?= (int) $totalCount ?></span></a></li>
                    <li><a class="pill pill--danger" href="/m/complaints?filter=urgent">Pilne: jutro termin <span class="pill__count">2</span></a></li>
                    <li><a class="pill" href="/m/complaints?filter=pickup">Do odbioru</a></li>
                </ul>
            </nav>

            <ul class="m-list">
                <?php foreach ($complaints as $complaint): ?>
                    <?php $urgent = $complaint['daysLeft'] <= 1; ?>
                    <li>
                        <article class="m-card<?= $urgent ? ' m-card--danger' : '' ?>" aria-labelledby="claim-<?= (int) $complaint['id'] ?>">
                            <header class="m-card__head">
                                <h2 class="m-card__title" id="claim-<?= (int) $complaint['id'] ?>"><?= $this->e($complaint['number']) ?></h2>
                                <p>
                                    <?php if ($urgent): ?>
                                        <strong class="tag tag--danger">Termin jutro (<?= $complaint['deadline']->format('d.m') ?>)!</strong>
                                    <?php else: ?>
                                        <span class="tag tag--success"><?= $this->e($complaint['statusLabel']) ?></span>
                                    <?php endif; ?>
                                </p>
                            </header>
                            <p class="m-card__product"><?= $this->e($complaint['product']['name']) ?></p>
                            <p class="m-card__meta"><small>Kod: <?= $this->e($complaint['product']['code']) ?> • rozm. <?= $this->e($complaint['product']['size']) ?></small></p>
                            <p class="m-row">
                                <strong><?= $this->e($complaint['customer']['name']) ?></strong>
                                <a class="btn btn--secondary btn--sm" href="tel:<?= $this->e(str_replace(' ', '', $complaint['customer']['phone'])) ?>"><?= $this->e($complaint['customer']['phone']) ?></a>
                            </p>
                            <footer class="m-card__foot">
                                <p class="m-card__meta">Wynik: <strong><?= $this->e($complaint['verdictLabel']) ?></strong> • <?= $this->e($complaint['notification']) ?></p>
                                <?php if ($complaint['verdict'] === null): ?>
                                    <a class="btn btn--secondary" href="/m/expert/<?= (int) $complaint['id'] ?>">Karta GROM</a>
                                <?php else: ?>
                                    <a class="btn btn--secondary" href="/status/<?= (int) $complaint['id'] ?>">Szczegóły reklamacji</a>
                                <?php endif; ?>
                            </footer>
                        </article>
                    </li>
                <?php endforeach; ?>
            </ul>

            <p class="m-footnote">Wyświetlono <?= count($complaints) ?> z <?= (int) $totalCount ?> spraw • R-GOL Kraków</p>
        </main>

        <nav class="m-tabbar" aria-label="Menu aplikacji">
            <ul class="m-tabbar__list">
                <li><a class="m-tabbar__link" href="/m/sms">Zadania / SMS</a></li>
                <li><a class="m-tabbar__link" href="/m/complaints" aria-current="page">Lista reklamacji</a></li>
                <li><a class="m-tabbar__link" href="/m/expert/92">Panel GROM</a></li>
            </ul>
        </nav>
    </div>
