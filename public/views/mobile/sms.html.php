    <div class="m-app">
        <header class="m-header">
            <p class="m-header__title">
                <strong class="status-dot"><?= $this->e($store['name']) ?></strong>
                <span>Powiadomienia SMS <small>R-GOL Kraków</small></span>
            </p>
            <div class="m-header__actions">
                <a class="btn btn--ghost btn--sm" href="/m/sms">Odśwież</a>
                <a class="topbar__link topbar__link--account" href="/login">Moje konto</a>
            </div>
        </header>

        <main class="m-main">
            <header class="m-page-head">
                <h1 class="m-page-head__title">Zadania SMS <span class="badge">(<?= count($tasks) ?>)</span></h1>
                <p class="hint">Zwroty decyzji z magazynu centralnego na dziś • Hub Gromadzka</p>
            </header>

            <nav class="segmented" aria-label="Zakładki">
                <ul class="segmented__list">
                    <li><a class="segmented__link" href="/m/sms?tab=pending"<?= $tab === 'pending' ? ' aria-current="page"' : '' ?>>Do wysłania (<?= count($tasks) ?>)</a></li>
                    <li><a class="segmented__link" href="/m/sms?tab=sent"<?= $tab === 'sent' ? ' aria-current="page"' : '' ?>>Wysłane (<?= (int) $sentCount ?>)</a></li>
                </ul>
            </nav>

            <?php if (($error ?? null) !== null): ?>
                <p class="alert alert--danger" role="alert"><?= $this->e($error) ?></p>
            <?php endif; ?>

            <?php if (($markedNumber ?? null) !== null): ?>
                <p class="alert alert--success" role="status">Oznaczono SMS do reklamacji <?= $this->e($markedNumber) ?> jako wysłany.</p>
            <?php endif; ?>

            <aside class="callout" aria-label="Procedura ekspresowa">
                <p><strong>Procedura ekspresowa:</strong> kliknij „Otwórz SMS”, aby otworzyć systemową aplikację z gotową treścią, a po wysłaniu oznacz zadanie.</p>
            </aside>

            <ol class="m-list">
                <?php foreach ($tasks as $index => $task): ?>
                    <?php
                    $phone = str_replace(' ', '', $task['phone']);
                    $rejected = $task['verdict'] === 'Odrzucona';
                    ?>
                    <li>
                        <article class="m-card<?= $rejected ? ' m-card--danger' : '' ?>" aria-labelledby="sms-<?= $index ?>">
                            <header class="m-card__head">
                                <h2 class="m-card__title" id="sms-<?= $index ?>"><?= $this->e($task['number']) ?> <small>#<?= sprintf('%02d', $index + 1) ?></small></h2>
                                <p class="tag tag--<?= $rejected ? 'danger' : 'success' ?>">Wynik: <strong><?= $this->e($task['verdict']) ?></strong></p>
                            </header>
                            <p class="m-card__product"><?= $this->e($task['product']) ?> <small><?= $this->e($task['location']) ?></small></p>
                            <p class="m-row">
                                <strong><?= $this->e($task['customer']) ?></strong>
                                <a href="tel:<?= $this->e($phone) ?>"><?= $this->e($task['phone']) ?></a>
                            </p>

                            <figure class="m-sms">
                                <figcaption class="subheading">Podgląd treści SMS</figcaption>
                                <blockquote class="m-sms__text"><p><?= $this->e($task['message']) ?></p></blockquote>
                            </figure>

                            <a class="btn btn--secondary" href="sms:<?= $this->e($phone) ?>?body=<?= rawurlencode($task['message']) ?>">Otwórz SMS (<?= $this->e($task['phone']) ?>)</a>
                            <form class="m-card__form" action="/m/sms" method="post">
                                <input type="hidden" name="number" value="<?= $this->e($task['number']) ?>">
                                <button class="btn btn--primary" type="submit">✓ Oznacz: wysłano SMS</button>
                            </form>
                        </article>
                    </li>
                <?php endforeach; ?>
            </ol>

            <p class="m-footnote">Ostatnia synchronizacja: 2 min temu • Hub Kraków online</p>
        </main>

        <nav class="m-tabbar" aria-label="Menu aplikacji">
            <ul class="m-tabbar__list">
                <li><a class="m-tabbar__link" href="/m/sms" aria-current="page">Powiadomienia SMS <span class="badge"><?= count($tasks) ?></span></a></li>
                <li><a class="m-tabbar__link" href="/m/complaints">Szybkie szukanie ID</a></li>
            </ul>
        </nav>
    </div>
