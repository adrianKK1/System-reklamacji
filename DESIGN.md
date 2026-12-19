---
name: R-GOL System Reklamacji
description: Narzędzie pracy dla lady reklamacyjnej sklepu piłkarskiego R-GOL (ALP ↔ GROM), motyw ciemny i jasny.
colors:
  pitch-green: "#70b52c"
  pitch-green-hover: "#7dc731"
  pitch-green-pressed: "#62a025"
  pitch-green-bright: "#92da4e"
  pitch-green-ink-light: "#396a00"
  on-pitch: "#0d2000"
  pitch-tint: "rgb(112 181 44 / 0.12)"
  stadium-night: "#131313"
  tunnel-black: "#0e0e0e"
  bench-gray: "#1b1b1b"
  turf-shadow: "#2a2a2a"
  turf-shadow-hover: "#353535"
  chalk-line: "#e2e2e2"
  chalk-muted: "#c1cab3"
  chalk-faint: "#8b947f"
  floodlight-white: "#ffffff"
  touchline: "#333333"
  touchline-faint: "#1f2937"
  daylight-pitch: "#f3f4f1"
  daylight-card: "#ffffff"
  daylight-surface: "#f7f8f5"
  daylight-raised: "#eceee9"
  daylight-ink: "#1b1c1c"
  daylight-ink-muted: "#454a3f"
  daylight-border: "#d4d7cf"
  yellow-card: "#eab308"
  yellow-card-text: "#fcd34d"
  yellow-card-text-light: "#7a5500"
  yellow-card-tint: "rgb(234 179 8 / 0.16)"
  red-card: "#ef4444"
  red-card-text: "#ffb4ab"
  red-card-text-light: "#ba1a1a"
  red-card-tint: "rgb(239 68 68 / 0.16)"
typography:
  display:
    fontFamily: "Oswald, Arial Narrow, sans-serif"
    fontSize: "clamp(1.75rem, 4vw + 0.5rem, 2.25rem)"
    fontWeight: 700
    lineHeight: 1.1
    letterSpacing: "0.01em"
  scoreboard:
    fontFamily: "Oswald, Arial Narrow, sans-serif"
    fontSize: "2.25rem"
    fontWeight: 700
    lineHeight: 1.1
  headline:
    fontFamily: "Oswald, Arial Narrow, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 600
    lineHeight: 1.1
    letterSpacing: "0.01em"
  body:
    fontFamily: "Inter, system-ui, sans-serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.6
  body-small:
    fontFamily: "Inter, system-ui, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 400
    lineHeight: 1.6
  label:
    fontFamily: "Oswald, Arial Narrow, sans-serif"
    fontSize: "0.8125rem"
    fontWeight: 600
    letterSpacing: "0.06em"
  micro-label:
    fontFamily: "Oswald, Arial Narrow, sans-serif"
    fontSize: "0.6875rem"
    fontWeight: 600
    letterSpacing: "0.1em"
  mono:
    fontFamily: "ui-monospace, Cascadia Mono, Consolas, monospace"
    fontSize: "0.875rem"
    fontWeight: 600
    letterSpacing: "0.05em"
rounded:
  sm: "0.25rem"
  default: "0.5rem"
  lg: "0.75rem"
  full: "9999px"
spacing:
  xs: "0.25rem"
  "1": "0.5rem"
  "2": "1rem"
  "3": "1.5rem"
  "4": "2.5rem"
components:
  button-primary:
    backgroundColor: "{colors.pitch-green}"
    textColor: "{colors.on-pitch}"
    typography: "{typography.label}"
    rounded: "{rounded.default}"
    padding: "0.75rem 1.5rem"
  button-primary-hover:
    backgroundColor: "{colors.pitch-green-hover}"
  button-primary-active:
    backgroundColor: "{colors.pitch-green-pressed}"
  button-secondary:
    backgroundColor: "{colors.turf-shadow}"
    textColor: "{colors.chalk-line}"
    typography: "{typography.label}"
    rounded: "{rounded.default}"
    padding: "0.75rem 1.5rem"
  button-ghost:
    backgroundColor: "transparent"
    textColor: "{colors.chalk-muted}"
    typography: "{typography.label}"
    rounded: "{rounded.default}"
    padding: "0.75rem 1.5rem"
  input:
    backgroundColor: "{colors.turf-shadow}"
    textColor: "{colors.chalk-line}"
    typography: "{typography.body}"
    rounded: "{rounded.default}"
    padding: "0.75rem 1rem"
    height: "3rem"
  chip:
    backgroundColor: "{colors.turf-shadow}"
    textColor: "{colors.chalk-muted}"
    typography: "{typography.label}"
    rounded: "{rounded.default}"
    padding: "0.5rem 1rem"
  chip-selected:
    backgroundColor: "{colors.pitch-green}"
    textColor: "{colors.on-pitch}"
  pill-active:
    backgroundColor: "{colors.pitch-green}"
    textColor: "{colors.on-pitch}"
    typography: "{typography.label}"
    rounded: "{rounded.full}"
    padding: "0.375rem 1rem"
  tag-success:
    backgroundColor: "{colors.pitch-tint}"
    textColor: "{colors.pitch-green-bright}"
    rounded: "{rounded.sm}"
    padding: "0.25rem 0.625rem"
  tag-danger:
    backgroundColor: "{colors.red-card-tint}"
    textColor: "{colors.red-card-text}"
    rounded: "{rounded.sm}"
    padding: "0.25rem 0.625rem"
  tag-warning:
    backgroundColor: "{colors.yellow-card-tint}"
    textColor: "{colors.yellow-card-text}"
    rounded: "{rounded.sm}"
    padding: "0.25rem 0.625rem"
  card:
    backgroundColor: "{colors.tunnel-black}"
    rounded: "{rounded.lg}"
    padding: "1.5rem"
  nav-link-active:
    backgroundColor: "{colors.bench-gray}"
    textColor: "{colors.pitch-green-bright}"
    typography: "{typography.label}"
    rounded: "{rounded.default}"
    padding: "0.5rem 1rem"
---

# Design System: R-GOL System Reklamacji

## Overview

**Creative North Star: "Tablica sędziowska"**

Interfejs działa jak tablica sędziego technicznego przy linii bocznej: każda sprawa ma jeden jednoznaczny stan, liczby i terminy da się odczytać z odległości, a kolory znaczą to samo co na boisku. Zielony to „gramy dalej” (akcja, potwierdzenie, Twój ruch), żółty to ostrzeżenie, a czerwony to sprawa, która przekroczyła albo zaraz przekroczy granicę. Sportowy charakter marki R-GOL wynika z dyscypliny i rytmu, nie z dekoracji: wąskie wersaliki Oswald jak na tablicy wyników, ciemna murawa w tle i jedna jasna zieleń, która prowadzi wzrok do kolejnej czynności.

To narzędzie pracy dla sprzedawcy przy ladzie, nie witryna sklepu. Nie ma banerów, zdjęć produktów ani promocyjnych wezwań. Jedynym mocnym, świecącym elementem jest „Przyjmij reklamację”. Nie jest to też urzędowy druk: zamiast ciasnych rubryk i drobnego tekstu są duże cele dotyku (48 px), czytelna hierarchia, grupowanie w karty i chipy, które przyjmują reklamację jednym kliknięciem.

Motyw ciemny jest domyślny (prototyp), a jasny zachowuje te same role z innymi wartościami. Protokół A4 jest zawsze czarny na białym, niezależnie od motywu.

**Key Characteristics:**
- Ciemna, tonalnie warstwowana murawa (`#131313` → `#0e0e0e` → `#1b1b1b` → `#2a2a2a`) i jeden akcent: Pitch Green.
- Wersaliki Oswald do nagłówków, etykiet, przycisków i liczb, a Inter do treści i danych.
- Statusy jak kartki sędziowskie: zawsze kropka, tekst i kolor, nigdy sam kolor.
- Kompaktowy, techniczny kontur: promienie 4–12 px, cienkie ramki, brak dekoracyjnych gradientów.
- Stany wyrażone atrybutami ARIA (`aria-current`, `aria-invalid`), a nie osobnymi klasami.

## Colors

Paleta to nocny stadion: prawie czarne powierzchnie, kredowo-szary tekst i jedna zieleń murawy, a żółć i czerwień kartek tylko dla stanów.

### Primary
- **Pitch Green** (#70b52c): tło głównej akcji (`.btn--primary`, „Przyjmij reklamację” w menu), zaznaczony chip, aktywna pigułka filtra, licznik `.badge`. Tekst na niej zawsze On-Pitch (#0d2000), bo biały ma za słaby kontrast.
- **Pitch Green Bright** (#92da4e; w jasnym motywie **Pitch Green Ink** #396a00): zielony *tekst* i ikony, czyli linki, aktywna pozycja menu, numer protokołu, akcent w logo „.COM”, belka `.section-title`.
- **Pitch Tint** (rgb(112 181 44 / 0.12)): tło banera sukcesu, kafelka terminu i tagu „zasadna”.

### Neutral
- **Stadium Night** (#131313 / jasny: #f3f4f1): tło strony.
- **Tunnel Black** (#0e0e0e / jasny: #ffffff): sidebar, karty, pasek akcji formularza.
- **Bench Gray** (#1b1b1b / jasny: #f7f8f5): sekcje wewnątrz kart, nagłówki tabel, wiersz pod kursorem.
- **Turf Shadow** (#2a2a2a / jasny: #eceee9): pola formularza, chipy, przyciski drugorzędne; hover #353535 / #e1e4dc.
- **Chalk Line** (#e2e2e2 / jasny: #1b1c1c): tekst podstawowy; **Chalk Muted** (#c1cab3 / #454a3f) tekst drugorzędny; **Chalk Faint** (#8b947f / #6b7263) placeholdery i drugie linie w komórkach.
- **Floodlight White** (#ffffff / jasny: #000000): nagłówki.
- **Touchline** (#333333 / jasny: #d4d7cf) ramki i hover pól; **Touchline Faint** (#1f2937 / #e5e7eb) delikatne podziały.

### Status
- **Yellow Card** (#eab308): ostrzeżenie (termin się zbliża); tekst #fcd34d w ciemnym motywie, #7a5500 w jasnym.
- **Red Card** (#ef4444): błąd, „pilne”, „odrzucona”, ramka pola z błędem; tekst #ffb4ab w ciemnym motywie, #ba1a1a w jasnym.

### Named Rules
**The One Green Rule.** Pitch Green jako wypełnienie oznacza wyłącznie akcję, wybór albo stan pozytywny. Nigdy nie zalewa dużych powierzchni; na tłach występuje tylko jako 12–14% tint.

**The Card Rule.** Status sprawy pokazujemy jak kartkę sędziego: kropka, słowo i kolor razem. Kolor nigdy nie jest jedynym nośnikiem informacji, a każdy tekst statusu ma kontrast co najmniej 4.5:1 w obu motywach.

## Typography

**Display Font:** Oswald (zastępczo Arial Narrow, sans-serif). Wąskie, wysokie wersaliki tablicy wyników: nagłówki, etykiety, przyciski, numery protokołów i liczby KPI.
**Body Font:** Inter (zastępczo system-ui). Neutralny krój do treści, danych w tabelach i wpisywania w formularzach.
**Mono Font:** ui-monospace, Cascadia Mono, Consolas. Kody SKU, numery zamówień i IBAN.

### Hierarchy
- **Display** (Oswald 700, clamp(1.75rem → 2.25rem), wysokość linii 1.1, tracking 0.01em, wersaliki): tytuł strony `h1`, jeden na widok.
- **Scoreboard** (Oswald 700, 2.25rem, 1.1): wartości kafelków KPI `.stat__value`.
- **Headline** (Oswald 600, 1.25rem, 1.1, wersaliki): `h2`, tytuły kart i sekcji, wartości kafelków meta.
- **Body** (Inter 400, 1rem, 1.6): treść, wartości pól. **Body Small** (Inter 400, 0.875rem): tabele, alerty, callouty.
- **Label** (Oswald 600, 0.8125rem, tracking 0.06em, wersaliki): przyciski, chipy, pigułki, pozycje menu. Nagłówki kolumn: 0.75rem, tracking 0.08em.
- **Micro Label** (Oswald 600, 0.6875rem, tracking 0.1em, wersaliki): etykiety KPI, `.label`, podpis marki, eyebrow (0.75rem).

**The Scoreboard Rule.** Oswald jest dla tego, co się odczytuje rzutem oka (nagłówki, etykiety, liczby, przyciski), a Inter dla tego, co się czyta lub wpisuje. Oswald nigdy nie składa akapitów ani wartości w polach formularza.

## Layout

Mobile first: style bazowe to telefon, a media queries tylko rozszerzają układ. Progi w rem skalują się razem z powiększeniem: 30rem (widoki mobilne), 48rem (tablet), 64rem (desktop: stały sidebar 16.25rem po lewej i przyklejony topbar), 80rem (dodatki w topbarze).

- Szkielet panelu to `.app` z nazwanymi obszarami `sidebar / topbar / content`. Treść ma maksymalnie 90rem szerokości, wyśrodkowana, z marginesem bocznym `--page-gutter` (1rem → 1.5rem).
- Formularz składa się z kart; każda sekcja to siatka 6 kolumn, a pola zajmują `span 2` (`.field--third`) lub `span 3` (`.field--half`) od tabletu. Na telefonie wszystko ma pełną szerokość.
- Pasek akcji formularza jest `sticky` u dołu i rozciąga się od krawędzi do krawędzi. Na telefonie przyciski zajmują pełną szerokość.
- Kafelki meta i KPI to `auto-fit` z `minmax(11–13rem, 1fr)`. Tabela danych ma `min-width: 60rem` w przewijanym kontenerze.
- Widoki mobilne (`/m/*`, `/status/*`) to kolumna o szerokości maksymalnie 30rem z przyklejonym nagłówkiem.
- Rytm odstępów: 0.25 / 0.5 / 1 / 1.5 / 2.5 rem (`--space-xs`, `--space-1` … `--space-4`). Odstęp między kartami treści wynosi 1.5rem, a wewnątrz kart 1rem.

**The Counter Rule.** Cele kliknięcia przy ladzie są duże: pola formularza mają co najmniej 48 px wysokości, a przyciski ikonowe 44 × 44 px.

## Elevation & Depth

Głębię buduje przede wszystkim odcień powierzchni, a nie cień. Od najgłębszej: Tunnel Black (sidebar, karty) → Stadium Night (strona) → Bench Gray (sekcje w kartach) → Turf Shadow (kontrolki). W jasnym motywie kolejność jest ta sama, tylko odcienie są jasne.

**Shadow Vocabulary**
- `--shadow-card`: `0 10px 25px rgb(0 0 0 / 0.35)` w ciemnym, `0 4px 16px rgb(0 0 0 / 0.06)` w jasnym. Pomocniczy cień kart i pływającego przełącznika motywu.
- `--glow-brand`: `0 0 16px rgb(112 181 44 / 0.4)` (jasny: `0 0 12px … / 0.25`). Wyłącznie główna akcja.
- `--focus-ring`: `0 0 0 2px #70b52c`. Fokus pól, uzupełniony obrysem `:focus-visible` 3px (zieleń zmieszana 60% z bielą, offset 3px).
- Okno dialogowe: `0 0 0 100vmax rgb(0 0 0 / 0.72)` jako przyciemnienie tła oraz `--shadow-card`.
- Kartka A4 na ekranie: `0 20px 50px rgb(0 0 0 / 0.5)`; na papierze bez cienia.

**The Tonal Pitch Rule.** Nową warstwę wyróżniamy krokiem odcienia i cienką ramką Touchline Faint, a nie nowym cieniem. Poświata `--glow-brand` przysługuje tylko jednemu elementowi na ekranie: głównej akcji.

## Shapes

Kompaktowy, techniczny kontur. Promienie: 0.25rem (tagi, etykiety, belka tytułu sekcji, kartka A4), 0.5rem (przyciski, pola, chipy, pozycje menu), 0.75rem (karty, panele, alerty, kafelki KPI), pełne zaokrąglenie (pigułki filtrów, wyszukiwarka w topbarze, licznik, przycisk konta, przełącznik motywu).

Ramki są cienkie (1px Touchline Faint na kartach, 1.5px na przyciskach i polach). Stan elementu pokazuje cała ramka i tło, nigdy pasek z jednej strony: alerty, kafelki KPI ze stanem i pilne karty mobilne mają pełną 1px ramkę w kolorze stanu (50–70% krycia) na tincie 12–16%, callout ma pełną ramkę Pitch Green 40%. Kropki statusu (`.status-dot`, `.tag::before`) są pełnymi kółkami w kolorze tekstu.

## Components

### Buttons
Krótkie komendy wersalikami, jak gwizdek sędziego.
- **Primary** (`.btn--primary`): tło Pitch Green, tekst On-Pitch, Oswald 600 0.875rem, padding 0.75rem 1.5rem, promień 0.5rem, poświata `--glow-brand`. Hover: #7dc731 i uniesienie o 1px; active: #62a025, bez uniesienia.
- **Secondary** (`.btn--secondary`): tło Turf Shadow, tekst Chalk Line; hover #353535.
- **Ghost** (`.btn--ghost`): przezroczyste tło, ramka Touchline 1.5px, tekst Chalk Muted; hover: tekst i ramka jaśnieją.
- Rozmiary: `--sm` (0.375rem 1rem, 0.75rem) i `--lg` (1rem 2.5rem, 1.125rem). Disabled: przezroczystość 0.5, kursor `not-allowed`, bez poświaty.

### Chips and Choice Cards
Wybór jednym kliknięciem zamiast pisania.
- `.chip` / `.choice-card`: ukryty natywny radio lub checkbox, klikalna jest cała etykieta. Tło Turf Shadow, Label wersalikami, promień 0.5rem.
- Zaznaczenie przez `:has(input:checked)`: tło Pitch Green i tekst On-Pitch. `.chip--toggle` dodaje „+ ” → „✓ ”.
- Fokus klawiatury ukrytego inputu rysuje obrys całego chipa; błąd to wewnętrzny obrys 1.5px Red Card.

### Pills (filtry)
Pełne zaokrąglenie, Label, tło Turf Shadow. Aktywny filtr (`aria-current`) ma tło Pitch Green, a licznik `.pill__count` siedzi w środku. Pigułka „pilne” ma tekst Red Card, dopóki nie jest aktywna.

### Tags and Labels
- `.tag`: kartka statusu z kropką, Oswald 600 0.75rem wersalikami, promień 0.25rem. Warianty: `--success` (Pitch Tint i zielony tekst), `--warning` (żółty tint i tekst), `--danger` (czerwony tint i tekst).
- `.label`: mniejsza etykieta 0.6875rem; `.label--brand` ma tło Pitch Green.

### Cards and Panels
- `.card`: Tunnel Black, ramka 1px Touchline Faint, promień 0.75rem, padding 1.5rem, `--shadow-card`. Główny kontener sekcji formularza i rejestru.
- `.panel`: Bench Gray, padding 1rem; `.panel--inset` schodzi o stopień głębiej (Tunnel Black).
- `.stat`: kafelek KPI z etykietą Micro Label i wartością Scoreboard; `--danger` i `--success` barwią etykietę i liczbę.

### Inputs
- `.field`: etykieta nad kontrolką, kolumna z odstępem 0.25rem. Kontrolka: Turf Shadow, ramka 1.5px przezroczysta, min. 3rem wysokości, promień 0.5rem, Inter 500.
- Hover: ramka Touchline. Fokus: ramka Pitch Green i `--focus-ring`, bez opóźnienia.
- Błąd serwera: `[aria-invalid="true"]` daje ramkę Red Card pogrubioną dookoła o 1px (`box-shadow: 0 0 0 1px`), zawsze z komunikatem `.field__error` („⚠ ”, 0.875rem 600, Red Card Text). `:user-invalid` dopiero po interakcji. Disabled: przezroczystość 0.5.
- Modyfikatory: `.input--mono` (kody), `.input--price` (zielona, pogrubiona kwota), `.input--iban` (mono 1.25rem, tracking 0.15em), `.field--highlight` (pole wyróżnione w Bench Gray).

### Navigation
- Sidebar (desktop): logo „R-GOL.COM” z dopiskami, menu pionowe, a na dole karta statusu punktu. Na telefonie menu to poziomy, przewijany pasek.
- `.main-nav__link`: Label, tekst Chalk Muted; hover tło Turf Shadow; `aria-current="page"` daje tło Bench Gray i zielony tekst. Pierwsza pozycja „Przyjmij reklamację” to CTA z tłem Pitch Green i poświatą.
- Topbar: lokalizacja punktu (Micro Label), wyszukiwarka-pigułka, przełącznik motywu, linki konta. Od 64rem przyklejony, z półprzezroczystym tłem i rozmyciem 12px.

### Alerts and Callouts
- `.alert`: pełna 1px ramka w kolorze stanu na tincie, promień 0.75rem. `--success` (Pitch Tint, tekst 600) po przekierowaniu 303 z `role="status"`; `--danger` (czerwony tint) z podsumowaniem błędów i `role="alert"`.
- `.callout`: Bench Gray, pełna 1px ramka Pitch Green (40%), ikonka „ℹ ” w wersji jednozdaniowej.

### Data Table
Rejestr spraw. Nagłówki kolumn to Oswald wersalikami na Bench Gray; komórki mają Inter 0.875rem, padding 1rem i dolną ramkę Touchline Faint; hover wiersza daje tło Bench Gray. Numer sprawy `.data-table__id` jest zapisany Oswaldem 1.125rem, a druga linia w komórce (`small`) ma kolor Chalk Faint.

### Signature: Protokół A4 (`.sheet`)
Kartka 210 mm, zawsze czarny tekst na białym tle (lokalne nadpisanie tokenów), Inter 0.875rem, wysokość linii 1.45. Na ekranie unosi się nad ciemnym tłem z cieniem; przy `@media print` drukuje się tylko kartka, bez cienia i nawigacji.

### Signature: Karta mobilna i oś czasu
`.m-card` w widokach telefonu i statusu klienta: Tunnel Black, ramka 1px Touchline Faint, promień 0.75rem; `--danger` (pilna / odrzucona) ma pełną ramkę Red Card i zawsze tag statusu w treści. `.timeline` pokazuje etapy reklamacji; bieżący krok jest oznaczony `aria-current="step"`.

## Do's and Don'ts

### Do:
- **Do** używać tokenów ról (`--color-brand`, `--color-surface-raised`, `--color-danger-text` …) zamiast surowych wartości hex; jasny motyw nadpisuje tylko role.
- **Do** dawać każdemu statusowi kropkę, słowo i kolor (`.tag--success`, `.tag--warning`, `.tag--danger`).
- **Do** wyrażać stany atrybutami: `aria-current="page"` dla aktywnej nawigacji i filtrów, `aria-invalid="true"` dla pól z błędem.
- **Do** utrzymywać pola formularza na co najmniej 3rem (48 px) wysokości, a przyciski ikonowe na 44 × 44 px.
- **Do** sprawdzać kontrast tekstu (co najmniej 4.5:1) w motywie ciemnym i jasnym; zielony tekst to #92da4e na ciemnym i #396a00 na jasnym tle.
- **Do** animować tylko kolor, tło, ramkę, cień i transform (150ms ease) i tylko w `prefers-reduced-motion: no-preference`.
- **Do** drukować protokół A4 zawsze czarno na białym, niezależnie od motywu.

### Don't:
- **Don't** projektować jak witryna sklepu internetowego: bez banerów promocyjnych, zdjęć produktów w roli dekoracji i krzykliwych wezwań. To narzędzie pracy przy ladzie.
- **Don't** projektować jak urzędowy druk: bez ciasnych rubryk, drobnego tekstu poniżej 0.6875rem i ścian pól bez grupowania w karty.
- **Don't** używać Pitch Green jako dużego wypełnienia tła ani dawać `--glow-brand` więcej niż jednemu elementowi na ekranie.
- **Don't** stawiać białego tekstu na Pitch Green; tekst na zieleni to zawsze #0d2000.
- **Don't** przekazywać statusu samym kolorem ani usuwać obrysu `:focus-visible` bez zamiennika.
- **Don't** składać akapitów ani wartości pól Oswaldem; treść i dane to Inter.
- **Don't** dodawać nowych cieni do budowania hierarchii; nowa warstwa to krok odcienia i ramka Touchline Faint.
- **Don't** oznaczać stanu paskiem z jednej strony zaokrąglonego pola (`border-left`, `border-top` ani wewnętrzny cień); stan to pełna ramka w kolorze stanu i tint tła.
