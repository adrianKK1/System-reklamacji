# System Reklamacji

Celem tego projektu jest utworzenie systemu obsługi reklamacji, który ma zostać wykorzystany do innowacyjnego działania takiego systemu w sklepie R-GOL.

## Funkcje

### Widoki webowe

| Metoda | Adres | Widok / akcja |
|---|---|---|
| GET | `/login` | Logowanie do stanowiska (sklep / rzeczoznawca / administrator) |
| POST | `/login` | Sprawdzenie hasła i przekierowanie wg roli |
| GET | `/` | Co dziś do zrobienia – pilne terminy i powiadomienia klientów |
| POST | `/complaints/notify` | Oznaczenie zadania „wrócone z magazynu” jako wykonanego |
| GET | `/complaints` | Rejestr reklamacji ALP / GROM z filtrami (`q`, `from`, `to`, `per_page`, `filter`, `source`) |
| GET | `/complaints/new` | Formularz przyjęcia nowej reklamacji |
| POST | `/complaints` | Przyjęcie reklamacji (walidacja, 303 → lista lub wydruk) |
| GET | `/complaints/{id}/finalize` | Finalizacja reklamacji – rozliczenie i wydanie towaru |
| POST | `/complaints/{id}/finalize` | Zapis rozliczenia (303 → lista) |
| GET | `/complaints/{id}/print` | Podgląd protokołu A4 do wydruku |
| GET | `/reports` | Statystyki i raporty (`period`) |
| GET | `/shipments` | Paczki e-commerce do centrali |
| POST | `/shipments` | Rejestracja paczki do centrali |
| GET | `/expert` | Panel rzeczoznawcy – magazyn Gromadzka |
| POST | `/expert/{id}/verdict` | Zapis werdyktu rzeczoznawcy |

### Widoki mobilne

| Metoda | Adres | Widok / akcja |
|---|---|---|
| GET | `/m/complaints` | Lista reklamacji dla pracownika sklepu |
| GET | `/m/sms` | Telefon sklepowy – powiadomienia SMS do wysłania |
| POST | `/m/sms` | Oznaczenie SMS jako wysłanego |
| GET | `/m/expert/{id}` | Szybka ocena reklamacji przez rzeczoznawcę |
| POST | `/m/expert/{id}` | Zapis oceny z telefonu |
| GET | `/status/{id}` | Status reklamacji dla klienta (z kodu QR) |
| GET | `/status/{id}/decision` | Szczegóły decyzji i instrukcja odbioru dla klienta |

## Tech stack

| Warstwa | Technologie |
|---|---|
| Backend | PHP 8.3 (bez frameworka, autoload PSR-4 przez Composer), Xdebug |
| Serwer HTTP | Nginx |
| Baza danych | PostgreSQL 17 (przygotowana pod lab 7, aplikacja jeszcze z niej nie korzysta) |
| Narzędzia | pgAdmin (http://localhost:5050), Mailpit (http://localhost:8025) |
| AI (opcjonalnie) | Ollama — profil `ai` |
| Konteneryzacja | Docker Compose |

## Szybki start

```bash
git clone https://github.com/adrianKK1/System-reklamacji.git
cd System-reklamacji
cp .env.example .env        # opcjonalnie — bez .env compose użyje tych samych wartości domyślnych
docker compose up --build -d
docker compose exec php composer install
docker compose ps           # usługa db powinna mieć status "healthy"
```

Aplikacja: http://localhost:8080

- Dane bazy są trzymane w wolumenie `pg-data` (przetrwają `docker compose down`; `down -v` je usuwa).
- Skrypty z `docker/db/init/` PostgreSQL wykonuje tylko przy pierwszym starcie, na pustym wolumenie.
- Kontener `php` dostaje dane dostępowe do bazy w zmiennych `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`.
- Ollama (lokalny model AI, wymaga karty NVIDIA) nie startuje domyślnie: `docker compose --profile ai up -d`.

### Debugowanie (Xdebug)

Xdebug jest zainstalowany w obrazie `php` w trybie `debug` z `start_with_request=trigger` — uruchamia się tylko,
gdy żądanie ma ciasteczko lub parametr `XDEBUG_TRIGGER` (np. rozszerzenie przeglądarki „Xdebug helper”).
IDE nasłuchuje na porcie `9003`; mapowanie ścieżek: katalog projektu → `/app`.

## Formularze i walidacja

Każdy formularz wysyłany metodą POST działa według wzorca **Post/Redirect/Get**:

1. Kontroler zbiera dane z `$_POST` przez `postString()` / `postArray()` (tylko stringi, przycięte `trim()`).
2. Walidator z `src/Validator/` zwraca tablicę `pole => komunikat`. Wartości pól wyboru są sprawdzane białą listą
   kluczy z repozytorium — nie ufamy temu, co przysłała przeglądarka.
3. **Błędy** → `422` i ten sam formularz z podsumowaniem błędów (`role="alert"`), komunikatami przy polach
   (`aria-invalid`, `aria-describedby`) i przywróconymi wartościami.
4. **Sukces** → przekierowanie `303 See Other` i baner `role="status"` na stronie docelowej
   (odświeżenie strony nie wysyła formularza ponownie). Zapis do bazy dojdzie w labie 7.

Walidacja po stronie serwera działa także przy wyłączonym JavaScripcie; atrybuty HTML (`required`, `pattern`) są tylko wygodą.

| Endpoint | Walidator | Sukces | Błąd |
|---|---|---|---|
| `POST /complaints` | `ComplaintValidator` | `303` → `/complaints?created=…` lub `/complaints/{id}/print` | `422` |
| `POST /complaints/{id}/finalize` | `SettlementValidator` | `303` → `/complaints?finalized={id}` | `422`, `404` |
| `POST /expert/{id}/verdict` | `VerdictValidator` | `303` → `/expert?verdict={id}` | `422`, `404` |
| `POST /m/expert/{id}` | `VerdictValidator` (wersja mobilna) | `303` → `/m/expert/{id}?saved=1` | `422`, `404` |
| `POST /shipments` | `ShipmentValidator` | `303` → `/shipments?created=1` | `422` |
| `POST /m/sms` | `TaskNumberValidator` | `303` → `/m/sms?tab=sent&marked=…` | `400` |
| `POST /complaints/notify` | `TaskNumberValidator` | `303` → `/?notified=…` | `400` |
| `POST /login` | `SecurityController` | `302` → panel wg roli | `400`, `401` |

### Kody odpowiedzi HTTP

| Kod | Kiedy |
|---|---|
| `200` | Zwykłe wyświetlenie strony |
| `303` | Po udanym POST (PRG) |
| `400` | Złe lub brakujące dane żądania (np. ukryte pole spoza listy) |
| `401` | Błędne hasło przy logowaniu |
| `404` | Nieistniejąca trasa lub zasób (np. `/complaints/999/finalize`) |
| `422` | Błędy walidacji formularza |
| `500` | Nieobsłużony wyjątek — przyjazna strona błędu, szczegóły tylko w `docker compose logs php` |

Filtry GET (rejestr, raporty) są walidowane po cichu: niepoprawna wartość jest ignorowana i zastępowana domyślną, nigdy nie kończy się błędem 500.

## Testy (Postman)

Kolekcje (Postman → **Import** → wskaż plik → **Run collection**):

- [`docs/postman/logowanie.postman_collection.json`](docs/postman/logowanie.postman_collection.json) — `POST /login`,
- [`docs/postman/formularze.postman_collection.json`](docs/postman/formularze.postman_collection.json) — `POST /complaints`
  (poprawne dane → `303`, brak pól / zły e-mail / zły telefon / przelew bez konta → `422`, escapowanie XSS),
  finalizacja (`303` / `422` / `404`) i werdykt rzeczoznawcy (`422`).

### Logowanie

Formularz `POST /login` przyjmuje pola `profile` i `password` (Body: `x-www-form-urlencoded` lub `form-data`).
Konta demo: `store` / `sklep123`, `expert` / `grom123`, `admin` / `admin123`.

| Przypadek | Odpowiedź |
|---|---|
| Poprawne dane | `302` → `/complaints`, `/expert` lub `/reports` (wg roli) |
| Błędne hasło | `401` + komunikat w formularzu |
| Brak pól / nieznany profil | `400` + komunikat w formularzu |

## Struktura projektu

| Katalog | Zawartość |
|---|---|
| `public/index.php` | Front controller – definicje tras |
| `public/views/` | Szablony widoków (`.html.php`) |
| `public/views/layouts/` | Wspólne układy: `store` (panel sklepu), `expert` (panel GROM), `base` |
| `public/views/mobile/` | Szablony widoków mobilnych |
| `src/Routing.php` | Router (`App\Routing`) |
| `src/controllers/` | Kontrolery (`App\Controller`) |
| `src/Entity/` | Encje (`App\Entity`), np. `User` |
| `src/models/` | Modele danych (`App\Model`), np. `Complaint` — bez SQL i PDO |
| `src/repositories/` | Dostęp do danych (`App\Repository`): repozytoria PDO i dane przykładowe `Fake*` |
| `src/Validator/` | Walidatory formularzy (`App\Validator`) |
| `public/views/partials/` | Wspólne fragmenty widoków (motyw, podsumowanie błędów formularza) |
| `docs/postman/` | Kolekcje Postmana do testów endpointów |
| `docker/` | Pliki Dockerfile i konfiguracja Nginx / PostgreSQL (`docker/db/init/` — skrypty SQL) |
| `.env.example` | Wzór pliku `.env` ze wszystkimi zmiennymi |

## Zasady developmentu

- Branch dla każdej funkcji.
- Małe, logiczne commity.
- Sekrety wyłącznie w .env.

## Autorzy

- Adrian Kida