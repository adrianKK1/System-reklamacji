# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

**Główny użytkownik: sprzedawca przy ladzie w sklepie ALP** (R-GOL, Aleja Pokoju 44, Kraków). Przyjmuje reklamację na oczach klienta, który czeka przy kasie, drukuje protokół A4, a po decyzji rzeczoznawcy rozlicza sprawę i wydaje towar. Pracuje na komputerze sklepowym, między obsługą kolejnych klientów, więc każda sekunda i każde zbędne pole w formularzu wydłużają czekanie klienta. Z jednego stanowiska korzysta kilku sprzedawców. Formularz wypełnia wyłącznie sprzedawca, a klient nie widzi ekranu (zobaczy dopiero wydrukowany protokół).

Pozostali użytkownicy (role w systemie):
- **Rzeczoznawca** (`expert`) w magazynie GROM (Gromadzka): ocenia reklamacje jako zasadne, odrzucone albo do naprawy u szewca. Korzysta z panelu `/expert` oraz z telefonu (`/m/expert/{id}`).
- **Kierownik regionu** (`admin`): statystyki i raporty.
- **Klient sklepu**: sprawdza status reklamacji na własnym telefonie po zeskanowaniu kodu QR z protokołu (`/status/{id}`) i dostaje SMS-y z telefonu sklepowego (`/m/sms`).

## Product Purpose

System obsługi reklamacji dla sklepu piłkarskiego R-GOL w Krakowie, który zastępuje papier i rozproszone notatki jednym rejestrem spraw prowadzonym w dwóch lokalizacjach: sklep ALP i magazyn GROM. Projekt powstaje na zajęcia WDPAI, ale ma trafić do prawdziwego użytku w sklepie.

Sukces oznacza, że:
- sprzedawca przyjmuje reklamację szybko i bez pomyłek, gdy klient stoi przy ladzie;
- każdą sprawę da się natychmiast znaleźć, np. po numerze protokołu `ALP/2026/105` albo po kliencie;
- żadna sprawa nie gubi się między sklepem a magazynem i żadna nie przekracza ustawowego terminu 14 dni;
- dane są trwałe i spójne także przy dużej liczbie spraw.

## Positioning

To nie jest ogólny helpdesk ani zeszyt czy arkusz Excela. System jest zbudowany wokół fizycznego obiegu jednej sprawy w R-GOL: przyjęcie przy ladzie ALP, transport do GROM, werdykt rzeczoznawcy, powrót do sklepu, rozliczenie i wydanie towaru. Wyróżniki potwierdzone przez właściciela:
1. **Szybkość przyjęcia reklamacji** przy ladzie.
2. **Niezawodność przy dużej bazie danych** (PostgreSQL, statusy pilnowane w bazie przez `CHECK`).
3. **Szybkie wyszukiwanie** spraw w rejestrze.
4. **Sprawny obieg ALP ↔ GROM**: każda sprawa ma jednoznaczny status i właściciela kolejnego kroku.

## Operating Context

- Ruchliwy sklep z ladą i kasą; komputer sklepowy z drukarką A4. Protokół przyjęcia jest drukowany i podpisywany, klient dostaje go z kodem QR.
- Wewnętrzny transport kurierski między ALP a GROM. Rzeczoznawca ocenia towar rano w magazynie.
- Telefon sklepowy, z którego wysyłane są SMS-y do klientów o zmianie statusu.
- Przebieg statusów: `expert` → werdykt (`ready` zasadna / `pickup` odrzucona / `repair` szewc) → finalizacja → `closed`.
- Codzienny rytuał zaczyna się od ekranu „Co dziś do zrobienia”: pilne terminy i klienci do powiadomienia.
- Asortyment to głównie obuwie i sprzęt piłkarski (marka, model, rozmiar, SKU).
- Kolejność przyjęcia potwierdzona praktyką sklepu: najpierw dane klienta, potem towar i dowód zakupu, na końcu usterka i żądanie.
- Przy każdej reklamacji sprzedawca świadomie wskazuje, kto ją przyjął („Przyjął”). To praktyka sklepu, bo stanowisko jest wspólne: nie zgadujemy osoby i nie podstawiamy jej z poprzedniej sprawy.
- Numer protokołu nie musi być widoczny przed zapisem. Wiążący jest numer nadany przy zapisie, pokazywany na protokole.
- Reklamację mogą utworzyć określone podmioty (pole „Od kogo przyjęte”): sklep ALP, magazyn GROM (Gromadzka) oraz wskazane osoby (np. Marta, Damian) — taki podział obowiązuje w sklepie.

## Capabilities and Constraints

Działające funkcje: przyjęcie reklamacji z walidacją, rejestr ALP/GROM z filtrami i wyszukiwaniem, protokół A4 do druku, finalizacja i rozliczenie, panel rzeczoznawcy (web i mobilny), dashboard dnia, raporty, paczki e-commerce do centrali, widoki mobilne dla sklepu, SMS-y i status dla klienta.

Ograniczenia techniczne:
- PHP 8.3 bez frameworka, Nginx, PostgreSQL 17. Bez dodatkowych zależności i frameworków front-endowych bez zgody właściciela.
- Front to czysty HTML/CSS (BEM, tokeny CSS, motyw ciemny i jasny) i drobny JS. Formularze działają bez JavaScriptu (walidacja po stronie serwera, wzorzec Post/Redirect/Get).
- Projekt rozwija się etapami (laby): sesje i ochrona tras od labu 9, Fetch/JSON od labu 11, CSRF i nagłówki bezpieczeństwa od labu 12, upload i maile od labu 13. Wcześniej tych funkcji się nie dodaje.
- Część ekranów nadal korzysta z danych przykładowych (`FakeComplaintRepository`) zamiast bazy: dashboard, raporty, paczki, większość widoków mobilnych, status klienta.

Terminologia: ALP (sklep, Aleja Pokoju), GROM (magazyn, Gromadzka), protokół (numer `ALP/2026/NNN`), werdykt, rzeczoznawca, szewc (naprawa), rozliczenie, „wrócone z magazynu”.

Otwarte decyzje: które pola formularza rzeczoznawca faktycznie wykorzystuje przy werdykcie (do ustalenia z rzeczoznawcą GROM; od tego zależy, które pola produktu są wymagane), liczba stanowisk i drukarek w sklepie, skala bazy przy wdrożeniu, kanał wysyłki SMS (dziś ręcznie z telefonu sklepowego).

## Brand Commitments

- Nazwa: **R-GOL** (w panelu sklepu „R-GOL.COM”, dopisek „Kraków Hub”), dane spółki na protokole: R-GOL sp. z o.o., Górka 3D, 14-100 Ostróda.
- Cały interfejs i komunikaty po polsku, w rzeczowym, uprzejmym tonie. Do klienta zwracamy się na „Ty” (widoki `/status`).
- Otwarta kwestia: w widoku `/m/complaints` pojawia się podtytuł „Claim Pro”, którego nie potwierdzono jako nazwy produktu.

## Evidence on Hand

- Brak prawdziwych danych reklamacji, opinii klientów i statystyk. Dane w `FakeComplaintRepository` są przykładowe i nie wolno ich prezentować jako rzeczywistych wyników.
- Model danych: `docs/erd.md`, schemat bazy: `database/01-create-complaints.sql`.
- Nie wymyślamy wskaźników (np. „reklamacje rozpatrzone 2× szybciej”) ani referencji.

## Product Principles

1. **Klient czeka przy ladzie.** Każdy krok przyjęcia ma być krótki, przewidywalny i odporny na pomyłki, a domyślne wartości mają oszczędzać czas sprzedawcy, ale nigdy nie zastępują świadomego wskazania, kto przyjął reklamację.
2. **Każda sprawa do znalezienia w sekundy.** Numer protokołu, klient i status są zawsze widoczne i można je wyszukać.
3. **Jeden status, jeden następny krok.** Obieg ALP ↔ GROM jest jawny: wiadomo, gdzie jest towar i kto ma teraz działać.
4. **Termin ustawowy jest nieprzekraczalny.** 14 dni od przyjęcia to twardy limit, który system ma sygnalizować z wyprzedzeniem.
5. **Dane są wiarygodne.** Zapis jest niezawodny, reguły statusów pilnuje też baza, a błąd nigdy nie kończy się utratą zgłoszenia.

## Accessibility & Inclusion

- Kontrast tekstu co najmniej 4.5:1 w obu motywach (ciemnym i jasnym), stany przez atrybuty ARIA (`aria-invalid`, `aria-current`).
- `lang="pl"`, link „Przejdź do treści”, komunikaty błędów powiązane z polami (`aria-describedby`) i podsumowanie błędów z `role="alert"`.
- Formularze w pełni działają bez JavaScriptu.
- Widoki klienta (`/status`) są przeznaczone na dowolny telefon, bez instalowania aplikacji.
