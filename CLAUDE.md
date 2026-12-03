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
| GET | `/m/complaints` | `ComplaintController::mobileIndex` |
| GET/POST | `/m/sms` | `NotificationController::sms` / `markSent` |
| GET/POST | `/m/expert/{id}` | `ExpertController::mobileVerdict` / `storeMobileVerdict` |
| GET | `/status/{id}`, `/status/{id}/decision` | `CustomerController::status` / `decision` |

## Stack technologiczny
- PHP 8.3-FPM (alpine) + Composer (tylko autoload PSR-4, bez zależności) + Xdebug (`start_with_request=trigger`).
- Nginx — serwuje `public/`, resztę żądań kieruje do `public/index.php`.
- PostgreSQL 17 + pgAdmin — przygotowane pod lab 7, **aplikacja jeszcze nie łączy się z bazą**.
- Mailpit (lab 13), Ollama w profilu `ai` (nieużywana przez kod).
- Docker Compose; zmienne w `.env` (wzór: `.env.example`, compose ma wartości domyślne).
- Front: czysty HTML/CSS (`public/css/style.css`, BEM, tokeny CSS, motyw ciemny/jasny) i drobny JS (`public/js/`).

## Struktura katalogów
```
public/
  index.php                 # front controller: trasy + globalna obsługa wyjątków (500)
  css/style.css             # jeden arkusz: tokeny (:root / [data-theme="light"]), komponenty BEM, sekcje 1–16
  js/theme.js, js/forms.js  # przełącznik motywu; pole "Inna osoba…" i opcjonalny opis usterki
  views/                    # szablony *.html.php (renderowane przez AppController::render)
    layouts/                # store (panel sklepu z menu), expert (panel GROM), base (bez nawigacji)
    partials/               # theme-init, theme-toggle, form-errors (podsumowanie błędów formularza)
    mobile/                 # widoki telefonu (/m/*, /status/*)
    error.html.php          # strona 500, not-found.html.php — strona 404
src/
  Routing.php               # App\Routing: get()/post(), parametry {id} → int (nazwany argument $id)
  controllers/              # App\Controller: AppController (bazowy), StorePanelController (layout store), …
  Entity/User.php           # App\Entity\User (stałe ról)
  Repository/               # App\Repository: Fake*Repository (dane przykładowe), UserRepositoryInterface
  Validator/                # App\Validator: Validator (bazowy) + walidatory formularzy
docker/                     # Dockerfile php/nginx/db, nginx.conf, db/init/*.sql (skrypty startowe bazy)
docs/postman/               # kolekcje Postmana (logowanie, formularze)
```

## Architektura MVC
Przepływ żądania:

```
przeglądarka → Nginx → public/index.php → Routing::dispatch()
  → kontroler (akcja) → walidator (POST) / repozytorium (dane)
  → AppController::render(widok, zmienne, layout) → HTML
```

- Brak trasy → `DefaultController::notFound()` (404). Wyjątek → `error_log()` + `DefaultController::serverError()` (500).
- `AppController` daje: `render()`, `renderNotFound()`, `renderServerError()`, `redirect()`,
  `postString()`, `postArray()`, `queryString()`, `isPost()`/`isGet()` oraz helpery widoków
  `e()`, `errorAttributes()`, `errorMessage()`. Widoki wykonują się w kontekście kontrolera, więc mają `$this->e()`.
- Dane pochodzą z `FakeComplaintRepository` (tablice) i `FakeUserRepository implements UserRepositoryInterface`.
  W labie 7–8 zostaną podmienione na repozytoria PDO (np. `PgUserRepository`) — kontrolery mają zależeć od interfejsów.
- Słowniki opcji formularzy (źródła, asortyment, usterki, żądania, rozliczenia, werdykty, okresy raportu)
  są w repozytorium — korzystają z nich i widok (lista opcji), i walidator (biała lista).

### Wzorzec formularza (lab 6)
```
POST → zebranie $old (postString/postArray) → $errors = (new XValidator(...))->validate($old)
  błędy  → http_response_code(422) → ten sam widok z 'old' => $old, 'errors' => $errors → return
  sukces → (TODO lab 7: zapis) → redirect('/…?created=…', 303) → return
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
  (`App\Controller\` → `src/controllers/`, `App\` → `src/`). Po dodaniu klasy: `composer dump-autoload`.
- Nazwy techniczne (klasy, metody, klucze tablic, atrybuty `name`) po angielsku; teksty UI i komunikaty po polsku.
- Kontrolery są cienkie: walidacja w `src/Validator/`, dane w repozytorium, prezentacja w widoku.
- Każdą wartość w widoku wypisuj przez `<?= $this->e($value) ?>` (liczby: `(int)`); nigdy surowe `<?= $var ?>`.
- Wartości pól wyboru sprawdzaj białą listą (`in_array(..., true)`, `array_key_exists`).
- CSS: używaj istniejących klas (`card`, `field`, `field__error`, `chip`, `choice-card`, `option-card`, `btn`, `alert`)
  i zmiennych (`--color-danger-text`, `--color-brand-soft` …); kontrast tekstu ≥ 4.5:1 w obu motywach; stany przez
  atrybuty ARIA (`aria-invalid`, `aria-current`), nie osobne klasy.
- **Nie dodawaj** przed odpowiednim labem: bazy/PDO/`Database.php` (lab 7–8), sesji i ochrony tras (lab 9),
  Fetch/JSON (lab 11), CSRF i nagłówków bezpieczeństwa (lab 12), uploadu i maili (lab 13).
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
- Zależności/autoload: `docker compose exec php composer install` lub `composer dump-autoload`.
- Ollama: `docker compose --profile ai up -d`.
- Aplikacja: http://localhost:8080, pgAdmin: http://localhost:5050, Mailpit: http://localhost:8025.

## Weryfikacja zmian
- Składnia każdego zmienionego pliku PHP: `docker compose exec -T php php -l ścieżka/do/pliku.php`.
- Po dodaniu klasy: `docker compose exec php composer dump-autoload`.
- Endpointy: `curl -i` lub kolekcje z `docs/postman/` — sprawdź kod odpowiedzi, `Location` po 303, treść błędów;
  po zmianie trasy sprawdź też poprawny adres i odpowiedź 404.
- Logi: `docker compose logs php` — bez nowych ostrzeżeń i błędów.
- Nie twierdź, że testy przeszły, jeśli ich nie uruchomiono. Przed zakończeniem pokaż `git diff` i podsumuj zmienione pliki.

## Bezpieczeństwo
- Nie odczytuj ani nie commituj sekretów z `.env` (commitujemy tylko `.env.example`).
- Nie wykonuj destrukcyjnych poleceń bez potwierdzenia (np. `docker compose down -v` usuwa dane bazy).
- Nie zmieniaj wygenerowanych plików w `vendor/`.
- Szczegóły wyjątków tylko w logach, nigdy w odpowiedzi dla użytkownika.
