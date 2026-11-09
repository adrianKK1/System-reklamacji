<?php

declare(strict_types=1);

namespace App\Controller;

final class ComplaintController extends AppController
{
    private const CONSIDERATION_DAYS = 14;

    public function create(): void
    {
        $receivedAt = new \DateTimeImmutable('now', new \DateTimeZone('Europe/Warsaw'));
        $deadline = $receivedAt->modify('+' . self::CONSIDERATION_DAYS . ' days');

        // TODO: dane sklepu, pracowników i kolejny numer protokołu pobierać z bazy danych
        $store = [
            'prefix' => 'ALP',
            'name' => 'Sklep ALP',
            'code' => 'KRK-01',
            'city' => 'Kraków',
            'street' => 'Aleja Pokoju',
        ];
        $nextId = 105;

        $this->render('complaint-form', [
            'pageTitle' => 'Nowe zgłoszenie reklamacyjne',
            'store' => $store,
            'protocolNumber' => sprintf('%s/%s/%d', $store['prefix'], $receivedAt->format('Y'), $nextId),
            'receivedAt' => $receivedAt,
            'deadline' => $deadline,
            'considerationDays' => self::CONSIDERATION_DAYS,
            'todoCount' => 6,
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
            'employees' => [
                'Amelia Wiatrzyk',
                'Wiktoria Stankiewicz',
                'Kacper Świątek',
                'Adrian Kida',
            ],
        ]);
    }
}
