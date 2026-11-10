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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Oswald:wght@500;600;700&display=swap">
    <link rel="stylesheet" href="/css/style.css">
    <script src="/js/theme.js"></script>
</head>
<body>
    <header>
        <a href="/expert">
            <strong>R-GOL Reklamacje</strong>
            <span><?= $this->e($warehouse['code']) ?></span>
        </a>

        <nav aria-label="Ścieżka nawigacji">
            <ol>
                <li>Panel rzeczoznawcy</li>
                <li aria-current="page"><?= $this->e($warehouse['name']) ?> (<?= $this->e($warehouse['code']) ?>)</li>
            </ol>
        </nav>

        <p>Optima sync: <strong>live</strong></p>

        <form action="/expert" method="get" role="search">
            <label for="expert-search">Szukaj reklamacji, kodu kreskowego, SKU</label>
            <input type="search" id="expert-search" name="q">
            <button type="submit">Szukaj</button>
        </form>

        <a href="/notifications">Powiadomienia</a>
        <a href="/login">Moje konto</a>
    </header>

    <nav aria-label="Panel eksperta / Hub Kraków">
        <ul>
            <?php foreach ($navItems as $key => $item): ?>
                <li>
                    <a href="<?= $this->e($item['href']) ?>"<?= $activeNav === $key ? ' aria-current="page"' : '' ?>>
                        <?= $this->e($item['label']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <aside aria-label="Status systemu">
        <p>Status systemu: <strong>online</strong> • live feed</p>
        <p><strong>Rzeczoznawca (GROM)</strong></p>
        <p><?= $this->e($warehouse['name']) ?> <?= $this->e($warehouse['code']) ?></p>
    </aside>

    <main>
<?= $content ?>
    </main>
</body>
</html>
