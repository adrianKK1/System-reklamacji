# CLAUDE.md

## Cel projektu
System obsługi reklamacji dla sklepu piłkarskiego R-GOL w Krakowie (projekt na WDPAI, PHP 8.3 bez frameworka).

Domena:
- **ALP** — sklep przy Alei Pokoju: przyjmuje reklamacje od klientów, drukuje protokół A4, rozlicza i wydaje towar.
- **GROM** — magazyn przy Gromadzkiej, gdzie rzeczoznawca ocenia reklamację (zasadna / odrzucona / naprawa u szewca).
- Role (profile logowania): `store` (sklep), `expert` (rzeczoznawca), `admin` (kierownik regionu).
- Ustawowy termin rozpatrzenia: 14 dni od przyjęcia.

Trasy (definicje w `public/index.php`):

| Metoda | Adres | Kontroler::akcja |
|---|---|---|
| GET/POST | `/login` | `SecurityController::login` / `authenticate` |
| POST | `/logout` | `SecurityController::logout` |
| GET | `/` | `DefaultController::index` |
| POST | `/complaints/notify` | `DefaultController::markNotified` |
| GET/POST | `/complaints` | `ComplaintController::index` / `store` |
| GET | `/complaints/new` | `ComplaintController::create` |
| GET/POST | `/complaints/{id}/finalize` | `ComplaintController::finalize` / `settle` |
| GET | `/complaints/{id}/print` | `ComplaintController::print` |
| GET | `/reports` | `ReportController::index` |
| GET/POST | `/shipments` | `ShipmentController::index` / `store` |
| GET | `/expert` | `ExpertController::index` |
| POST | `/expert/{id}/verdict` | `ExpertController::storeVerdict` |
| GET | `/admin/users` | `AdminController::users` |
| GET | `/api/users` | `UserApiController::index` |
| PATCH | `/api/users/{id}/block` | `UserApiController::block` |
| DELETE | `/api/users/{id}` | `UserApiController::delete` |
| GET | `/m/complaints` | `ComplaintController::mobileIndex` |
| GET/POST | `/m/sms` | `NotificationController::sms` / `markSent` |
| GET/POST | `/m/expert/{id}` | `ExpertController::mobileVerdict` / `storeMobileVerdict` |
| GET | `/status/{id}`, `/status/{id}/decision` | `CustomerController::status` / `decision` |

## Stack technologiczny
- PHP 8.3-FPM (alpine) + Composer (tylko autoload PSR-4, bez zależności) + Xdebug (`start_with_request=trigger`).
- Nginx — serwuje `public/`, resztę żądań kieruje do `public/index.php`.
- PostgreSQL 17 + pgAdmin; PHP łączy się przez PDO (`pdo_pgsql`) — reklamacje w tabeli `complaints` (lab 7), konta w `users` (lab 8).
- Mailpit (lab 13), Ollama w profilu `ai` (nieużywana przez kod).
- Docker Compose; zmienne w `.env` (wzór: `.env.example`, compose ma wartości domyślne).
- Front: czysty HTML/CSS (`public/css/style.css`, BEM, tokeny CSS, motyw ciemny/jasny) i drobny JS (`public/js/`).

## Struktura katalogów
```
public/
  index.php                 # front controller: trasy + globalna obsługa wyjątków (500)
  css/style.css             # jeden arkusz: tokeny (:root / [data-theme="light"]), komponenty BEM, sekcje 1–17
  js/theme.js, js/forms.js  # przełącznik motywu; pole "Inna osoba…" i opcjonalny opis usterki
  js/users.js               # panel /admin/users: fetch() do /api/users (ładowany przez $scripts w layoucie store)
  views/                    # szablony *.html.php (renderowane przez AppController::render)
    layouts/                # store (panel sklepu z menu), expert (panel GROM), base (bez nawigacji)
    partials/               # theme-init, theme-toggle, form-errors (podsumowanie błędów formularza)
    mobile/                 # widoki telefonu (/m/*, /status/*)
    error.html.php          # strona 500, not-found.html.php — strona 404
config.php                  # stałe DB_* z getenv() (zmienne kontenera php), domyślne jak w compose
database/                   # skrypty schematu: 01-create-complaints.sql, 02-create-users.sql, 03-add-users-is-blocked.sql (uruchamiane ręcznie, po kolei)
src/
  Database.php              # App\Database: connect() → PDO (wyjątki, FETCH_ASSOC, natywne prepared statements)
  Routing.php               # App\Routing: get()/post()/patch()/delete(), parametry {id} → int (nazwany argument $id)
  controllers/              # App\Controller: AppController (bazowy), StorePanelController (layout store), …
  models/Complaint.php      # App\Model\Complaint: dane reklamacji + reguły (numer, termin 14 dni, statusy)
  models/User.php           # App\Model\User: konto stanowiska (stałe ról, hash hasła)
  repositories/             # App\Repository: ComplaintRepository, UserRepository (PDO), FakeComplaintRepository, UserRepositoryInterface
  Validator/                # App\Validator: Validator (bazowy) + walidatory formularzy
docker/                     # Dockerfile php/nginx/db, nginx.conf, db/init/*.sql (skrypty startowe bazy)
docs/erd.md                 # model relacyjny i diagram ERD
docs/postman/               # kolekcje Postmana (logowanie, formularze)
```

## Architektura MVC
Przepływ żądania:

```
przeglądarka → Nginx → public/index.php → Routing::dispatch()
  → kontroler (akcja) → walidator (POST) / repozytorium (dane)
  → ComplaintRepository → PDO → PostgreSQL → wiersz → model Complaint
  → AppController::render(widok, zmienne, layout) → HTML
```

- Brak trasy → `DefaultController::notFound()` (404). Wyjątek → `error_log()` + `DefaultController::serverError()` (500).
- `AppController` daje: `render()`, `renderNotFound()`, `renderServerError()`, `redirect()`,
  `postString()`, `postArray()`, `queryString()`, `isPost()`/`isGet()` oraz helpery widoków
  `e()`, `errorAttributes()`, `errorMessage()`. Widoki wykonują się w kontekście kontrolera, więc mają `$this->e()`.
- **Reklamacje z bazy** (`ComplaintRepository`, obiekty `Complaint`): `ComplaintController` (rejestr, przyjęcie, wydruk,
  finalizacja) i `ExpertController` (panel, werdykt web i mobilny). Kontroler dostaje repozytorium w konstruktorze
  (`?ComplaintRepository $complaints = null`; domyślnie składa `new ComplaintRepository((new Database())->connect())`).
- **Nadal z `FakeComplaintRepository`** (tablice): słowniki formularzy, dane sklepu/magazynu, KPI, dashboard `/`, raporty,
  paczki, `/m/complaints`, `/m/sms`, `/status/*`. Ich linki do `/complaints/{id}/…` używają starych id (92–105) → 404.
- **Użytkownicy z bazy**: `SecurityController` → `UserRepository implements UserRepositoryInterface` (tabela `users`, `findByRole`).
- SQL tylko w `src/repositories/`; zawsze `prepare()` + `execute()` z parametrami `:nazwa` (bez konkatenacji wartości).
  `query()` tylko dla stałych zapytań. Model nie zna PDO; mapowanie wiersz → obiekt w `mapRowToComplaint()`.
- Statusy (`expert` → `ready`/`pickup`/`repair` → `closed`) i werdykty zmieniaj metodami modelu
  (`recordVerdict()`, `settle()`, guardy `canReceiveVerdict()`, `canBeSettled()`), potem `update()`.
  Dozwolone wartości są też w `CHECK` w bazie — przy nowym statusie zmień oba miejsca (nowy skrypt w `database/`).
- `created_at` z bazy ma sekundy, pola `datetime-local` minuty — porównując, obetnij do minut (`toMinute()`).
- Słowniki opcji formularzy (źródła, asortyment, usterki, żądania, rozliczenia, werdykty, okresy raportu)
  są w repozytorium — korzystają z nich i widok (lista opcji), i walidator (biała lista).

### Wzorzec formularza (lab 6)
```
POST → zebranie $old (postString/postArray) → $errors = (new XValidator(...))->validate($old)
  błędy  → http_response_code(422) → ten sam widok z 'old' => $old, 'errors' => $errors → return
  sukces → obiekt modelu → $repository->save()/update() → redirect('/…?created=…', 303) → return
```
- GET renderuje formularz z `$old = []`, `$errors = []` — widok używa `$old['x'] ?? domyślna`.
- W widoku: `<?php require __DIR__ . '/partials/form-errors.html.php'; ?>` (potrzebuje `$errorAnchors`
  i `$errorFallbackAnchor`), przy polu `<?= $this->errorAttributes($errors, 'pole', 'id-pola') ?>`
  i `<?= $this->errorMessage($errors, 'pole', 'id-pola') ?>` (`<span class="field__error">`, bo pola to `<p class="field">`).
- Strona docelowa po 303 pokazuje baner `<p class="alert alert--success" role="status">`; parametr z adresu zawsze walidujemy.
- Kody: `200` render, `303` po POST, `400` złe dane żądania (np. ukryte pole), `401` złe hasło, `404` brak zasobu,
  `422` błędy walidacji, `500` wyjątek.

## Konwencje implementacji
- Każdy plik PHP zaczyna się od `declare(strict_types=1);`; typy parametrów i zwracanych wartości wszędzie.
- Klasy PascalCase, metody i zmienne camelCase; namespace zgodny z PSR-4 z `composer.json`
  (`App\Controller\` → `src/controllers/`, `App\Model\` → `src/models/`, `App\Repository\` → `src/repositories/`,
  `App\` → `src/`). Po dodaniu klasy: `composer dump-autoload`.
- Nazwy techniczne (klasy, metody, klucze tablic, atrybuty `name`) po angielsku; teksty UI i komunikaty po polsku.
- Kontrolery są cienkie: walidacja w `src/Validator/`, dane w repozytorium, prezentacja w widoku.
- Każdą wartość w widoku wypisuj przez `<?= $this->e($value) ?>` (liczby: `(int)`); nigdy surowe `<?= $var ?>`.
- Wartości pól wyboru sprawdzaj białą listą (`in_array(..., true)`, `array_key_exists`).
- CSS: używaj istniejących klas (`card`, `field`, `field__error`, `chip`, `choice-card`, `option-card`, `btn`, `alert`)
  i zmiennych (`--color-danger-text`, `--color-brand-soft` …); kontrast tekstu ≥ 4.5:1 w obu motywach; stany przez
  atrybuty ARIA (`aria-invalid`, `aria-current`), nie osobne klasy.
- **Sesja (lab 9)**: start w `public/index.php`; chronione akcje zaczynają się od `$this->requireRole(User::ROLE_…)`
  (lub `requireLogin()`), bez sesji 303 → `/login`, zła rola 403 (`forbidden.html.php`). W sesji tylko `user_id`, `user_name`,
  `user_role`, `logged_in_at`. Formularze zmieniające stan sesji (login, logout) mają ukryte pole `csrfToken`
  (`$this->csrfToken()` w widoku, `isCsrfTokenValid()` w akcji). Rejestracji nie ma (konta stanowiskowe).
- **API (lab 11)**: `UserApiController` odpowiada przez `$this->json([...], kod)` / `noContent()` (oba kończą żądanie); błąd to
  `{"error": "…"}`. Zamiast `requireRole()` — 403 w JSON; PATCH/DELETE wymagają nagłówka `X-CSRF-Token`.
- **Nie dodawaj** bez polecenia funkcji z kolejnych labów (nagłówki bezpieczeństwa, upload, maile)
  — zakres labu poda użytkownik.
- Nie dodawaj frameworków ani zależności bez zgody. Małe zmiany; nie ruszaj plików niezwiązanych z zadaniem.

## Dodawanie nowej funkcji
1. **Trasa** w `public/index.php` (`$routing->get/post`; parametr `{id}` → argument `int $id`).
2. **Kontroler** — akcja w istniejącym kontrolerze (panel sklepu: dziedzicz po `StorePanelController`, render przez `renderStore()`).
3. **Walidator** w `src/Validator/` (dziedziczy po `Validator`) i/lub metoda w repozytorium (dane, słowniki).
4. **Widok** w `public/views/` (layout `store` / `expert` / `base`), obsługa `$errors` / `$old`, escapowanie.
5. **CSS** w odpowiedniej sekcji `style.css`, na istniejących tokenach; sprawdź oba motywy.
6. **Weryfikacja** (niżej) + aktualizacja README i kolekcji Postmana.

## Uruchamianie
- Start: `docker compose up --build -d` (działa bez `.env`), potem `docker compose ps` — `db` ma być `healthy`.
- Schemat (tylko na pustym wolumenie): `docker compose exec -T db sh -c 'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB"' < database/01-create-complaints.sql`.
  Lokalny `.env` usera ma inne dane niż domyślne (`docker`/`db`) — w poleceniach `psql` zawsze używaj `$POSTGRES_USER`/`$POSTGRES_DB` z kontenera.
- Po `docker compose restart php` zrestartuj też `server` (Nginx pamięta stare IP kontenera php → 502).
- Zależności/autoload: `docker compose exec php composer install` lub `composer dump-autoload`.
- Ollama: `docker compose --profile ai up -d`.
- Aplikacja: http://localhost:8080, pgAdmin: http://localhost:5050, Mailpit: http://localhost:8025.

## Weryfikacja zmian
- Składnia każdego zmienionego pliku PHP: `docker compose exec -T php php -l ścieżka/do/pliku.php`.
- Po dodaniu klasy: `docker compose exec php composer dump-autoload`.
- Endpointy: `curl -i` lub kolekcje z `docs/postman/` — sprawdź kod odpowiedzi, `Location` po 303, treść błędów;
  po zmianie trasy sprawdź też poprawny adres i odpowiedź 404.
- Logi: `docker compose logs php` — bez nowych ostrzeżeń i błędów.
- Baza: `\d complaints` i `SELECT` przez `psql` (wyżej). Testy zapisu przez repozytorium rób w transakcji z `ROLLBACK`;
  sekwencja IDENTITY się nie cofa — na pustej tabeli zresetuj `ALTER TABLE complaints ALTER COLUMN id RESTART WITH 1`.
- Curl z Git Bash wysyła polskie znaki w cp1250 → PostgreSQL zwraca błąd UTF-8 (500). Do testów POST z polskimi znakami
  używaj klienta wysyłającego UTF-8 (przeglądarka, Postman, Python).
- Nie twierdź, że testy przeszły, jeśli ich nie uruchomiono. Przed zakończeniem pokaż `git diff` i podsumuj zmienione pliki.

## Bezpieczeństwo
- Nie odczytuj ani nie commituj sekretów z `.env` (commitujemy tylko `.env.example`).
- Nie wykonuj destrukcyjnych poleceń bez potwierdzenia (np. `docker compose down -v` usuwa dane bazy).
- Nie zmieniaj wygenerowanych plików w `vendor/`.
- Szczegóły wyjątków tylko w logach, nigdy w odpowiedzi dla użytkownika.
