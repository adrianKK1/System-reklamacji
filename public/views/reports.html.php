        <header class="page-header page-header--dashboard">
            <div class="page-header__main">
                <p class="eyebrow">Analityka salonu stacjonarnego • <?= $this->e($store['code']) ?> • <?= $this->e($store['street']) ?></p>
                <h1 class="page-title">Statystyki i raporty reklamacji</h1>
            </div>

            <div class="page-header__aside">
                <form class="per-page" action="/reports" method="get">
                    <p class="field field--inline">
                        <label for="period">Miesiąc</label>
                        <select id="period" name="period">
                            <option selected><?= $this->e($period) ?></option>
                            <option>Wrzesień 2026</option>
                            <option>Ostatni kwartał</option>
                            <option>Cały rok</option>
                        </select>
                    </p>
                    <button class="btn btn--ghost btn--sm" type="submit">Pokaż</button>
                </form>
                <a class="btn btn--secondary btn--sm" href="/reports/export">Eksportuj raport XLSX / PDF</a>
            </div>
        </header>

        <section aria-labelledby="kpi-heading">
            <h2 class="visually-hidden" id="kpi-heading">Najważniejsze wskaźniki</h2>
            <ul class="stats">
                <?php foreach ($kpis as $kpi): ?>
                    <li>
                        <article class="stat<?= $kpi['tone'] !== null ? ' stat--' . $this->e($kpi['tone']) : '' ?>">
                            <h3 class="stat__label"><?= $this->e($kpi['label']) ?></h3>
                            <p class="stat__value"><?= $this->e($kpi['value']) ?></p>
                            <p class="stat__hint"><?= $this->e($kpi['note']) ?></p>
                        </article>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <div class="report-grid">
            <section class="card ranking-panel" aria-labelledby="models-heading">
                <header class="section-header">
                    <div>
                        <h2 class="section-title" id="models-heading">Najczęściej reklamowane modele obuwia</h2>
                        <p class="hint">Rozkład zgłoszonych wad fabrycznych według silosów i generacji butów piłkarskich w salonie <?= $this->e($store['code']) ?>.</p>
                    </div>
                </header>

                <ol class="ranking">
                    <?php foreach ($topModels as $model): ?>
                        <li class="ranking__item">
                            <span class="ranking__name"><?= $this->e($model['name']) ?></span>
                            <span class="ranking__value"><strong><?= (int) $model['count'] ?></strong> (<?= (int) $model['percent'] ?>%)</span>
                            <meter class="ranking__bar" min="0" max="100" value="<?= (int) $model['percent'] ?>"><?= (int) $model['percent'] ?>%</meter>
                        </li>
                    <?php endforeach; ?>
                </ol>

                <p class="callout">Dominująca wada: odklejenie przedniej strefy czuba podeszwy FG (seria Vapor 15 Pro).</p>
            </section>

            <section class="card ranking-panel" aria-labelledby="employees-heading">
                <header class="section-header">
                    <div>
                        <h2 class="section-title" id="employees-heading">Zgłoszenia wg osoby przyjmującej (salon ALP)</h2>
                        <p class="hint">Lider procesowania zgłoszeń i dokładności opisów w protokołach stacjonarnych R-GOL Kraków.</p>
                    </div>
                </header>

                <ol class="ranking ranking--numbered">
                    <?php foreach ($byEmployee as $index => $row): ?>
                        <li class="ranking__item<?= $index === 0 ? ' ranking__item--leader' : '' ?>">
                            <span class="ranking__name">
                                <?= $this->e($row['name']) ?>
                                <?php if ($index === 0): ?><em class="label label--brand">lider punktu</em><?php endif; ?>
                            </span>
                            <span class="ranking__value"><strong><?= (int) $row['count'] ?></strong> (<?= number_format($row['percent'], 1, ',', '') ?>%)</span>
                            <meter class="ranking__bar" min="0" max="100" value="<?= $this->e($row['percent']) ?>"><?= $this->e($row['percent']) ?>%</meter>
                        </li>
                    <?php endforeach; ?>
                </ol>

                <p class="ranking__total">Suma: <?= array_sum(array_column($byEmployee, 'count')) ?> protokołów reklamacyjnych</p>
            </section>
        </div>

        <section class="card register" id="shipments" aria-labelledby="shipments-heading">
            <header class="section-header">
                <div>
                    <h2 class="section-title" id="shipments-heading">Zwroty i reklamacje internetowe (tylko wysyłka do centrali R-GOL)</h2>
                    <p class="hint">Rejestracja przesyłek od klientów online dostarczonych do salonu <?= $this->e($store['code']) ?> celem przekazania kurierowi DPD do Ostródy.</p>
                </div>
            </header>

            <form class="inline-form" action="/shipments" method="post">
                <p class="field">
                    <label for="shipment-customer">Imię i nazwisko klienta</label>
                    <input type="text" id="shipment-customer" name="customer" placeholder="np. Michał Wiśniewski" required>
                </p>
                <p class="field">
                    <label for="shipment-order">Nr zamówienia internetowego</label>
                    <input class="input--mono" type="text" id="shipment-order" name="order" placeholder="np. WWW/2026/10/8941" required>
                </p>
                <div class="field" data-other>
                    <label for="shipment-employee">Przyjął (pracownik ALP)</label>
                    <select id="shipment-employee" name="employee" required>
                        <?php foreach ($employees as $employee): ?>
                            <option><?= $this->e($employee) ?></option>
                        <?php endforeach; ?>
                        <option value="other">Inna osoba (wpisz ręcznie)…</option>
                    </select>
                    <p class="field other-entry" data-other-entry hidden>
                        <label class="visually-hidden" for="shipment-employee-other">Imię i nazwisko pracownika</label>
                        <input type="text" id="shipment-employee-other" name="employee_other" maxlength="100"
                            placeholder="Imię i nazwisko pracownika" autocomplete="off" disabled>
                    </p>
                </div>
                <button class="btn btn--primary" type="submit">+ Dodaj paczkę do centrali</button>
            </form>

            <div class="table-wrap" role="region" aria-labelledby="shipments-heading" tabindex="0">
                <table class="data-table">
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
                                <td><span class="data-table__primary"><?= $this->e($shipment['customer']) ?></span></td>
                                <th class="data-table__code" scope="row"><?= $this->e($shipment['order']) ?></th>
                                <td><?= $this->e($shipment['employee']) ?></td>
                                <td><?= $this->e($shipment['content']) ?></td>
                                <td><span class="tag tag--<?= $this->e($shipment['statusTone']) ?>"><?= $this->e($shipment['status']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <footer class="table-footer">
                <p>Paczki e-commerce odbiera kurier codziennie o <time>15:00</time> w salonie <?= $this->e($store['street']) ?>.</p>
            </footer>
        </section>
