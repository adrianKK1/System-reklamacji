# Model danych (lab 7–11)

## Od wymagania do tabeli

Sklep ALP przyjmuje reklamację: zapisuje dane klienta, produktu i zakupu, usterkę oraz żądanie klienta.
Rzeczoznawca z GROM wydaje werdykt, a sklep na koniec rozlicza reklamację i wydaje towar.
Jedna reklamacja = jeden wiersz tabeli `complaints`.

| Kolumna | Typ PostgreSQL | Reguła | Znaczenie |
|---|---|---|---|
| id | BIGINT | PK, `GENERATED ALWAYS AS IDENTITY` | identyfikator; z niego i roku powstaje numer protokołu `ALP/2026/007` |
| source | VARCHAR(20) | NOT NULL | źródło zgłoszenia (ALP, GROM, kurier…) |
| customer_name | VARCHAR(100) | NOT NULL | imię i nazwisko klienta |
| customer_phone | VARCHAR(20) | NOT NULL | telefon (SMS o decyzji) |
| customer_email | VARCHAR(255) | NOT NULL | e-mail klienta |
| customer_address | VARCHAR(255) | NULL | adres do wysyłki |
| bank_account | VARCHAR(34) | NULL | konto do zwrotu przelewem |
| product_name | VARCHAR(100) | NULL | nazwa produktu |
| manufacturer | VARCHAR(100) | NULL | producent |
| manufacturer_code | VARCHAR(50) | NOT NULL | kod producenta |
| optima_code | VARCHAR(100) | NULL | kod towaru w Comarch Optima |
| size | VARCHAR(100) | NULL | rozmiar |
| assortment | VARCHAR(30) | NOT NULL | rodzaj asortymentu |
| price | NUMERIC(7,2) | NOT NULL, CHECK > 0 | cena z paragonu (NUMERIC — bez błędów zaokrągleń float) |
| receipt_number | VARCHAR(50) | NOT NULL | numer paragonu / faktury |
| purchase_date | DATE | NOT NULL | data zakupu |
| damages | TEXT[] | NOT NULL, domyślnie `{}` | usterki zaznaczone z listy |
| description | TEXT | NULL | opis usterki |
| claim_type | VARCHAR(30) | NOT NULL | żądanie klienta |
| employee | VARCHAR(100) | NOT NULL | pracownik przyjmujący |
| status | VARCHAR(20) | NOT NULL, CHECK, domyślnie `expert` | etap: `expert`, `repair`, `ready`, `pickup`, `closed` |
| verdict | VARCHAR(20) | NULL, CHECK | werdykt: `accepted`, `rejected`, `repair` (NULL = brak ekspertyzy) |
| settlement | VARCHAR(20) | NULL | sposób rozliczenia przy wydaniu towaru |
| created_at | TIMESTAMPTZ | NOT NULL, domyślnie teraz | moment przyjęcia (od niego liczymy 14 dni) |
| updated_at | TIMESTAMPTZ | NOT NULL, domyślnie teraz | ostatnia zmiana |

Konta stanowisk (lab 8) — tabela `users`, jedno konto na profil logowania:

| Kolumna | Typ PostgreSQL | Reguła | Znaczenie |
|---|---|---|---|
| id | BIGINT | PK, `GENERATED ALWAYS AS IDENTITY` | identyfikator |
| name | VARCHAR(100) | NOT NULL | nazwa stanowiska (np. „Sklep ALP”) |
| role | VARCHAR(20) | NOT NULL, UNIQUE, CHECK | profil logowania: `store`, `expert`, `admin` |
| password_hash | VARCHAR(255) | NOT NULL | hash z `password_hash()`, nigdy jawne hasło |
| created_at | TIMESTAMPTZ | NOT NULL, domyślnie teraz | utworzenie konta |
| is_blocked | BOOLEAN | NOT NULL, domyślnie `FALSE` | blokada logowania (lab 11) |

Wartości wyliczane (numer protokołu, termin 14 dni, liczba pozostałych dni) nie są przechowywane —
oblicza je model `App\Model\Complaint`, więc nie mogą się „rozjechać” z danymi.

## Diagram ERD

```text
┌──────────────────────────────────────────────┐
│                  COMPLAINTS                  │
├──────────────────────────────────────────────┤
│ PK id                BIGINT                  │
│    source            VARCHAR(20)   NOT NULL  │
│    customer_name     VARCHAR(100)  NOT NULL  │
│    customer_phone    VARCHAR(20)   NOT NULL  │
│    customer_email    VARCHAR(255)  NOT NULL  │
│    customer_address  VARCHAR(255)            │
│    bank_account      VARCHAR(34)             │
│    product_name      VARCHAR(100)            │
│    manufacturer      VARCHAR(100)            │
│    manufacturer_code VARCHAR(50)   NOT NULL  │
│    optima_code       VARCHAR(100)            │
│    size              VARCHAR(100)            │
│    assortment        VARCHAR(30)   NOT NULL  │
│    price             NUMERIC(7,2)  NOT NULL  │
│    receipt_number    VARCHAR(50)   NOT NULL  │
│    purchase_date     DATE          NOT NULL  │
│    damages           TEXT[]        NOT NULL  │
│    description       TEXT                    │
│    claim_type        VARCHAR(30)   NOT NULL  │
│    employee          VARCHAR(100)  NOT NULL  │
│    status            VARCHAR(20)   NOT NULL  │
│    verdict           VARCHAR(20)             │
│    settlement        VARCHAR(20)             │
│    created_at        TIMESTAMPTZ   NOT NULL  │
│    updated_at        TIMESTAMPTZ   NOT NULL  │
└──────────────────────────────────────────────┘

┌──────────────────────────────────────────────┐
│                    USERS                     │
├──────────────────────────────────────────────┤
│ PK id                BIGINT                  │
│    name              VARCHAR(100)  NOT NULL  │
│ UQ role              VARCHAR(20)   NOT NULL  │
│    password_hash     VARCHAR(255)  NOT NULL  │
│    created_at        TIMESTAMPTZ   NOT NULL  │
│    is_blocked        BOOLEAN       NOT NULL  │
└──────────────────────────────────────────────┘
```

Tabele nie są jeszcze powiązane — `complaints.employee` to tekst wpisany w formularzu.

## Co dalej

Na razie tabele są niezależne. W kolejnych labach dojdą relacje, np.:

- `users` 1 → N `complaints` (pracownik przyjmujący zamiast tekstu w `employee`),
- `stores` 1 → N `complaints` (ALP / GROM zamiast kolumny `source`),
- `complaint_damages` (N:M ze słownikiem usterek zamiast tablicy `damages`).

Nie dodajemy ich teraz, bo nie wynikają z bieżącego wymagania.
