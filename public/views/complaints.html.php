<?php
/** @var list<\App\Model\Complaint> $complaints */
// Kolor tagu wyniku rzeczoznawcy (prezentacja, więc mapowanie zostaje w widoku)
$verdictTones = ['accepted' => 'success', 'rejected' => 'danger'];
?>
        <header class="page-header">
            <nav class="breadcrumb" aria-label="Ścieżka nawigacji">
                <ol class="breadcrumb__list">
                    <li>Rejestr reklamacji</li>
                    <li aria-current="page"><?= $this->e($store['street']) ?> (<?= $this->e($store['code']) ?>)</li>
                </ol>
            </nav>
            <h1 class="page-title">Rejestr reklamacji</h1>
            <p class="live-badge">Synchronizacja Optima: <strong class="status-dot">live</strong></p>
        </header>

        <?php if ($createdNumber !== null): ?>
            <p class="alert alert--success" role="status">Przyjęto reklamację <?= $this->e($createdNumber) ?>.</p>
        <?php endif; ?>

        <?php if ($finalizedNumber !== null): ?>
            <p class="alert alert--success" role="status">Sfinalizowano reklamację <?= $this->e($finalizedNumber) ?> — towar wydany, rozliczenie zapisane.</p>
        <?php endif; ?>

        <nav class="segmented" aria-label="Punkt">
            <ul class="segmented__list">
                <li><a class="segmented__link" href="/complaints?source=alp"<?= $source === 'alp' ? ' aria-current="page"' : '' ?>>Reklamacje ALP (Aleja Pokoju) <span class="badge">18</span></a></li>
                <li><a class="segmented__link" href="/complaints?source=grom"<?= $source === 'grom' ? ' aria-current="page"' : '' ?>>Reklamacje GROM (Magazyn Gromadzka) <span class="badge">9</span></a></li>
            </ul>
        </nav>

        <section aria-labelledby="register-summary">
            <h2 class="visually-hidden" id="register-summary">Podsumowanie</h2>
            <dl class="stats">
                <?php foreach ($summary as $card): ?>
                    <div class="stat<?= $card['tone'] !== null ? ' stat--' . $this->e($card['tone']) : '' ?>">
                        <dt class="stat__label"><?= $this->e($card['label']) ?></dt>
                        <dd class="stat__value"><?= (int) $card['value'] ?><?php if ($card['note'] !== null): ?> <small class="stat__note"><?= $this->e($card['note']) ?></small><?php endif; ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </section>

        <section class="card register" aria-labelledby="register-list">
            <h2 class="visually-hidden" id="register-list">Lista reklamacji</h2>

            <div class="toolbar">
                <form class="filters" action="/complaints" method="get" role="search">
                    <input type="hidden" name="source" value="<?= $this->e($source) ?>">
                    <input type="hidden" name="filter" value="<?= $this->e($activeFilter) ?>">
                    <input type="hidden" name="per_page" value="<?= (int) $query['per_page'] ?>">
                    <p class="field filters__search">
                        <label class="visually-hidden" for="register-search">Szukaj po ID, nazwisku lub telefonie</label>
                        <input type="search" id="register-search" name="q" maxlength="100"
                            placeholder="Szukaj po ID, nazwisku lub telefonie" value="<?= $this->e($query['q']) ?>">
                    </p>
                    <p class="field filters__date">
                        <label for="register-from">Data od</label>
                        <input type="date" id="register-from" name="from" value="<?= $this->e($query['from']) ?>">
                    </p>
                    <p class="field filters__date">
                        <label for="register-to">Data do</label>
                        <input type="date" id="register-to" name="to" value="<?= $this->e($query['to']) ?>">
                    </p>
                    <button class="btn btn--secondary" type="submit">Filtruj</button>
                </form>

                <div class="toolbar__actions">
                    <a class="btn btn--secondary" href="/complaints/export.csv?source=<?= $this->e($source) ?>">Eksportuj CSV</a>
                    <a class="btn btn--primary" href="/complaints/new">+ Nowe zgłoszenie</a>
                </div>
            </div>

            <?php if ($filterNotice !== null): ?>
                <p class="alert alert--danger" role="alert"><?= $this->e($filterNotice) ?></p>
            <?php endif; ?>

            <?php if ($isFiltered): ?>
                <p class="notice" role="status">Znaleziono <?= (int) $matchedCount ?> reklamacji spełniających kryteria wyszukiwania.</p>
            <?php endif; ?>

            <nav class="pills" aria-label="Filtr statusu">
                <ul class="pills__list">
                    <?php foreach ($filters as $key => $filter): ?>
                        <li>
                            <a class="pill" href="/complaints?source=<?= $this->e($source) ?>&amp;filter=<?= $this->e($key) ?>"<?= $activeFilter === $key ? ' aria-current="true"' : '' ?>>
                                <?= $this->e($filter['label']) ?> <span class="pill__count"><?= (int) $filter['count'] ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <div class="table-wrap" role="region" aria-labelledby="register-list" tabindex="0">
                <table class="data-table">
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
                        <?php if ($complaints === []): ?>
                            <tr>
                                <td colspan="8"><?= $isFiltered ? 'Brak reklamacji spełniających kryteria wyszukiwania.' : 'Brak reklamacji w bazie — dodaj pierwsze zgłoszenie.' ?></td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($complaints as $complaint): ?>
                            <?php
                            $receivedAt = $complaint->getCreatedAt();
                            $daysLeft = $complaint->getDaysLeft($now);
                            $notification = match (true) {
                                $complaint->getStatus() === 'closed' => 'Wydano klientowi',
                                $complaint->getVerdict() === null => 'Oczekuje na ekspertyzę',
                                default => 'Do powiadomienia klienta',
                            };
                            ?>
                            <tr>
                                <th scope="row">
                                    <a class="data-table__id" href="/complaints/<?= (int) $complaint->getId() ?>/print"><?= $this->e($complaint->getNumber()) ?></a>
                                    <small><?= $this->e($complaint->getReceiptNumber()) ?></small>
                                </th>
                                <td>
                                    <time class="data-table__primary" datetime="<?= $receivedAt->format('Y-m-d\TH:i') ?>"><?= $receivedAt->format('d.m.Y') ?></time>
                                    <small><?= $receivedAt->format('H:i') ?> (<?= $this->e($sources[$complaint->getSource()] ?? $complaint->getSource()) ?>)</small>
                                </td>
                                <td>
                                    <?php if ($complaint->getStatus() === 'closed'): ?>
                                        <span class="tag">Zakończona</span>
                                    <?php else: ?>
                                        <span class="tag<?= $daysLeft <= 2 ? ' tag--danger' : '' ?>">
                                            Pozostało: <?= (int) $daysLeft ?> <?= $daysLeft === 1 ? 'dzień' : 'dni' ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="data-table__primary"><?= $this->e($complaint->getCustomerName()) ?></span>
                                    <a href="tel:<?= $this->e(str_replace(' ', '', $complaint->getCustomerPhone())) ?>"><?= $this->e($complaint->getCustomerPhone()) ?></a>
                                </td>
                                <td>
                                    <span class="data-table__primary"><?= $this->e($complaint->getProductName() ?? 'Produkt bez nazwy') ?></span>
                                    <small><?= $this->e($complaint->getManufacturerCode()) ?><?= $complaint->getSize() !== null ? ' / rozm. ' . $this->e($complaint->getSize()) : '' ?></small>
                                </td>
                                <td>
                                    <?php $tone = $verdictTones[$complaint->getVerdict() ?? ''] ?? null; ?>
                                    <span class="tag<?= $tone !== null ? ' tag--' . $tone : '' ?>"><?= $this->e($complaint->getVerdictLabel()) ?></span>
                                </td>
                                <td><?= $this->e($notification) ?></td>
                                <td>
                                    <div class="data-table__actions">
                                        <span class="data-table__primary"><?= $this->e($complaint->getStatusLabel()) ?></span>
                                        <?php if ($complaint->canBeSettled()): ?>
                                            <a class="btn btn--secondary btn--sm" href="/complaints/<?= (int) $complaint->getId() ?>/finalize">Oznacz odbiór</a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <footer class="table-footer">
                <p>Wyświetlono <?= $complaints === [] ? 0 : '1–' . count($complaints) ?> z <?= (int) ($isFiltered ? $matchedCount : $totalCount) ?> reklamacji punktu <?= $this->e(strtoupper($source)) ?></p>
                <form class="per-page" action="/complaints" method="get">
                    <input type="hidden" name="source" value="<?= $this->e($source) ?>">
                    <input type="hidden" name="filter" value="<?= $this->e($activeFilter) ?>">
                    <input type="hidden" name="q" value="<?= $this->e($query['q']) ?>">
                    <input type="hidden" name="from" value="<?= $this->e($query['from']) ?>">
                    <input type="hidden" name="to" value="<?= $this->e($query['to']) ?>">
                    <p class="field field--inline">
                        <label for="per-page">Wyników na stronę</label>
                        <select id="per-page" name="per_page">
                            <?php foreach ($perPageOptions as $option): ?>
                                <option value="<?= (int) $option ?>"<?= $option === $query['per_page'] ? ' selected' : '' ?>><?= (int) $option ?></option>
                            <?php endforeach; ?>
                        </select>
                    </p>
                    <button class="btn btn--ghost btn--sm" type="submit">Pokaż</button>
                </form>
                <nav class="pagination" aria-label="Stronicowanie">
                    <ul class="pagination__list">
                        <li><span class="pagination__link" aria-disabled="true">Poprzednia</span></li>
                        <li><a class="pagination__link" href="?source=<?= $this->e($source) ?>&amp;page=1" aria-current="page">1</a></li>
                        <li><a class="pagination__link" href="?source=<?= $this->e($source) ?>&amp;page=2">2</a></li>
                        <li><a class="pagination__link" href="?source=<?= $this->e($source) ?>&amp;page=3">3</a></li>
                        <li><a class="pagination__link" href="?source=<?= $this->e($source) ?>&amp;page=2">Następna</a></li>
                    </ul>
                </nav>
            </footer>
        </section>
