# Rolki wideo: instrukcja obsługi

Dwa renderery tworzą pionowe rolki (1080×1920, 30 kl./s) z pliku `scenariusz_rolka.json`:

| Rolka | Kod | Dane rolki |
|---|---|---|
| Z artykułu | `__tools/rolka_blog/` | `__docs/artykuly/<artykul>/rolka/` |
| Przedstawiająca lekarza | `__tools/rolka_lekarza/` | `__docs/lekarze/<imie-nazwisko>/rolka/` |

Zawartość folderu `rolka/`:

| Element | Co to jest |
|---|---|
| `scenariusz_rolka.json` | teksty, układ i tekst lektora (ten plik edytujesz) |
| `voice/` | nagrania lektora |
| `preview/` | klatki i podglądy |
| `<plik_wynikowy>.mp4` | gotowy film |

**Wszystkie polecenia uruchamiaj z katalogu projektu (`cmo/`).**

---

## 1. Jednorazowe przygotowanie

Biblioteki (po przeniesieniu projektu na inny komputer; wymagany Node.js):

```bash
(cd __tools/rolka_blog && npm ci)
(cd __tools/rolka_lekarza && npm ci)
```

Klucz ElevenLabs (po drugiej linii wklej klucz i naciśnij Enter, nie wyświetli się):

```bash
mkdir -p ~/.config/elevenlabs
read -rs K && echo "$K" > ~/.config/elevenlabs/key && chmod 600 ~/.config/elevenlabs/key
```

Klucza nie zapisuj w projekcie, bo to katalog strony WordPress. Z tego samego powodu nie wgrywaj na serwer folderów `__tools/` i `__docs/`.

---

## 2. Polecenia

Ustaw zmienną, żeby nie przepisywać nazwy folderu:

```bash
A=twoje-wsparcie-w-ciazy-z-polozna-poz-w-skierniewicach   # artykuł
L=dominika-wojsz                                          # lekarz
```

### Rolka z artykułu

```bash
node __tools/rolka_blog/render.js $A --still 10                  # klatka z 10. sekundy
node __tools/rolka_blog/render.js $A --scene 2 --draft           # szybki podgląd planszy 2
node __tools/rolka_blog/render.js $A --from 12 --to 20 --draft   # fragment 12-20 s
node __tools/rolka_blog/render.js $A                             # cały film

node __tools/rolka_blog/lektor.js $A --sprawdz                   # co zostanie nagrane (nic nie wysyła)
node __tools/rolka_blog/lektor.js $A --plansza 3                 # nagranie jednej planszy
node __tools/rolka_blog/lektor.js $A                             # wszystkie brakujące
```

### Rolka lekarza

```bash
node __tools/rolka_lekarza/render.js $L --still 4
node __tools/rolka_lekarza/render.js $L --scene 2 --draft
node __tools/rolka_lekarza/render.js $L --from 0 --to 8 --draft
node __tools/rolka_lekarza/render.js $L

node __tools/rolka_lekarza/lektor.js $L --sprawdz
node __tools/rolka_lekarza/lektor.js $L --plansza 1
node __tools/rolka_lekarza/lektor.js $L
```

### Gdzie trafiają wyniki

| Polecenie | Wynik |
|---|---|
| `--still` | `preview/klatka_<sekunda>.png` |
| `--scene`, `--from`/`--to` | `preview/` (z `--draft` w połowie rozdzielczości) |
| pełny render | `<plik_wynikowy>.mp4`, **nadpisuje poprzedni** |
| `lektor.js` | `voice/` |

- Drafty zawierają lektora, jeśli nagranie istnieje.
- `--bez-lektora` pomija nagrania.
- Jeśli chcesz zachować poprzedni film, skopiuj go przed pełnym renderem.

---

## 3. Nowa rolka

### Z artykułu

```bash
python3 __tools/artykul.py scenariusz __docs/artykuly/$A
mkdir -p __docs/artykuly/$A/rolka
cp -n __docs/artykuly/$A/scenariusz.json __docs/artykuly/$A/rolka/scenariusz_rolka.json
```

Przed nagraniem lektora dopisz w sekcji `audio.lektor`:

```json
"voice_id": "2AI3SLYKkKZsvZEiHd3D"
```

### Lekarza

```bash
mkdir -p __docs/lekarze/imie-nazwisko/rolka
cp -n __docs/lekarze/dominika-wojsz/rolka/scenariusz_rolka.json __docs/lekarze/imie-nazwisko/rolka/
```

Zdjęcie zapisz w `__docs/lekarze/imie-nazwisko/`. W scenariuszu zmień teksty na ekranie, teksty lektora, ścieżkę zdjęcia (`plik`), `projekt.tytul` i `projekt.plik_wynikowy`.

---

## 4. Edycja scenariusza

### Plansza

| Pole | Znaczenie |
|---|---|
| `nr` | numer planszy |
| `tlo` | `bezowe` albo `akcentowe` (zielone) |
| `lektor` | tekst do nagrania |
| `linie` | elementy na ekranie, od góry |
| `ikony` | ikony na planszy |
| `start_y_px` | gdzie zaczyna się treść (domyślnie 190) |
| `dlugosc_s` | **tylko rolka lekarza:** długość planszy |

### Typy linii (`typ`)

| Typ | Wygląd | Domyślny `rozmiar` | Domyślny `odstep_przed` |
|---|---|---|---|
| `naglowek` | duży napis | 100 (plansza 1: 130) | 16 |
| `linia` | mały tekst | 46 | 30 |
| `akapit` | tekst odsłaniany słowo po słowie | 46 | 40 |
| `checkbox` | kwadrat z „ptaszkiem” i tekst | 46 | 30 |
| `etykieta` | napis w prostokącie | 38 | 24 |
| `dymek` | napis w ramce | 84 | 40 |
| `logo` | logo przychodni | | 0 |
| `zdjecie` | **tylko rolka lekarza:** zdjęcie w kółku | | 30 |

Pierwsza linia planszy ma domyślnie odstęp 0.

### Pola linii

| Pole | Znaczenie |
|---|---|
| `tekst` | treść; wyświetla się tak, jak wpisana (wielkie i małe litery) |
| `akcent` | `true`: kolor akcentu |
| `odstep_przed` | odstęp nad linią |
| `rozmiar` | wielkość czcionki |
| `max_szerokosc_px` | szerokość, przy której tekst się zawija lub zmniejsza (maks. 920) |
| `odstep_miedzy_wierszami` | tylko nagłówek dzielony przez `\n` |
| `bez_lamania` | `true`: długi nagłówek zmniejsza się, zamiast dzielić na dwa |
| `przekreslenie` | `true`: przekreślony nagłówek |
| `pelna_szerokosc` | tylko logo: wyśrodkowane na całą szerokość |
| `wysrodkuj` | **tylko rolka lekarza:** wyśrodkowanie (nagłówek, linia, etykieta) |
| `pojawia_sie_s` | **tylko rolka lekarza:** sekunda pojawienia się, liczona od początku planszy |

- **Nowy wiersz:** `\n`, np. `"BADANIA?\nPORÓD?"`. Działa w nagłówku, linii, akapicie i checkboxie.
- **Skala:** `rozmiar`, `odstep_przed` i `odstep_miedzy_wierszami` są mnożone przez 1,3.

Zdjęcie (rolka lekarza):

```json
{ "typ": "zdjecie", "plik": "../dominika-wojsz.jpg", "srednica_px": 920,
  "powiekszenie": 1.0, "przesun_x": 0, "przesun_y": 0 }
```

`powiekszenie` 1.2 przybliża kadr, a `przesun_y` -0.05 przesuwa go w górę.

### Ikony

```json
{ "nazwa": "phone", "przy_linii_nr": 2, "pozycja": "na_wysokosci_linii",
  "x": 880, "y": 800, "skala": 0.7 }
```

- **Nazwy:** `thermo`, `throat`, `drop`, `mug`, `bed`, `bottle`, `pills`, `warn`, `phone`, `heart`, `baby`, `form`, `home`, `clock48`.
- **`pozycja`:** `stala_przy_naglowku` (prawy górny róg) albo `na_wysokosci_linii`.
- **`x`, `y`, `skala`:** opcjonalne; `x` i `y` to środek ikony.

---

## 5. Czasy

| | Rolka z artykułu | Rolka lekarza |
|---|---|---|
| Długość planszy | liczona z ilości tekstu i nagrania; pola `czas` i `dlugosc_s` są **ignorowane** | `dlugosc_s`; bez tego pola liczona sama |
| Pojawianie się elementów | liczone samo; `pojawia_sie_s` **ignorowane** | `pojawia_sie_s`; bez tego pola liczone samo |

- Nagranie lektora wydłuża planszę, jeśli się w niej nie mieści: 0,7 s przed głosem + nagranie + 0,6 s po nim.
- Te dwie przerwy zmienisz w `render.js` (`VOICE_AT`, `VOICE_TAIL`). Działają na wszystkie plansze.

---

## 6. Lektor

### Automatycznie przez `lektor.js`

Nagrania mają nazwy `plansza_<nr>_<skrót>.mp3`. Skrót zależy od tekstu i głosu, więc po zmianie tekstu trzeba nagrać planszę ponownie. Każde nagranie zużywa znaki z limitu ElevenLabs.

### Ręcznie nagrane w ElevenLabs

Pobierz MP3 i nazwij:

```
rolka/voice/plansza_1.mp3
rolka/voice/plansza_2.mp3
```

- Ręczny plik ma pierwszeństwo przed automatycznym.
- Zmiana tekstu w scenariuszu go nie odłącza, więc po zmianie treści sam(a) podmień plik.
- Żeby wrócić do automatu, usuń lub przemianuj `plansza_N.mp3`.
- Rozszerzenie musi być małymi literami (`.mp3`).

### Wymowa

Skróty w polu `lektor` zapisuj tak, jak mają brzmieć, np. `pe-o-zet`, `en-ef-zet`, `e-ka-gie`. Tekstu na ekranie to nie zmienia.

---

## 7. Częste problemy

| Objaw | Przyczyna i rozwiązanie |
|---|---|
| Plansza bez głosu, `lektor: 6/7 nagrań` | brak nagrania albo zmieniony tekst; uruchom `lektor.js <folder> --sprawdz`, potem nagraj planszę |
| Film nie ma nowych zmian | render nie był uruchomiony po edycji |
| `Brak scenariusza w ...` | zła nazwa folderu lub brak `rolka/scenariusz_rolka.json` |
| Błąd przy odczycie scenariusza | błąd w JSON (brakujący przecinek lub cudzysłów) |
| `UWAGA: plansza N trwa ...` | `dlugosc_s` jest za krótkie w stosunku do `pojawia_sie_s` |
| Tekst zasłonięty w aplikacji | „dolna krawędź plansz” (wypisywana na początku) powinna być do 1650 px |
| Nieostre logo | podmień `assets/logo.png.webp` w folderze renderera na wersję o szerokości min. 1000 px |

---

## 8. Przed publikacją

- Lekarz zatwierdza treści medyczne, a w rolce o lekarzu także sam opis i zdjęcie.
- Sprawdzone są terminy przyjęć, zakres usług i literówki.
- Film obejrzany w całości z dźwiękiem.
- Na Instagramie rolki powyżej 3 minut nie są polecane nowym odbiorcom; krótsze rolki są zwykle częściej oglądane do końca.
