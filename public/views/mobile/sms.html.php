    <header>
        <p><strong><?= $this->e($store['name']) ?></strong> – Powiadomienia SMS <small>R-GOL Kraków</small></p>
        <a href="/m/sms">Odśwież</a>
        <a href="/login">Moje konto</a>
    </header>

    <main>
        <header>
            <h1>Zadania SMS <span>(<?= count($tasks) ?>)</span></h1>
            <p>Zwroty decyzji z magazynu centralnego na dziś • Hub Gromadzka</p>
        </header>

        <nav aria-label="Zakładki">
            <ul>
                <li><a href="/m/sms?tab=pending"<?= $tab === 'pending' ? ' aria-current="page"' : '' ?>>Do wysłania (<?= count($tasks) ?>)</a></li>
                <li><a href="/m/sms?tab=sent"<?= $tab === 'sent' ? ' aria-current="page"' : '' ?>>Wysłane (<?= (int) $sentCount ?>)</a></li>
            </ul>
        </nav>

        <aside aria-label="Procedura ekspresowa">
            <p><strong>Procedura ekspresowa:</strong> kliknij „Otwórz SMS”, aby otworzyć systemową aplikację z gotową treścią, a po wysłaniu oznacz zadanie.</p>
        </aside>

        <ol>
            <?php foreach ($tasks as $index => $task): ?>
                <?php $phone = str_replace(' ', '', $task['phone']); ?>
                <li>
                    <article aria-labelledby="sms-<?= $index ?>">
                        <header>
                            <h2 id="sms-<?= $index ?>"><?= $this->e($task['number']) ?> <small>#<?= sprintf('%02d', $index + 1) ?></small></h2>
                            <p>Wynik: <strong><?= $this->e($task['verdict']) ?></strong></p>
                        </header>
                        <p><?= $this->e($task['product']) ?> <small><?= $this->e($task['location']) ?></small></p>
                        <p><?= $this->e($task['customer']) ?> <a href="tel:<?= $this->e($phone) ?>"><?= $this->e($task['phone']) ?></a></p>

                        <figure>
                            <figcaption>Podgląd treści SMS</figcaption>
                            <blockquote><p><?= $this->e($task['message']) ?></p></blockquote>
                        </figure>

                        <a href="sms:<?= $this->e($phone) ?>?body=<?= rawurlencode($task['message']) ?>">Otwórz SMS (<?= $this->e($task['phone']) ?>)</a>
                        <form action="/m/sms" method="post">
                            <input type="hidden" name="number" value="<?= $this->e($task['number']) ?>">
                            <button type="submit">Oznacz: wysłano SMS</button>
                        </form>
                    </article>
                </li>
            <?php endforeach; ?>
        </ol>

        <p><small>Ostatnia synchronizacja: 2 min temu • Hub Kraków online</small></p>
    </main>

    <nav aria-label="Menu aplikacji">
        <ul>
            <li><a href="/m/sms" aria-current="page">Powiadomienia SMS <span>(<?= count($tasks) ?>)</span></a></li>
            <li><a href="/m/complaints">Szybkie szukanie ID</a></li>
        </ul>
    </nav>
