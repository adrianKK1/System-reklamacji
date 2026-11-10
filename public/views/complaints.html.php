        <header>
            <nav aria-label="Ścieżka nawigacji">
                <ol>
                    <li>Rejestr reklamacji</li>
                    <li aria-current="page"><?= $this->e($store['street']) ?> (<?= $this->e($store['code']) ?>)</li>
                </ol>
            </nav>
            <h1>Rejestr reklamacji</h1>
            <p>Synchronizacja Optima: <strong>live</strong></p>
        </header>

        <nav aria-label="Punkt">
            <ul>
                <li><a href="/complaints?source=alp"<?= $source === 'alp' ? ' aria-current="page"' : '' ?>>Reklamacje ALP (Aleja Pokoju) <span>18</span></a></li>
                <li><a href="/complaints?source=grom"<?= $source === 'grom' ? ' aria-current="page"' : '' ?>>Reklamacje GROM (Magazyn Gromadzka) <span>9</span></a></li>
            </ul>
        </nav>

        <section aria-labelledby="register-summary">
            <h2 id="register-summary">Podsumowanie</h2>
            <dl>
                <?php foreach ($summary as $card): ?>
                    <div>
                        <dt><?= $this->e($card['label']) ?></dt>
                        <dd><?= (int) $card['value'] ?><?php if ($card['note'] !== null): ?> <small><?= $this->e($card['note']) ?></small><?php endif; ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </section>

        <section aria-labelledby="register-list">
            <h2 id="register-list">Lista reklamacji</h2>

            <form action="/complaints" method="get" role="search">
                <input type="hidden" name="source" value="<?= $this->e($source) ?>">
                <label for="register-search">Szukaj po ID, nazwisku, nr paragonu Optima, telefonie</label>
                <input type="search" id="register-search" name="q">
                <label for="register-from">Data od</label>
                <input type="date" id="register-from" name="from">
                <label for="register-to">Data do</label>
                <input type="date" id="register-to" name="to">
                <button type="submit">Filtruj</button>
            </form>
            <a href="/complaints/export.csv?source=<?= $this->e($source) ?>">Eksportuj CSV</a>
            <a href="/complaints/new">Nowe zgłoszenie</a>

            <nav aria-label="Filtr statusu">
                <ul>
                    <?php foreach ($filters as $key => $filter): ?>
                        <li>
                            <a href="/complaints?source=<?= $this->e($source) ?>&amp;filter=<?= $this->e($key) ?>"<?= $activeFilter === $key ? ' aria-current="true"' : '' ?>>
                                <?= $this->e($filter['label']) ?> <span><?= (int) $filter['count'] ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <table>
                <thead>
                    <tr>
                        <th scope="col">ID protokołu</th>
                        <th scope="col">Data przyjęcia</th>
                        <th scope="col">Termin (14 dni)</th>
                        <th scope="col">Klient i telefon</th>
                        <th scope="col">Produkt i kod Optima</th>
                        <th scope="col">Wynik rzeczoznawcy</th>
                        <th scope="col">Status powiadomienia</th>
                        <th scope="col">Status zgłoszenia</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($complaints as $complaint): ?>
                        <tr>
                            <th scope="row">
                                <a href="/complaints/<?= (int) $complaint['id'] ?>/print"><?= $this->e($complaint['number']) ?></a>
                                <small><?= $this->e($complaint['receiptRef']) ?></small>
                            </th>
                            <td>
                                <time datetime="<?= $complaint['receivedAt']->format('Y-m-d\TH:i') ?>"><?= $complaint['receivedAt']->format('d.m.Y H:i') ?></time>
                                (<?= $this->e($complaint['register']) ?>)
                            </td>
                            <td>Pozostało: <?= (int) $complaint['daysLeft'] ?> <?= $complaint['daysLeft'] === 1 ? 'dzień' : 'dni' ?></td>
                            <td><?= $this->e($complaint['customer']['name']) ?> <a href="tel:<?= $this->e(str_replace(' ', '', $complaint['customer']['phone'])) ?>"><?= $this->e($complaint['customer']['phone']) ?></a></td>
                            <td><?= $this->e($complaint['product']['name']) ?> <small><?= $this->e($complaint['product']['code']) ?> / rozm. <?= $this->e($complaint['product']['size']) ?></small></td>
                            <td><?= $this->e($complaint['verdictLabel']) ?></td>
                            <td><?= $this->e($complaint['notification']) ?></td>
                            <td>
                                <?= $this->e($complaint['statusLabel']) ?>
                                <?php if ($complaint['verdict'] !== null): ?>
                                    <a href="/complaints/<?= (int) $complaint['id'] ?>/finalize">Oznacz odbiór</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <footer>
                <p>Wyświetlono 1–<?= count($complaints) ?> z <?= (int) $totalCount ?> reklamacji punktu <?= $this->e(strtoupper($source)) ?></p>
                <form action="/complaints" method="get">
                    <input type="hidden" name="source" value="<?= $this->e($source) ?>">
                    <label for="per-page">Wyników na stronę</label>
                    <select id="per-page" name="per_page">
                        <option>10</option>
                        <option selected>25</option>
                        <option>50</option>
                    </select>
                    <button type="submit">Pokaż</button>
                </form>
                <nav aria-label="Stronicowanie">
                    <ul>
                        <li><span aria-disabled="true">Poprzednia</span></li>
                        <li><a href="?source=<?= $this->e($source) ?>&amp;page=1" aria-current="page">1</a></li>
                        <li><a href="?source=<?= $this->e($source) ?>&amp;page=2">2</a></li>
                        <li><a href="?source=<?= $this->e($source) ?>&amp;page=3">3</a></li>
                        <li><a href="?source=<?= $this->e($source) ?>&amp;page=2">Następna</a></li>
                    </ul>
                </nav>
            </footer>
        </section>
