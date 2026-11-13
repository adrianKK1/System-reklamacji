        <header class="page-header page-header--dashboard">
            <div class="page-header__main">
                <p class="eyebrow">E-commerce • <?= $this->e($store['code']) ?> • <?= $this->e($store['street']) ?></p>
                <h1 class="page-title">Paczki do centrali</h1>
            </div>
        </header>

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
