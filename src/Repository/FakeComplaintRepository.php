<?php

declare(strict_types=1);

namespace App\Repository;

/**
 * Tymczasowe dane przykładowe odwzorowujące prototyp.
 * TODO: zastąpić repozytorium korzystającym z bazy PostgreSQL.
 */
final class FakeComplaintRepository
{
    public function store(): array
    {
        return [
            'prefix' => 'ALP',
            'name' => 'Sklep ALP',
            'code' => 'KRK-01',
            'city' => 'Kraków',
            'street' => 'Aleja Pokoju',
            'address' => 'Aleja Pokoju 44, 31-564 Kraków',
            'phone' => '12 345 67 89',
            'email' => 'krakow@r-gol.com',
            'openingHours' => [
                'Poniedziałek – Piątek' => '11:00 – 19:00',
                'Sobota' => '10:00 – 17:00',
                'Niedziela' => null,
            ],
        ];
    }

    public function warehouse(): array
    {
        return [
            'prefix' => 'GROM',
            'name' => 'Magazyn Gromadzka',
            'code' => 'KRK-02',
            'address' => 'Gromadzka 46, Kraków',
            'expert' => 'dr inż. Piotr Czarnecki',
        ];
    }

    public function employees(): array
    {
        return ['Amelia Wiatrzyk', 'Wiktoria Stankiewicz', 'Kacper Świątek', 'Adrian Kida'];
    }

    public function todoCount(): int
    {
        return 6;
    }

    /*
     * Słowniki formularza przyjęcia reklamacji. Korzystają z nich widok (lista opcji)
     * i walidator (biała lista dozwolonych wartości) — klucze to wartości pól formularza.
     */

    /** Źródło zgłoszenia (pole "source"). */
    public function complaintSources(): array
    {
        return [
            'alp' => 'ALP (stacjonarnie)',
            'grom' => 'GROM (stadion)',
            'marta' => 'Marta',
            'damian' => 'Damian',
            'courier' => 'Kurier / D2D',
        ];
    }

    /** Rodzaj asortymentu (pole "assortment"). */
    public function assortments(): array
    {
        return [
            'football-boots' => 'Buty piłkarskie',
            'other-shoes' => 'Buty inne',
            'clothing' => 'Odzież',
            'balls' => 'Piłki meczowe / treningowe',
            'goalkeeper-gloves' => 'Rękawice bramkarskie',
            'accessories' => 'Akcesoria inne',
        ];
    }

    /** Typowe uszkodzenia do szybkiego wyboru (pole "damages[]"). */
    public function commonDamages(): array
    {
        return [
            'sole-detached' => 'Rozklejenie podeszwy z cholewką',
            'stud-cracked' => 'Pęknięcie kołka/podeszwy',
            'heel-worn' => 'Przetarcie zapiętka',
            'seam-torn' => 'Rozprucie szwu w przedniej części',
        ];
    }

    /** Żądanie klienta (pole "claim_type"). */
    public function claimTypes(): array
    {
        return [
            'refund-cash' => 'Zwrot / wymiana (gotówka/karta)',
            'refund-transfer' => 'Zwrot (przelew na konto)',
            'repair' => 'Naprawa (rzeczoznawca)',
            'price-reduction' => 'Obniżenie ceny',
        ];
    }

    /** Okresy raportu (pole "period" w /reports). Pierwszy klucz = domyślny. */
    public function reportPeriods(): array
    {
        return [
            '2026-10' => 'Październik 2026',
            '2026-09' => 'Wrzesień 2026',
            'last-quarter' => 'Ostatni kwartał',
            'year' => 'Cały rok',
        ];
    }

    /** Dozwolone liczby wyników na stronę w rejestrze (pole "per_page"). */
    public function perPageOptions(): array
    {
        return [10, 25, 50];
    }

    /** Profile logowania do stanowiska. */
    public function loginProfiles(): array
    {
        return [
            'store' => [
                'name' => 'Sklep ALP',
                'badge' => 'Aktywny punkt',
                'description' => 'Aleja Pokoju 44 – przyjęcia zgłoszeń, protokoły reklamacyjne, zwrot środków i wydania.',
            ],
            'expert' => [
                'name' => 'Magazyn GROM',
                'badge' => 'Rzeczoznawca',
                'description' => 'Gromadzka 46 – weryfikacja techniczna wad fabrycznych korków, testy nacisku, opinie eksperckie.',
            ],
            'admin' => [
                'name' => 'Administrator',
                'badge' => 'Kierownik regionu',
                'description' => 'Zarządzanie rejestrami, eksport roszczeń do producentów (Nike, Adidas, Puma), audyt.',
            ],
        ];
    }

    public function verdicts(): array
    {
        return [
            'accepted' => ['label' => 'Zasadna (uznana)', 'hint' => 'Wada fabryczna materiału / zwrot środków'],
            'rejected' => ['label' => 'Odrzucona (niezasadna)', 'hint' => 'Uszkodzenie mechaniczne lub zła konserwacja'],
            'repair' => ['label' => 'Naprawa u szewca', 'hint' => 'Podklejenie / szycie technologiczne Kraków'],
        ];
    }

    public function settlementOptions(): array
    {
        return [
            'exchange' => ['label' => 'Wymiana na inny produkt (z dopłatą / zwrotem różnicy)', 'note' => 'Wymaga wystawienia dokumentu wymiany/korekty w Comarch Optima na stanowisku POS.'],
            'cash' => ['label' => 'Zwrot gotówki z kasy (KP / zwrot detaliczny)', 'note' => null],
            'card' => ['label' => 'Zwrot na kartę płatniczą (terminal POS)', 'note' => 'Terminal KRK-01-T1'],
            'repaired' => ['label' => 'Wydano po naprawie szewskiej (bez korekty kwotowej)', 'note' => 'Protokół szewski'],
            'rejected' => ['label' => 'Wydano odrzucone buty klientowi (odbiór opinii)', 'note' => 'Odrzucona'],
        ];
    }

    /**
     * Wszystkie reklamacje, kluczem jest numeryczne ID z numeru protokołu.
     */
    public function complaints(): array
    {
        return [
            105 => $this->complaint(105, 'ALP', '2026-10-12 14:32', 'Kasa 2', 'KRK/ALP/REC-8841', 2,
                ['Marek Kowalczyk', '+48 501 234 567', 'marek.kowalczyk@email.pl', 'brak (odbiór osobisty w salonie)', null],
                ['Adidas Copa Pure II Elite FG', 'Adidas', 'GZ5001', 'GZ5001/43', '43 1/3 EU (9.5 US)', 499.99, 'PA/2026/10/08412', '2026-10-12'],
                'Pęknięcie i rozklejenie podeszwy na łączeniu czuba buta prawego po rozegraniu dwóch spotkań na naturalnej trawie.',
                'Rozklejenie podeszwy', 'Wymiana na nowy',
                'ready', 'accepted', 'Wysłano 24.10 – doręczono (SMS)', 'Kamil Nowak'),
            104 => $this->complaint(104, 'ALP', '2026-10-14 11:05', 'Kasa 1', 'KRK/ALP/REC-8839', 4,
                ['Jan Kowalski', '+48 502 112 334', 'jan.kowalski@email.pl', 'brak', null],
                ['Nike Mercurial Vapor 15 Elite FG', 'Nike', 'DJ2837-001', 'TOW/NIKE/MERC/VAP15', '44 EU', 849.99, 'PA/2026/03/01492', '2026-03-14'],
                'Rozwarstwienie podeszwy FG w okolicy przednich kołków.',
                'Rozwarstwienie podeszwy', 'Wymiana na nowy',
                'ready', 'accepted', 'Wysłano 23.10 – e-mail dostarczony', 'Kacper Świątek'),
            103 => $this->complaint(103, 'ALP', '2026-10-16 17:48', 'Kasa 1', 'KRK/ALP/REC-8835', 6,
                ['Tomasz Zieliński', '+48 601 445 221', 'tomasz.zielinski@email.pl', 'brak', null],
                ['Adidas Predator Accuracy.1 FG', 'Adidas', 'GW4578', 'TOW/ADI/PRED/ACC1', '42 EU', 649.99, 'PA/2026/09/05530', '2026-09-02'],
                'Weryfikacja odklejenia podeszwy.',
                'Odklejenie podeszwy', 'Zwrot (przelew na konto)',
                'expert', null, 'Oczekuje na ekspertyzę', 'Amelia Wiatrzyk'),
            102 => $this->complaint(102, 'ALP', '2026-10-09 10:15', 'Kasa 2', 'KRK/ALP/REC-8822', 1,
                ['Michał Wiśniewski', '+48 609 876 543', 'michal.wisniewski@email.pl', 'brak', null],
                ['Puma Ultra Ultimate FG', 'Puma', '107744', 'TOW/PUMA/ULTRA/ULT', '44 EU', 699.99, 'PA/2026/08/04120', '2026-08-20'],
                'Rozcięcie mechaniczne cholewki (gra na orliku).',
                'Rozcięcie mechaniczne', 'Zwrot / wymiana (gotówka/karta)',
                'pickup', 'rejected', 'Wysłano 22.10 – odczytano przez klienta', 'Wiktoria Stankiewicz'),
            101 => $this->complaint(101, 'ALP', '2026-10-18 12:20', 'Kasa 1', 'KRK/ALP/REC-8815', 8,
                ['Jakub Mazur', '+48 515 990 881', 'jakub.mazur@email.pl', 'brak', null],
                ['Mizuno Morelia Neo IV Beta MIJ', 'Mizuno', 'P1GA2340', 'TOW/MIZ/MOR/NEO4', '43 EU', 1199.99, 'PA/2026/07/02210', '2026-07-11'],
                'Mikropęknięcie szwu noska.',
                'Mikropęknięcie szwu', 'Naprawa (rzeczoznawca)',
                'repair', 'repair', 'Wysłano 25.10 – potwierdzono odbiór', 'Adrian Kida'),
            92 => $this->complaint(92, 'ALP', '2026-10-13 11:20', 'Kasa 1', 'KRK/ALP/REC-8790', 1,
                ['Tomasz Kot', '+48 602 114 992', 'tomasz.kot@email.pl', 'brak', null],
                ['Nike Phantom GX Academy DF FG/MG', 'Nike', 'DD9473-001', 'TOW/NIKE/PHAN/GXA', '44 EU (10 US / 28 cm)', 379.99, 'PA/2026/08/04112', '2026-08-12'],
                'Rozklejenie czubka prawego buta oraz pęknięcie płytki podeszwy w okolicy przedniego kołka przy zgięciu stopy podczas normalnego użytkowania na meczu.',
                'Pęknięcie podeszwy i odklejenie czuba', 'Zwrot / wymiana',
                'expert', null, 'Oczekuje na ekspertyzę', 'Kacper Świątek'),
        ];
    }

    public function find(int $id): ?array
    {
        return $this->complaints()[$id] ?? null;
    }

    public function findByStatus(string $status): array
    {
        return array_filter($this->complaints(), static fn (array $c): bool => $c['status'] === $status);
    }

    public function listSummary(): array
    {
        return [
            ['label' => 'Wszystkie aktywne', 'value' => 27, 'note' => null, 'tone' => null],
            ['label' => 'Pilne (< 48h SLA)', 'value' => 3, 'note' => 'Wymaga akcji', 'tone' => 'danger'],
            ['label' => 'Gotowe do odbioru', 'value' => 5, 'note' => 'Półka wydań', 'tone' => 'success'],
            ['label' => 'Wysłane do GROM', 'value' => 12, 'note' => null, 'tone' => null],
        ];
    }

    public function listFilters(): array
    {
        return [
            'all' => ['label' => 'Wszystkie', 'count' => 18],
            'expert' => ['label' => 'W trakcie u rzeczoznawcy', 'count' => 6],
            'repair' => ['label' => 'U szewca', 'count' => 2],
            'notify' => ['label' => 'Do powiadomienia', 'count' => 4],
            'pickup' => ['label' => 'Oczekuje na odbiór klienta', 'count' => 5],
        ];
    }

    public function todaySummary(): array
    {
        return [
            ['label' => 'Pilne terminy (< 48h)', 'value' => 2, 'unit' => 'zgłoszenia', 'note' => 'Termin mija jutro o 23:59 (UOKiK)', 'tone' => 'danger'],
            ['label' => 'Nowe z Gromadzkiej', 'value' => 4, 'unit' => 'pary w koszu', 'note' => 'Dostarczone o 09:15 kurierem', 'tone' => 'success'],
            ['label' => 'Do wydania w salonie', 'value' => 3, 'unit' => 'zgłoszenia', 'note' => 'Regał A-04 i zaplecze ALP', 'tone' => null],
        ];
    }

    /** Zgłoszenia wrócone dziś z magazynu – do powiadomienia klienta. */
    public function returnedToday(): array
    {
        return [
            ['number' => 'ALP/2026/098', 'receivedAt' => '24.05 09:15', 'customer' => 'Adam Nowak', 'phone' => '501 234 567',
                'product' => 'Puma Future 7 Ultimate FG/AG (r. 44)', 'damage' => 'Pęknięcie cholewki Fuzionfit',
                'verdict' => 'Zasadna – wada fabryczna', 'verdictTone' => 'success', 'settlement' => 'Zwrot przelewem: 899,00 PLN',
                'task' => 'Wyślij maila do księgowej + SMS/mail do klienta.', 'action' => 'Oznacz: wysłano powiadomienie'],
            ['number' => 'ALP/2026/099', 'receivedAt' => '24.05 09:15', 'customer' => 'Michał Wiśniewski', 'phone' => '609 876 543',
                'product' => 'Adidas Predator Elite LL FG (r. 42)', 'damage' => 'Rozcięcie mechaniczne (gra na orliku)',
                'verdict' => 'Odrzucona – uszkodzenie mech.', 'verdictTone' => 'danger', 'settlement' => 'W sklepie (kosz A-04)',
                'task' => 'Wyślij SMS z zaproszeniem po odbiór butów z odmownym protokołem rzeczoznawcy.', 'action' => 'Oznacz: wysłano powiadomienie'],
            ['number' => 'ALP/2026/102', 'receivedAt' => '24.05 09:15', 'customer' => 'Kacper Bąk', 'phone' => '792 334 112',
                'product' => 'Nike Phantom GX 2 Pro (r. 43)', 'damage' => 'Rozwarstwienie podeszwy FG',
                'verdict' => 'Zasadna – wymiana na nową parę', 'verdictTone' => 'success', 'settlement' => 'Wydanie nowej pary',
                'task' => 'Ściągnij ze stanu sklepu ALP lub zamów parę z magazynu centralnego. Stan w ALP: 1 para (półka B-12).', 'action' => 'Oznacz: przygotowano parę'],
            ['number' => 'ALP/2026/104', 'receivedAt' => '24.05 09:15', 'customer' => 'Jakub Mazur', 'phone' => '515 990 881',
                'product' => 'Mizuno Morelia Neo IV Beta MIJ', 'damage' => 'Mikropęknięcie szwu noska',
                'verdict' => 'Zasadna – naprawa serwisowa', 'verdictTone' => null, 'settlement' => 'W sklepie (gotowe)',
                'task' => 'Gotowe do odbioru po skutecznej naprawie fabrycznej.', 'action' => 'Oznacz: wysłano powiadomienie'],
        ];
    }

    public function smsTasks(): array
    {
        return [
            ['number' => 'ALP/2026/099', 'verdict' => 'Zasadna', 'product' => 'Adidas Predator Elite', 'location' => 'Odbiór w sklepie · Półka A2 (zaplecze)',
                'customer' => 'Michał Wiśniewski', 'phone' => '609 876 543',
                'message' => 'Dzień dobry! Zgłoszenie ALP-2026-099 (Adidas Predator) zostało rozpatrzone pozytywnie. Nowa para czeka na odbiór w salonie R-GOL Kraków.'],
            ['number' => 'ALP/2026/100', 'verdict' => 'Odrzucona', 'product' => 'Nike Mercurial Superfly 9', 'location' => 'Ekspertyza: uszkodzenie mech. · Do odbioru',
                'customer' => 'Kamil Stoch', 'phone' => '512 333 444',
                'message' => 'Dzień dobry, reklamacja ALP-2026-100 w R-GOL Kraków została rozpatrzona (odrzut rzeczoznawcy). Zapraszamy po odbiór obuwia i opinii.'],
            ['number' => 'ALP/2026/105', 'verdict' => 'Zasadna', 'product' => 'Adidas Copa Pure II Elite FG', 'location' => 'Wymiana na nowy egzemplarz · Regał R3',
                'customer' => 'Marek Kowalczyk', 'phone' => '501 234 567',
                'message' => 'Dzień dobry! Decyzja ALP-2026-105: wymiana butów Adidas Copa Pure uznana. Nowa para czeka w salonie.'],
            ['number' => 'ALP/2026/102', 'verdict' => 'Zasadna', 'product' => 'Puma Ultra Ultimate', 'location' => 'Zwrot środków w kasie lub bon · Gotowe',
                'customer' => 'Piotr Nowak', 'phone' => '698 112 233',
                'message' => 'Dzień dobry! Reklamacja ALP-2026-102 (Puma Ultra) została uznana. Zapraszamy do kasy salonu R-GOL po zwrot środków.'],
        ];
    }

    public function reportKpis(): array
    {
        return [
            ['label' => 'Przyjęte zgłoszenia', 'value' => '142', 'note' => '+18% vs wrzesień 2026', 'tone' => null],
            ['label' => 'Odsetek zasadnych (uznane)', 'value' => '64%', 'note' => '91 uznanych / 51 odrzuconych', 'tone' => 'success'],
            ['label' => 'Główna marka w zgłoszeniach', 'value' => 'Nike 58%', 'note' => '82 pary zgłoszone w październiku', 'tone' => null],
        ];
    }

    public function topModels(): array
    {
        return [
            ['name' => 'Nike Mercurial Vapor 15', 'count' => 46, 'percent' => 32],
            ['name' => 'Adidas Predator Accuracy / Elite', 'count' => 31, 'percent' => 22],
            ['name' => 'Puma Ultra Ultimate', 'count' => 24, 'percent' => 17],
            ['name' => 'Nike Phantom GX', 'count' => 21, 'percent' => 15],
            ['name' => 'Pozostałe modele (Mizuno, New Balance itp.)', 'count' => 20, 'percent' => 14],
        ];
    }

    public function complaintsByEmployee(): array
    {
        return [
            ['name' => 'Amelia Wiatrzyk', 'count' => 98, 'percent' => 69.0],
            ['name' => 'Kacper Świątek', 'count' => 21, 'percent' => 14.8],
            ['name' => 'Wiktoria Stankiewicz', 'count' => 10, 'percent' => 7.0],
            ['name' => 'Adrian Kida', 'count' => 8, 'percent' => 5.6],
            ['name' => 'Pozostali pracownicy / kasa', 'count' => 5, 'percent' => 3.5],
        ];
    }

    public function shipments(): array
    {
        return [
            ['receivedAt' => '2026-10-25 16:30', 'customer' => 'Marcin Lewandowski', 'order' => 'WWW/2026/10/8920', 'employee' => 'Amelia Wiatrzyk', 'content' => 'Zwrot 14 dni – buty r. 43', 'status' => 'Wysłano kurierem DPD', 'statusTone' => 'success'],
            ['receivedAt' => '2026-10-26 11:15', 'customer' => 'Piotr Zieliński', 'order' => 'WWW/2026/10/8944', 'employee' => 'Kacper Świątek', 'content' => 'Reklamacja online – rękawice bramkarskie', 'status' => 'Oczekuje na kuriera', 'statusTone' => 'warning'],
            ['receivedAt' => '2026-10-26 14:00', 'customer' => 'Jakub Błaszczykowski', 'order' => 'WWW/2026/10/8951', 'employee' => 'Amelia Wiatrzyk', 'content' => 'Wymiana rozmiaru – koszulka termiczna', 'status' => 'Oczekuje na kuriera', 'statusTone' => 'warning'],
            ['receivedAt' => '2026-10-24 18:20', 'customer' => 'Bartosz Kapustka', 'order' => 'WWW/2026/10/8895', 'employee' => 'Adrian Kida', 'content' => 'Zwrot www – spodenki meczowe', 'status' => 'Wysłano kurierem DPD', 'statusTone' => 'success'],
        ];
    }

    public function expertKpis(): array
    {
        return [
            ['label' => 'Pilne do rozpatrzenia dziś', 'value' => 2, 'note' => 'Przekazanie kurierowi do ALP < 12:00', 'tone' => 'danger'],
            ['label' => 'W kolejce (Gromadzka)', 'value' => 9, 'note' => 'Średni czas analizy: 1,4 dnia', 'tone' => 'success'],
            ['label' => 'U szewca (w naprawie)', 'value' => 4, 'note' => 'Grzegórzki Hub – klejenie / szycie', 'tone' => null],
            ['label' => 'Zwrócone do ALP dziś', 'value' => 6, 'note' => 'Przekazano z orzeczeniem eksperta', 'tone' => 'success'],
        ];
    }

    public function expertQueue(): array
    {
        return [
            ['number' => 'ALP/2026/093', 'source' => 'ALP', 'receivedAt' => '2026-10-14 14:05', 'daysLeft' => 2, 'customer' => 'Mateusz Klich', 'phone' => '+48 501 992 311', 'product' => 'Puma Future Ultimate FG/AG', 'sku' => '107355 / Rozm. 42.5 EU', 'damage' => 'Rozprucie szwu zapiętka'],
            ['number' => 'ALP/2026/094', 'source' => 'ALP', 'receivedAt' => '2026-10-16 16:40', 'daysLeft' => 4, 'customer' => 'Michał Róg', 'phone' => '+48 503 221 004', 'product' => 'Adidas Predator Elite LL', 'sku' => 'IG5422 / Rozm. 44 EU', 'damage' => 'Pęknięcie strefy Strikeskin'],
            ['number' => 'ALP/2026/097', 'source' => 'ALP', 'receivedAt' => '2026-10-18 10:15', 'daysLeft' => 6, 'customer' => 'Kamil Bednarz', 'phone' => '+48 600 771 229', 'product' => 'Mizuno Morelia Neo IV Beta MIJ', 'sku' => 'P1GA2340 / Rozm. 43 EU', 'damage' => 'Odklejenie czubka'],
            ['number' => 'GROM/2026/041', 'source' => 'E-COM', 'receivedAt' => '2026-10-19 09:50', 'daysLeft' => 7, 'customer' => 'Dawid Zając', 'phone' => '+48 692 331 445', 'product' => 'Nike Premier III FG', 'sku' => 'AT5889 / Rozm. 42 EU', 'damage' => 'Pęknięcie skórzanej cholewki'],
        ];
    }

    /** Etapy reklamacji widoczne dla klienta (status online). */
    public function timeline(int $id): array
    {
        return [
            ['label' => 'Przyjęto w salonie R-GOL', 'details' => 'Kraków – Aleja Pokoju 44', 'date' => '2026-10-26 11:15', 'done' => true],
            ['label' => 'Ekspertyza rzeczoznawcy', 'details' => 'Ocena techniczna wady cholewki zakończona', 'date' => '2026-10-26 14:30', 'done' => true],
            ['label' => 'Reklamacja: zasadna', 'details' => 'Gotowe do odbioru', 'date' => null, 'done' => true, 'current' => true],
            ['label' => 'Odebrano i rozliczono', 'details' => 'Wymaga osobistego okazania dokumentu tożsamości lub kodu SMS', 'date' => null, 'done' => false],
        ];
    }

    private function complaint(
        int $id,
        string $prefix,
        string $receivedAt,
        string $register,
        string $receiptRef,
        int $daysLeft,
        array $customer,
        array $product,
        string $damage,
        string $damageShort,
        string $claimType,
        string $status,
        ?string $verdict,
        string $notification,
        string $employee,
    ): array {
        $received = new \DateTimeImmutable($receivedAt);

        return [
            'id' => $id,
            'number' => sprintf('%s/%s/%03d', $prefix, $received->format('Y'), $id),
            'receivedAt' => $received,
            'deadline' => $received->modify('+14 days'),
            'daysLeft' => $daysLeft,
            'register' => $register,
            'receiptRef' => $receiptRef,
            'customer' => array_combine(['name', 'phone', 'email', 'address', 'bankAccount'], $customer),
            'product' => array_combine(['name', 'brand', 'code', 'optimaCode', 'size', 'price', 'receipt', 'purchaseDate'], $product),
            'damage' => $damage,
            'damageShort' => $damageShort,
            'claimType' => $claimType,
            'status' => $status,
            'statusLabel' => self::STATUS_LABELS[$status],
            'verdict' => $verdict,
            'verdictLabel' => $verdict === null ? 'W trakcie (GROM)' : self::VERDICT_LABELS[$verdict],
            'notification' => $notification,
            'employee' => $employee,
        ];
    }

    private const STATUS_LABELS = [
        'expert' => 'U rzeczoznawcy',
        'repair' => 'Gotowe po naprawie',
        'ready' => 'Gotowe do wydania',
        'pickup' => 'Oczekuje na odbiór (odrzucona)',
        'closed' => 'Zakończona',
    ];

    private const VERDICT_LABELS = [
        'accepted' => 'Zasadna',
        'rejected' => 'Odrzucona',
        'repair' => 'Szewc (naprawa)',
    ];
}
