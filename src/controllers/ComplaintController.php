<?php

declare(strict_types=1);

namespace App\Controller;

final class ComplaintController extends StorePanelController
{
    private const CONSIDERATION_DAYS = 14;

    /** Rejestr reklamacji z filtrami (ALP / GROM). */
    public function index(): void
    {
        $source = ($_GET['source'] ?? 'alp') === 'grom' ? 'grom' : 'alp';
        $filter = (string) ($_GET['filter'] ?? 'all');

        $this->renderStore('complaints', [
            'pageTitle' => 'Rejestr reklamacji',
            'source' => $source,
            'activeFilter' => $filter,
            'summary' => $this->repository->listSummary(),
            'filters' => $this->repository->listFilters(),
            'complaints' => $this->repository->complaints(),
            'totalCount' => 18,
        ], $source);
    }

    /** Formularz przyjęcia nowej reklamacji. */
    public function create(): void
    {
        $receivedAt = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Warsaw'));
        $store = $this->repository->store();
        $nextId = 106; // TODO: kolejny numer z bazy danych

        $this->renderStore('complaint-form', [
            'pageTitle' => 'Nowe zgłoszenie reklamacyjne',
            'protocolNumber' => sprintf('%s/%s/%d', $store['prefix'], $receivedAt->format('Y'), $nextId),
            'receivedAt' => $receivedAt,
            'deadline' => $receivedAt->modify('+' . self::CONSIDERATION_DAYS . ' days'),
            'considerationDays' => self::CONSIDERATION_DAYS,
            'sources' => [
                'alp' => 'ALP (stacjonarnie)',
                'grom' => 'GROM (stadion)',
                'marta' => 'Marta',
                'damian' => 'Damian',
                'courier' => 'Kurier / D2D',
            ],
            'assortments' => [
                'football-boots' => 'Buty piłkarskie',
                'other-shoes' => 'Buty inne',
                'clothing' => 'Odzież',
                'balls' => 'Piłki meczowe / treningowe',
                'goalkeeper-gloves' => 'Rękawice bramkarskie',
                'accessories' => 'Akcesoria inne',
            ],
            'commonDamages' => [
                'sole-detached' => 'Rozklejenie podeszwy z cholewką',
                'stud-cracked' => 'Pęknięcie kołka/podeszwy',
                'heel-worn' => 'Przetarcie zapiętka',
                'seam-torn' => 'Rozprucie szwu w przedniej części',
            ],
            'claimTypes' => [
                'refund-cash' => 'Zwrot / wymiana (gotówka/karta)',
                'refund-transfer' => 'Zwrot (przelew na konto)',
                'repair' => 'Naprawa (rzeczoznawca)',
                'price-reduction' => 'Obniżenie ceny',
            ],
            'employees' => $this->repository->employees(),
        ], 'new');
    }

    /** Finalizacja reklamacji – wydanie towaru / rozliczenie z klientem. */
    public function finalize(int $id): void
    {
        $complaint = $this->repository->find($id);

        if ($complaint === null) {
            $this->renderNotFound();
            return;
        }

        $this->renderStore('complaint-finalize', [
            'pageTitle' => 'Finalizacja reklamacji ' . $complaint['number'],
            'complaint' => $complaint,
            'settlementOptions' => $this->repository->settlementOptions(),
            'employees' => $this->repository->employees(),
            'now' => new \DateTimeImmutable('now', new \DateTimeZone('Europe/Warsaw')),
        ], 'alp');
    }

    /** Podgląd formularza A4 do wydruku. */
    public function print(int $id): void
    {
        $complaint = $this->repository->find($id);

        if ($complaint === null) {
            $this->renderNotFound();
            return;
        }

        $this->render('complaint-print', [
            'pageTitle' => 'Wydruk zgłoszenia ' . $complaint['number'],
            'complaint' => $complaint,
            'store' => $this->repository->store(),
            'claimOptions' => ['Naprawa', 'Wymiana na nowy', 'Zwrot gotówki', 'Obniżenie ceny'],
        ], 'base');
    }

    /** Widok mobilny: lista reklamacji dla pracownika sklepu. */
    public function mobileIndex(): void
    {
        $this->render('mobile/complaints', [
            'pageTitle' => 'Lista reklamacji',
            'store' => $this->repository->store(),
            'complaints' => $this->repository->complaints(),
            'totalCount' => 142,
        ], 'base');
    }
}
