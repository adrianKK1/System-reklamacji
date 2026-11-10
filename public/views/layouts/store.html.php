<?php
$navItems = [
    'new' => ['href' => '/complaints/new', 'label' => 'Przyjmij reklamację'],
    'today' => ['href' => '/', 'label' => 'Co dziś do zrobienia'],
    'alp' => ['href' => '/complaints?source=alp', 'label' => 'Reklamacje ALP'],
    'grom' => ['href' => '/complaints?source=grom', 'label' => 'Reklamacje GROM'],
    'shipments' => ['href' => '/reports#shipments', 'label' => 'Paczki do centrali'],
    'reports' => ['href' => '/reports', 'label' => 'Statystyki i raporty'],
];
$storeLocation = $store['city'] . ' ' . $store['street'] . ' (' . $store['code'] . ')';
?>
<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->e($pageTitle) ?> — R-GOL System Reklamacji</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Oswald:wght@500;600;700&display=swap">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header>
        <a href="/">
            <strong>R-GOL.COM</strong>
            <span>System reklamacji</span>
            <span>Kraków Hub</span>
        </a>

        <p>Punkt: <?= $this->e($storeLocation) ?></p>

        <form action="/complaints" method="get" role="search">
            <label for="global-search">Szukaj numeru reklamacji</label>
            <input type="search" id="global-search" name="q" placeholder="np. ALP/2026/105">
            <button type="submit">Szukaj</button>
        </form>

        <a href="/notifications">Powiadomienia</a>
        <a href="/login">Moje konto</a>
    </header>

    <nav aria-label="Menu główne">
        <ul>
            <?php foreach ($navItems as $key => $item): ?>
                <li>
                    <a href="<?= $this->e($item['href']) ?>"<?= $activeNav === $key ? ' aria-current="page"' : '' ?>>
                        <?= $this->e($item['label']) ?>
                        <?php if ($key === 'today'): ?>
                            <span>(<?= (int) $todoCount ?>)</span>
                        <?php endif; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <aside aria-label="Status punktu">
        <p>Status punktu: <strong>online</strong></p>
        <p><strong><?= $this->e($store['name']) ?></strong></p>
        <p><?= $this->e($store['code']) ?> • <?= $this->e($store['street']) ?></p>
    </aside>

    <main>
<?= $content ?>
    </main>
</body>
</html>
