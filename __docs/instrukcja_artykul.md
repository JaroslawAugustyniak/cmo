# Artykuły na blog: instrukcja obsługi

Skrypt `__tools/artykul.py` pisze artykuł ze źródłami, FAQ i postami na Facebooka oraz Instagram. Może też przygotować prompt do zdjęcia i scenariusz rolki.

**Wszystkie polecenia uruchamiaj z katalogu projektu (`cmo/`).**

---

## 1. Zanim zaczniesz

- Działa kontener PHP (`wp_php`), bo skrypt czyta z bazy listę poradni.
- Lokalna baza jest zsynchronizowana z produkcją.
- Claude Code jest zalogowany.

---

## 2. Najczęstsze polecenie

Artykuł z planu tematów, od razu z promptem do zdjęcia:

```bash
python3 __tools/artykul.py napisz --plan __docs/plan_tematow_blog_grudzien_2026_styczen_2027.md --nr 4 --zdjecie
```

`--nr` to numer tematu w planie. **Bez `--zdjecie` prompt do obrazka nie powstanie.** Pisanie trwa zwykle kilka minut.

---

## 3. Wszystkie polecenia

### Nowy artykuł

```bash
# temat z planu
python3 __tools/artykul.py napisz --plan __docs/plan_tematow_blog_luty_2027.md --nr 3

# własny temat
python3 __tools/artykul.py napisz --temat "Jaskra: kto powinien zbadać wzrok"

# komplet: artykuł, zdjęcie i scenariusz rolki
python3 __tools/artykul.py napisz --plan __docs/plan_tematow_blog_luty_2027.md --nr 3 --zdjecie --scenariusz
```

| Opcja | Działanie |
|---|---|
| `--zdjecie` | dodaje opis i prompt zdjęcia |
| `--scenariusz` | dodaje scenariusz rolki |
| `--dlugosc 900` | orientacyjna liczba słów (domyślnie 700) |
| `--model <nazwa>` | inny model Claude niż w Twoich ustawieniach |

### Dodatki do gotowego artykułu

```bash
A=__docs/artykuly/nowy-rok-bilans-zdrowia-program-moje-zdrowie-krok-po-kroku

python3 __tools/artykul.py zdjecie $A      # prompt do zdjęcia
python3 __tools/artykul.py scenariusz $A   # scenariusz rolki
python3 __tools/artykul.py html $A         # ponowne utworzenie HTML z artykul.json
```

`zdjecie` i `scenariusz` przyjmują też dowolny plik `.md` lub `.txt` z gotowym tekstem.

### Nowy plan tematów

```bash
python3 __tools/tematy_bloga.py --okres "marzec 2027, kwiecień 2027" --liczba 10
python3 __tools/tematy_bloga.py --okres "2027-03" --liczba 5 --podglad   # tylko pokazuje dane, nic nie wysyła
```

Plan trafia do `__docs/`.

---

## 4. Gdzie są wyniki

Folder `__docs/artykuly/<tytul>/`:

| Plik | Do czego służy |
|---|---|
| `artykul.md` | czytanie i akceptacja; zawiera uwagi, meta opis, posty i źródła |
| `artykul.html` | wklejenie do WordPressa (treść, FAQ, źródła) |
| `artykul.json` | dane, z których powstaje HTML |
| `zdjecie.md` | prompt, tekst alternatywny, nazwa pliku, lista kontrolna |
| `scenariusz.json` | scenariusz rolki (dalej: `__docs/instrukcja_rolki.md`) |

Skrypt nie nadpisuje plików. Kolejne wersje dostają dopisek `_v2`, `_v3`, a ponowne `napisz` tworzy nowy folder z numerem na końcu.

Sam grafiki nie rysuje. Prompt z `zdjecie.md` wklej do wybranego generatora obrazów.

---

## 5. Zasady treści i kontrola

Skrypt przekazuje modelowi te zasady:

- prosty język, bez infantylizmu, krótkie zdania, wyjaśnione skróty;
- linki w tekście, a przy przepisach, NFZ, refundacji i terminach do stron `gov.pl`;
- bez zwrotów typowych dla modeli językowych („warto pamiętać”, „kluczowy”, „podsumowując”, „nie tylko..., ale także”, myślniki w zdaniach);
- fakty medyczne tylko ze źródeł z listy `__tools/zrodla_medyczne.txt`.

Po napisaniu skrypt sprawdza źródła, linki, typowe zwroty i fragmenty skopiowane ze źródeł. Znalezione sprawy wypisuje na początku `artykul.md` w sekcji **„⚠ Do poprawienia przed publikacją”**.

Kontrola nie sprawdza, czy informacje są prawdziwe ani czy tekst brzmi naturalnie. To trzeba przeczytać.

---

## 6. Poprawki w tekście

`artykul.html` powstaje z `artykul.json`, więc **zmiany wpisane w `artykul.md` do niego nie trafią**.

- Drobne poprawki możesz zrobić od razu w edytorze WordPressa.
- Większe zrób w `artykul.json` (pola `tresc_markdown` i `faq`), a potem uruchom `html`. Powstanie `artykul_v2.html`.

Polecenie `html` nie powtarza kontroli.

---

## 7. Przed publikacją

- [ ] Sekcja „⚠ Do poprawienia” jest załatwiona.
- [ ] Punkty z sekcji „Do weryfikacji przez lekarza” są wyjaśnione.
- [ ] Lekarz zatwierdził treść.
- [ ] Linki się otwierają, a przepisy są aktualne w dniu publikacji.
- [ ] Są linki do poradni, profilu lekarza i e-rejestracji (jeśli pasują do tematu). Skrypt ich nie dodaje, więc dopisz je ręcznie.
- [ ] Zdjęcie jest sprawdzone według listy z `zdjecie.md`.

Link do artykułu w poście na Facebooku uzupełnij o znaczniki UTM:

```
<adres-artykulu>?utm_source=facebook&utm_medium=post&utm_campaign=<temat>
```

W `utm_medium` wpisz `post`, `rolka` albo `relacja`. W `utm_campaign` używaj małych liter, bez polskich znaków i spacji (np. `mojezdrowie`).

---

## 8. Częste problemy

| Objaw | Rozwiązanie |
|---|---|
| `nie można uruchomić PHP w kontenerze` lub `odczyt bazy nieudany` | uruchom kontener z WordPressem |
| `nie znaleziono programu claude` | ustaw zmienną `CLAUDE_BIN` |
| `w planie ... nie ma tematu nr` | sprawdź numer i nazwę pliku planu |
| Nie ma `zdjecie.md` | uruchom `artykul.py zdjecie <folder>` |
| `NIE PUBLIKOWAĆ: brak choć jednego otwartego źródła` | wygeneruj artykuł ponownie albo zweryfikuj źródła ręcznie |
