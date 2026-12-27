# System Reklamacji

Celem tego projektu jest utworzenie systemu obsługi reklamacji, który ma zostać wykorzystany do innowacyjnego działania takiego systemu w sklepie R-GOL.

## Funkcje

### Widoki webowe

| Metoda | Adres | Widok / akcja |
|---|---|---|
| GET | `/login` | Logowanie do stanowiska (sklep / rzeczoznawca / administrator) |
| POST | `/login` | Sprawdzenie hasła, utworzenie sesji i przekierowanie wg roli |
| POST | `/logout` | Wylogowanie (koniec sesji) |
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
| GET | `/admin/users` | Konta stanowisk – blokada i usuwanie (administrator) |

### API (JSON, lab 11)

| Metoda | Adres | Sukces | Błędy (`{"error": "…"}`) |
|---|---|---|---|
| GET | `/api/users` | `200`, `{"data": [{"id", "name", "role", "isBlocked"}]}` | `403` |
| PATCH | `/api/users/{id}/block` (body `{"isBlocked": true}`) | `200`, `{"data": {"id", "isBlocked"}}` | `400` zły JSON, `403`, `404`, `422` zły typ pola / własne konto |
| DELETE | `/api/users/{id}` | `204` bez treści | `403`, `404`, `422` własne konto |

- Wszystkie endpointy wymagają sesji administratora; PATCH i DELETE także nagłówka `X-CSRF-Token`.
- Widok `/admin/users` to szkielet; listę pobiera i zmienia `public/js/users.js` (`fetch()`), dopiero po odpowiedzi serwera.
- Blokada działa przy logowaniu (`403`). Otwarta już sesja zablokowanego lub usuniętego konta działa do wylogowania.
- Usunięte konto przywraca się skryptem SQL: `INSERT` z odpowiednim wierszem z `database/02-create-users.sql`.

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
| Baza danych | PostgreSQL 17, PDO (`pdo_pgsql`, natywne prepared statements) |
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

# tylko raz, po kolei (na istniejącej bazie uruchom tylko brakujące skrypty):
docker compose exec -T db sh -c 'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB"' < database/01-create-complaints.sql
docker compose exec -T db sh -c 'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB"' < database/02-create-users.sql
docker compose exec -T db sh -c 'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB"' < database/03-add-users-is-blocked.sql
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

## Baza danych (PostgreSQL)

Reklamacje są zapisywane w tabeli `complaints`, konta stanowisk w `users`. Model danych i diagram ERD: [docs/erd.md](docs/erd.md),
skrypty: [database/01-create-complaints.sql](database/01-create-complaints.sql), [database/02-create-users.sql](database/02-create-users.sql),
[database/03-add-users-is-blocked.sql](database/03-add-users-is-blocked.sql).

```text
przeglądarka → public/index.php → Routing → ComplaintController / ExpertController
  → ComplaintRepository (SQL) → PDO → PostgreSQL
  → wiersz (tablica) → model Complaint → kontroler → widok
```

| Element | Plik | Odpowiedzialność |
|---|---|---|
| Konfiguracja | `config.php` | stałe `DB_*` ze zmiennych środowiskowych kontenera (domyślne wartości z compose) |
| Połączenie | `src/Database.php` | `connect()` → PDO (`ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `EMULATE_PREPARES = false`); błąd → ogólny `RuntimeException`, szczegóły tylko w logu |
| Model | `src/models/Complaint.php` | dane reklamacji, numer protokołu `ALP/2026/001` (z id), termin 14 dni, przejścia statusów |
| Repozytorium | `src/repositories/ComplaintRepository.php` | cały SQL: `findAll`, `find`, `findByStatus`, `nextId`, `save` (`INSERT … RETURNING`), `update`, `delete` |
| Model | `src/models/User.php` | konto stanowiska: id, nazwa, rola (walidowana w konstruktorze), hash hasła, blokada |
| Repozytorium | `src/repositories/UserRepository.php` | `findByRole` (logowanie; `UserRepositoryInterface`), `findAllForAdmin`, `setBlocked`, `delete` (API) |

Mapowanie wiersz → obiekt (lab 8): `PDO::FETCH_ASSOC` + ręczne `mapRowToComplaint()` / `mapRowToUser()`.
Nie używamy `FETCH_CLASS`, bo omija konstruktor (w nim model sprawdza dane) i wymaga nazw pól równych nazwom kolumn.

Przebieg reklamacji (kolumna `status`, pilnowana przez `CHECK` w bazie):

```text
POST /complaints → expert ──werdykt (POST /expert/{id}/verdict lub /m/expert/{id})──┬→ ready  (zasadna)
                                                                                     ├→ pickup (odrzucona)
                                                                                     └→ repair (szewc)
ready / pickup / repair ──POST /complaints/{id}/finalize──→ closed
```

Na bazie działają: przyjęcie reklamacji, rejestr `/complaints`, wydruk, finalizacja i werdykt rzeczoznawcy.
Pozostałe ekrany (dashboard, raporty, paczki, widoki mobilne poza `/m/expert/{id}`, status klienta) oraz słowniki
formularzy nadal korzystają z `FakeComplaintRepository` — zostaną przeniesione w kolejnych labach.

Przydatne polecenia (dane logowania biorą się ze zmiennych kontenera, więc działają z każdym `.env`):

```bash
# struktura tabeli i dane
docker compose exec db sh -c 'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB" -c "\d complaints"'
docker compose exec db sh -c 'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB" -c "SELECT id, customer_name, status, verdict FROM complaints ORDER BY id"'
# niedozwolony status jest odrzucany przez bazę (complaints_status_check)
docker compose exec db sh -c 'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB" -c "UPDATE complaints SET status = '"'"'lost'"'"' WHERE id = 1"'
```

Uwaga: po `docker compose restart php` zrestartuj też `server` (albo użyj `docker compose up -d`) — Nginx
zapamiętuje adres IP kontenera `php` przy starcie i bez tego zwraca `502 Bad Gateway`.

## Formularze i walidacja

Każdy formularz wysyłany metodą POST działa według wzorca **Post/Redirect/Get**:

1. Kontroler zbiera dane z `$_POST` przez `postString()` / `postArray()` (tylko stringi, przycięte `trim()`).
2. Walidator z `src/Validator/` zwraca tablicę `pole => komunikat`. Wartości pól wyboru są sprawdzane białą listą
   kluczy z repozytorium — nie ufamy temu, co przysłała przeglądarka.
3. **Błędy** → `422` i ten sam formularz z podsumowaniem błędów (`role="alert"`), komunikatami przy polach
   (`aria-invalid`, `aria-describedby`) i przywróconymi wartościami.
4. **Sukces** → przekierowanie `303 See Other` i baner `role="status"` na stronie docelowej
   (odświeżenie strony nie wysyła formularza ponownie). Przyjęcie reklamacji, werdykt i finalizacja zapisują dane w PostgreSQL.

Walidacja po stronie serwera działa także przy wyłączonym JavaScripcie; atrybuty HTML (`required`, `pattern`) są tylko wygodą.

| Endpoint | Walidator | Sukces | Błąd |
|---|---|---|---|
| `POST /complaints` | `ComplaintValidator` | `303` → `/complaints?created=…` lub `/complaints/{id}/print?created=…` (baner „Przyjęto reklamację …” nad wydrukiem) | `422` |
| `POST /complaints/{id}/finalize` | `SettlementValidator` | `303` → `/complaints?finalized={id}` | `422`, `404`; bez werdyktu / już zakończona → `303` → `/complaints` |
| `POST /expert/{id}/verdict` | `VerdictValidator` | `303` → `/expert?verdict={id}` | `422`, `404`; werdykt już wydany → `303` → `/expert` |
| `POST /m/expert/{id}` | `VerdictValidator` (wersja mobilna) | `303` → `/m/expert/{id}?saved=1` | `422`, `404`; werdykt już wydany → `303` → `/m/expert/{id}` |
| `POST /shipments` | `ShipmentValidator` | `303` → `/shipments?created=1` | `422` |
| `POST /m/sms` | `TaskNumberValidator` | `303` → `/m/sms?tab=sent&marked=…` | `400` |
| `POST /complaints/notify` | `TaskNumberValidator` | `303` → `/?notified=…` | `400` |
| `POST /login` | `SecurityController` | `303` → panel wg roli | `400`, `401`, `403` (token CSRF) |
| `POST /logout` | `SecurityController` | `303` → `/login` | `403` (token CSRF) |

### Kody odpowiedzi HTTP

| Kod | Kiedy |
|---|---|
| `200` | Zwykłe wyświetlenie strony |
| `303` | Po udanym POST (PRG) |
| `400` | Złe lub brakujące dane żądania (np. ukryte pole spoza listy) |
| `401` | Błędne hasło przy logowaniu |
| `403` | Profil bez dostępu do strony, zablokowane konto albo zły / brak tokenu CSRF |
| `404` | Nieistniejąca trasa lub zasób (np. `/complaints/999/finalize`) |
| `422` | Błędy walidacji formularza |
| `500` | Nieobsłużony wyjątek — przyjazna strona błędu, szczegóły tylko w `docker compose logs php` |

Filtry GET (rejestr, raporty) są walidowane po cichu: niepoprawna wartość jest ignorowana i zastępowana domyślną, nigdy nie kończy się błędem 500.

## Testy (Postman)

Kolekcje (Postman → **Import** → wskaż plik → **Run collection**):

- [`docs/postman/logowanie.postman_collection.json`](docs/postman/logowanie.postman_collection.json) — `POST /login`,
- [`docs/postman/formularze.postman_collection.json`](docs/postman/formularze.postman_collection.json) — `POST /complaints`
  (poprawne dane → `303`, brak pól / zły e-mail / zły telefon / przelew bez konta → `422`, escapowanie XSS),
  finalizacja (`303` / `422` / `404`) i werdykt rzeczoznawcy (`422`),
- [`docs/postman/api-users.postman_collection.json`](docs/postman/api-users.postman_collection.json) — API kont
  (`200` / `400` / `403` / `404` / `422`; nie usuwa żadnego konta).

### Logowanie

Formularz `POST /login` przyjmuje pola `csrfToken`, `profile` i `password` (Body: `x-www-form-urlencoded` lub `form-data`).
Konta demo (tabela `users`, skrypt `database/02-create-users.sql`): `store` / `sklep123`, `expert` / `grom123`, `admin` / `admin123`.

| Przypadek | Odpowiedź |
|---|---|
| Poprawne dane | `303` → `/complaints`, `/expert` lub `/reports` (wg roli) |
| Brak / zły `csrfToken` | `403` + komunikat „Formularz wygasł…” |
| Błędne hasło | `401` + komunikat w formularzu |
| Zablokowane konto | `403` + komunikat w formularzu |
| Brak pól / nieznany profil | `400` + komunikat w formularzu |

## Sesja i dostęp (lab 9)

- Sesja startuje w `public/index.php` (ciasteczko `PHPSESSID`: `HttpOnly`, `SameSite=Lax`, na HTTPS `Secure`, czas życia do zamknięcia przeglądarki).
- Po poprawnym haśle `session_regenerate_id(true)` (ochrona przed session fixation), a w `$_SESSION` trafiają tylko
  `user_id`, `user_name`, `user_role` i `logged_in_at`.
- **Uwierzytelnianie** — `AppController::requireLogin()`: bez sesji → `303` na `/login`.
- **Autoryzacja** — `AppController::requireRole(...)`: zalogowany profil spoza listy → `403`.

| Trasy | Dostęp |
|---|---|
| `/`, `/complaints/*`, `/shipments`, `/m/complaints`, `/m/sms` | `store`, `admin` |
| `/expert/*`, `/m/expert/{id}` | `expert`, `admin` |
| `/reports` | każdy zalogowany |
| `/admin/users`, `/api/users/*` | `admin` (API bez sesji: `403` JSON, nie `303`) |
| `/login`, `/status/*` | publiczne (klient sprawdza status z kodu QR) |

- Formularz logowania i przycisk **Wyloguj** (`POST /logout`, partial `partials/account.html.php`) mają ukryte pole `csrfToken`
  (jeden token na sesję: `csrfToken()` / `isCsrfTokenValid()` z `hash_equals`). Wylogowanie czyści `$_SESSION`, ciasteczko i sesję na serwerze.
- Rejestracji nie ma celowo: konta są stanowiskowe (jedno na rolę w tabeli `users`), zakłada je administrator skryptem SQL.

## Struktura projektu

| Katalog | Zawartość |
|---|---|
| `public/index.php` | Front controller – definicje tras |
| `public/views/` | Szablony widoków (`.html.php`) |
| `public/views/layouts/` | Wspólne układy: `store` (panel sklepu), `expert` (panel GROM), `base` |
| `public/views/mobile/` | Szablony widoków mobilnych |
| `src/Routing.php` | Router (`App\Routing`) |
| `src/controllers/` | Kontrolery (`App\Controller`) |
| `src/models/` | Modele danych (`App\Model`): `Complaint`, `User` — bez SQL i PDO |
| `src/repositories/` | Dostęp do danych (`App\Repository`): repozytoria PDO i dane przykładowe `Fake*` |
| `src/Validator/` | Walidatory formularzy (`App\Validator`) |
| `public/views/partials/` | Wspólne fragmenty widoków (motyw, podsumowanie błędów formularza) |
| `docs/postman/` | Kolekcje Postmana do testów endpointów |
| `config.php` | Konfiguracja połączenia z bazą (stałe `DB_*` ze zmiennych środowiskowych) |
| `src/Database.php` | Połączenie PDO z PostgreSQL (`App\Database`) |
| `database/` | Skrypty SQL schematu bazy, uruchamiane ręcznie w kolejności numerów |
| `docs/erd.md` | Model relacyjny i diagram ERD |
| `docker/` | Pliki Dockerfile i konfiguracja Nginx / PostgreSQL |
| `.env.example` | Wzór pliku `.env` ze wszystkimi zmiennymi |

## Zasady developmentu

- Branch dla każdej funkcji.
- Małe, logiczne commity.
- Sekrety wyłącznie w .env.

## Autorzy

- Adrian Kida