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
</head>
<body>
<?php $themeToggleFloating = true; require __DIR__ . '/../partials/theme-toggle.html.php'; ?>
<?= $content ?>
</body>
</html>
