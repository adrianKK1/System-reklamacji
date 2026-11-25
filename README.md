# System Reklamacji

Celem tego projektu jest utworznie systemu obsługi reklamacji, który ma zostać wyorzystany do innowacyjnego działania takiego systemu w sklepie R-GOL.

## Funkcje

### Widoki webowe

| Adres | Widok |
|---|---|
| `/login` | Logowanie do stanowiska (sklep / rzeczoznawca / administrator) |
| `/` | Co dziś do zrobienia – pilne terminy i powiadomienia klientów |
| `/complaints` | Rejestr reklamacji ALP / GROM z filtrami |
| `/complaints/new` | Formularz przyjęcia nowej reklamacji |
| `/complaints/{id}/finalize` | Finalizacja reklamacji – rozliczenie i wydanie towaru |
| `/complaints/{id}/print` | Podgląd protokołu A4 do wydruku |
| `/reports` | Statystyki, raporty i paczki e-commerce do centrali |
| `/expert` | Panel rzeczoznawcy – magazyn Gromadzka |

### Widoki mobilne

| Adres | Widok |
|---|---|
| `/m/complaints` | Lista reklamacji dla pracownika sklepu |
| `/m/sms` | Telefon sklepowy – powiadomienia SMS do wysłania |
| `/m/expert/{id}` | Szybka ocena reklamacji przez rzeczoznawcę |
| `/status/{id}` | Status reklamacji dla klienta (z kodu QR) |
| `/status/{id}/decision` | Szczegóły decyzji i instrukcja odbioru dla klienta |

## Tech stack

| Warstwa | Technologie |
|---|---|
| Backend | PHP 8.3 |
| Serwer HTTP | Nginx |
| Konteneryzacja | Docker Compose |

## Szybki start

```bash
git clone https://github.com/adrianKK1/System-reklamacji.git
cd REPOZYTORIUM
docker compose up --build -d
docker compose exec php composer install
```

Aplikacja: http://localhost:8080

## Testy logowania (Postman)

Kolekcja: [`docs/postman/logowanie.postman_collection.json`](docs/postman/logowanie.postman_collection.json)
(Postman → **Import** → wskaż plik → **Run collection**).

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
| `src/Repository/` | Dostęp do danych (`App\Repository`) – na razie dane przykładowe |
| `docs/postman/` | Kolekcja Postmana do testów endpointów |
| `docker/` | Pliki Dockerfile i konfiguracja Nginx / PostgreSQL |

## Zasady developmentu

- Branch dla każdej funkcji.
- Małe, logiczne commity.
- Sekrety wyłącznie w .env.

## Autorzy

- Adrian Kida