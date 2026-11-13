<?php
$navItems = [
    'queue' => ['href' => '/expert', 'label' => 'Kolejka do oceny (Gromadzka)'],
    'repair' => ['href' => '/expert?status=repair', 'label' => 'U szewca (w naprawie)'],
    'history' => ['href' => '/expert?status=history', 'label' => 'Historia ocenionych'],
    'shipments' => ['href' => '/expert?status=shipments', 'label' => 'Paczki z salonów (Kraków ALP)'],
    'stats' => ['href' => '/reports', 'label' => 'Statystyki rzeczoznawcy'],
];
?>
<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->e($pageTitle) ?> — R-GOL Panel rzeczoznawcy</title>
<?php require __DIR__ . '/../partials/theme-init.html.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Oswald:wght@500;600;700&display=swap">
    <link rel="stylesheet" href="/css/style.css">
    <script src="/js/theme.js" defer></script>
</head>
<body class="app">
    <a class="skip-link" href="#main">Przejdź do treści</a>

    <!-- Ta sama struktura co layout "store" — siatka .app działa bez zmian -->
    <div class="sidebar">
        <a class="brand" href="/expert">
            <strong class="brand__name">R-GOL<span class="brand__accent"> Reklamacje</span></strong>
            <span class="brand__tagline">Panel eksperta / Hub Kraków</span>
            <span class="brand__hub"><?= $this->e($warehouse['code']) ?></span>
        </a>

        <nav class="main-nav" aria-label="Panel eksperta / Hub Kraków">
            <ul class="main-nav__list main-nav__list--plain">
                <?php foreach ($navItems as $key => $item): ?>
                    <li>
                        <a class="main-nav__link" href="<?= $this->e($item['href']) ?>"<?= $activeNav === $key ? ' aria-current="page"' : '' ?>>
                            <?= $this->e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <aside class="status-card" aria-label="Status systemu">
            <p class="status-card__state">Status systemu: <strong class="status-dot">online</strong> • live feed</p>
            <p class="status-card__name"><strong>Rzeczoznawca (GROM)</strong></p>
            <p class="status-card__meta"><?= $this->e($warehouse['name']) ?> <?= $this->e($warehouse['code']) ?></p>
        </aside>
    </div>

    <header class="topbar">
        <nav class="breadcrumb topbar__location" aria-label="Ścieżka nawigacji">
            <ol class="breadcrumb__list">
                <li>Panel rzeczoznawcy</li>
                <li aria-current="page"><?= $this->e($warehouse['name']) ?> (<?= $this->e($warehouse['code']) ?>)</li>
            </ol>
        </nav>

        <p class="live-badge">Optima sync: <strong class="status-dot">live</strong></p>

        <form class="search" action="/expert" method="get" role="search">
            <label class="visually-hidden" for="expert-search">Szukaj reklamacji, kodu kreskowego, SKU</label>
            <input class="search__input" type="search" id="expert-search" name="q" placeholder="Szukaj reklamacji, kodu, SKU…">
            <button class="btn btn--ghost btn--sm" type="submit">Szukaj</button>
        </form>

        <button class="btn btn--ghost btn--sm theme-toggle" type="button" data-theme-toggle hidden>Motyw jasny</button>
        <a class="topbar__link" href="/notifications">Powiadomienia</a>
        <a class="topbar__link topbar__link--account" href="/login">Moje konto</a>
    </header>

    <main class="content" id="main">
<?= $content ?>
    </main>
</body>
</html>
