<?php $product = $complaint['product']; ?>
        <dialog open aria-labelledby="finalize-heading">
            <header>
                <p>Punkt: <?= $this->e($store['name']) ?> (<?= $this->e($store['code']) ?>) • <?= $this->e($store['city'] . ' ' . $store['street']) ?></p>
                <h1 id="finalize-heading">Finalizacja reklamacji <span>Protokół: <?= $this->e($complaint['number']) ?></span></h1>
                <a href="/complaints" aria-label="Zamknij">×</a>
            </header>

            <article aria-label="Podsumowanie reklamacji">
                <h2><?= $this->e($product['name']) ?></h2>
                <p>Kod Optima: <?= $this->e($product['optimaCode']) ?> (rozmiar <?= $this->e($product['size']) ?>)</p>
                <dl>
                    <dt>Cena zakupu (Optima)</dt>
                    <dd><data value="<?= $this->e($product['price']) ?>"><?= number_format($product['price'], 2, ',', ' ') ?> PLN</data></dd>

                    <dt>Klient</dt>
                    <dd><?= $this->e($complaint['customer']['name']) ?>, tel. <?= $this->e($complaint['customer']['phone']) ?></dd>

                    <dt>Decyzja rzeczoznawcy</dt>
                    <dd><?= $this->e($complaint['verdictLabel']) ?></dd>
                </dl>
            </article>

            <form action="/complaints/<?= (int) $complaint['id'] ?>/finalize" method="post">
                <fieldset>
                    <legend>Sposób rozliczenia <small>(wybierz jedną opcję)</small></legend>
                    <?php foreach ($settlementOptions as $value => $option): ?>
                        <label>
                            <input type="radio" name="settlement" value="<?= $this->e($value) ?>"
                                <?= $value === 'exchange' ? 'checked' : '' ?> required>
                            <?= $this->e($option['label']) ?>
                            <?php if ($value === 'cash'): ?>
                                <small><?= number_format($product['price'], 2, ',', ' ') ?> PLN</small>
                            <?php elseif ($option['note'] !== null): ?>
                                <small><?= $this->e($option['note']) ?></small>
                            <?php endif; ?>
                        </label>
                    <?php endforeach; ?>
                </fieldset>

                <fieldset>
                    <legend>Odebrał / rozliczył (pracownik ALP)</legend>
                    <?php foreach ($employees as $employee): ?>
                        <label>
                            <input type="radio" name="employee" value="<?= $this->e($employee) ?>" required>
                            <?= $this->e($employee) ?>
                        </label>
                    <?php endforeach; ?>
                </fieldset>

                <p>
                    <label for="settled-at">Data i czas rozliczenia</label>
                    <input type="datetime-local" id="settled-at" name="settled_at"
                        value="<?= $now->format('Y-m-d\TH:i') ?>" required>
                </p>

                <footer>
                    <a href="/complaints">Anuluj / zamknij</a>
                    <button type="submit">Zatwierdź odbiór i zamknij reklamację</button>
                </footer>
            </form>
        </dialog>
