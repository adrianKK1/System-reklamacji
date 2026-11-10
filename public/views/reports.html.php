        <header>
            <p>Analityka salonu stacjonarnego • <?= $this->e($store['code']) ?> • <?= $this->e($store['street']) ?></p>
            <h1>Statystyki i raporty reklamacji</h1>

            <form action="/reports" method="get">
                <label for="period">Miesiąc</label>
                <select id="period" name="period">
                    <option selected><?= $this->e($period) ?></option>
                    <option>Wrzesień 2026</option>
                    <option>Ostatni kwartał</option>
                    <option>Cały rok</option>
                </select>
                <button type="submit">Pokaż</button>
            </form>
            <a href="/reports/export">Eksportuj raport XLSX / PDF</a>
        </header>

        <section aria-labelledby="kpi-heading">
            <h2 id="kpi-heading">Najważniejsze wskaźniki</h2>
            <ul>
                <?php foreach ($kpis as $kpi): ?>
                    <li>
                        <article>
                            <h3><?= $this->e($kpi['label']) ?></h3>
                            <p><strong><?= $this->e($kpi['value']) ?></strong></p>
                            <p><?= $this->e($kpi['note']) ?></p>
                        </article>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section aria-labelledby="models-heading">
            <h2 id="models-heading">Najczęściej reklamowane modele obuwia</h2>
            <p>Rozkład zgłoszonych wad fabrycznych według silosów i generacji butów piłkarskich w salonie <?= $this->e($store['code']) ?>.</p>
            <ol>
                <?php foreach ($topModels as $model): ?>
                    <li>
                        <?= $this->e($model['name']) ?>:
                        <strong><?= (int) $model['count'] ?></strong> (<?= (int) $model['percent'] ?>%)
                        <meter min="0" max="100" value="<?= (int) $model['percent'] ?>"><?= (int) $model['percent'] ?>%</meter>
                    </li>
                <?php endforeach; ?>
            </ol>
            <p>Dominująca wada: odklejenie przedniej strefy czuba podeszwy FG (seria Vapor 15 Pro).</p>
        </section>

        <section aria-labelledby="employees-heading">
            <h2 id="employees-heading">Zgłoszenia wg osoby przyjmującej (salon ALP)</h2>
            <p>Lider procesowania zgłoszeń i dokładności opisów w protokołach stacjonarnych R-GOL Kraków.</p>
            <ol>
                <?php foreach ($byEmployee as $index => $row): ?>
                    <li>
                        <?= $this->e($row['name']) ?><?= $index === 0 ? ' <em>(lider punktu)</em>' : '' ?>:
                        <strong><?= (int) $row['count'] ?></strong> (<?= number_format($row['percent'], 1, ',', '') ?>%)
                        <meter min="0" max="100" value="<?= $this->e($row['percent']) ?>"><?= $this->e($row['percent']) ?>%</meter>
                    </li>
                <?php endforeach; ?>
            </ol>
            <p>Suma: <?= array_sum(array_column($byEmployee, 'count')) ?> protokołów reklamacyjnych</p>
        </section>

        <section id="shipments" aria-labelledby="shipments-heading">
            <h2 id="shipments-heading">Zwroty i reklamacje internetowe (tylko wysyłka do centrali R-GOL)</h2>
            <p>Rejestracja przesyłek od klientów online dostarczonych do salonu <?= $this->e($store['code']) ?> celem przekazania kurierowi DPD do Ostródy.</p>

            <form action="/shipments" method="post">
                <p>
                    <label for="shipment-customer">Imię i nazwisko klienta</label>
                    <input type="text" id="shipment-customer" name="customer" placeholder="np. Michał Wiśniewski" required>
                </p>
                <p>
                    <label for="shipment-order">Nr zamówienia internetowego</label>
                    <input type="text" id="shipment-order" name="order" placeholder="np. WWW/2026/10/8941" required>
                </p>
                <p>
                    <label for="shipment-employee">Przyjął (pracownik ALP)</label>
                    <select id="shipment-employee" name="employee" required>
                        <?php foreach ($employees as $employee): ?>
                            <option><?= $this->e($employee) ?></option>
                        <?php endforeach; ?>
                    </select>
                </p>
                <button type="submit">Dodaj paczkę do centrali</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th scope="col">Data przyjęcia</th>
                        <th scope="col">Klient</th>
                        <th scope="col">Nr zamówienia WWW</th>
                        <th scope="col">Przyjął (pracownik)</th>
                        <th scope="col">Zawartość / uwagi</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($shipments as $shipment): ?>
                        <?php $receivedAt = new DateTimeImmutable($shipment['receivedAt']); ?>
                        <tr>
                            <td><time datetime="<?= $receivedAt->format('Y-m-d\TH:i') ?>"><?= $receivedAt->format('d.m.Y, H:i') ?></time></td>
                            <td><?= $this->e($shipment['customer']) ?></td>
                            <th scope="row"><?= $this->e($shipment['order']) ?></th>
                            <td><?= $this->e($shipment['employee']) ?></td>
                            <td><?= $this->e($shipment['content']) ?></td>
                            <td><?= $this->e($shipment['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <footer>
                <p>Paczki e-commerce odbiera kurier codziennie o <time>15:00</time> w salonie <?= $this->e($store['street']) ?>.</p>
            </footer>
        </section>
