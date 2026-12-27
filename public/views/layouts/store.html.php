<?php
$navItems = [
    'new' => ['href' => '/complaints/new', 'label' => 'Przyjmij reklamację'],
    'today' => ['href' => '/', 'label' => 'Co dziś do zrobienia'],
    'alp' => ['href' => '/complaints?source=alp', 'label' => 'Reklamacje ALP'],
    'grom' => ['href' => '/complaints?source=grom', 'label' => 'Reklamacje GROM'],
    'shipments' => ['href' => '/shipments', 'label' => 'Paczki do centrali'],
    'reports' => ['href' => '/reports', 'label' => 'Statystyki i raporty'],
];
if (($_SESSION['user_role'] ?? '') === \App\Model\User::ROLE_ADMIN) {
    $navItems['users'] = ['href' => '/admin/users', 'label' => 'Konta stanowisk'];
}
$storeLocation = $store['city'] . ' ' . $store['street'] . ' (' . $store['code'] . ')';
?>
<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->e($pageTitle) ?> — R-GOL System Reklamacji</title>
<?php require __DIR__ . '/../partials/theme-init.html.php'; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Oswald:wght@500;600;700&display=swap">
    <link rel="stylesheet" href="/css/style.css">
    <script src="/js/theme.js" defer></script>
    <script src="/js/forms.js" defer></script>
<?php foreach ($scripts ?? [] as $script): ?>
    <script src="<?= $this->e($script) ?>" defer></script>
<?php endforeach; ?>
</head>
<body class="app">
    <a class="skip-link" href="#main">Przejdź do treści</a>

    <div class="sidebar">
        <a class="brand" href="/">
            <strong class="brand__name">R-GOL<span class="brand__accent">.COM</span></strong>
            <span class="brand__tagline">System reklamacji</span>
            <span class="brand__hub">Kraków Hub</span>
        </a>

        <nav class="main-nav" aria-label="Menu główne">
            <ul class="main-nav__list">
                <?php foreach ($navItems as $key => $item): ?>
                    <li>
                        <a class="main-nav__link<?= $key === 'new' ? ' main-nav__link--cta' : '' ?>"
                            href="<?= $this->e($item['href']) ?>"<?= $activeNav === $key ? ' aria-current="page"' : '' ?>>
                            <?= $this->e($item['label']) ?>
                            <?php if ($key === 'today'): ?>
                                <span class="badge"><?= (int) $todoCount ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <aside class="status-card" aria-label="Status punktu">
            <p class="status-card__state">Status punktu: <strong class="status-dot">online</strong></p>
            <p class="status-card__name"><strong><?= $this->e($store['name']) ?></strong></p>
            <p class="status-card__meta"><?= $this->e($store['code']) ?> • <?= $this->e($store['street']) ?></p>
        </aside>
    </div>

    <header class="topbar">
        <p class="topbar__location">Punkt: <?= $this->e($storeLocation) ?></p>

        <form class="search" action="/complaints" method="get" role="search">
            <label class="visually-hidden" for="global-search">Szukaj numeru reklamacji</label>
            <input class="search__input" type="search" id="global-search" name="q" placeholder="np. ALP/2026/105">
            <button class="btn btn--ghost btn--sm" type="submit">Szukaj</button>
        </form>

<?php require __DIR__ . '/../partials/theme-toggle.html.php'; ?>
        <a class="topbar__link" href="/notifications">Powiadomienia</a>
<?php require __DIR__ . '/../partials/account.html.php'; ?>
    </header>

    <main class="content" id="main">
<?= $content ?>
    </main>
</body>
</html>
