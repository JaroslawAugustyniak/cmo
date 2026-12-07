# Plan Wdrożenia Modyfikacji Strony (SEO / LLM / UX) oraz Promocji (SEM / Facebook / Instagram) dla Centrum Medycznego Ogrodowa

**Serwis:** `centrumogrodowa.pl`  
**Lokalizacja główna:** Skierniewice (oraz filie regionalne)  
**Model realizacji:** Kompleksowa opieka techniczno-marketingowa (Freelancer B2B / Useme.com)

---

## 1. Diagnoza stanu obecnego (Wnioski z GSC i GA4)

Analiza danych z Google Search Console oraz Google Analytics 4 za ostatni kwartał pokazuje bardzo silną pozycję marki lokalnie, ale jednocześnie wyraźną utratę konwersji na podstronach specjalistycznych:

* **Dominacja ruchu organicznego:** Google Organic odpowiada za **84,8% wszystkich sesji** (17 720 wejść w kwartale) przy wysokim wskaźniku zaangażowania (61,9%).
* **Priorytet Mobile-First:** **81,4% kliknięć z wyszukiwarki** odbywa się na urządzeniach mobilnych.
* **Niewykorzystany potencjał Social Media:** Ruch z Facebooka stanowi zaledwie **~0,2%** wszystkich odwiedzin (~50 sesji na kwartał), a obecność na Instagramie wymaga zbudowania od podstaw.
* **Pojawiający się ruch z AI (LLM):** Odnotowano już **79 sesji bezpośrednio z ChatGPT**, co potwierdza rosnącą rolę wyszukiwarek konwersacyjnych przy wyborze lekarza.
* **Niski CTR na frazach specjalistycznych:** Podczas gdy zapytania brandowe osiągają blisko 80% CTR, zapytania o konkretne specjalizacje (np. *okulista skierniewice*, *ginekolog skierniewice*, *urolog skierniewice*) generują setki wyświetleń przy niskiej klikalności (**2,7% – 7,6%**), ponieważ pacjenci uciekają do serwisów zewnętrznych (np. ZnanyLekarz) w poszukiwaniu konkretów.

---

## 2. Etap I: Optymalizacja SEO, UX oraz widoczności w AI / LLM na stronie WWW

Celem prac na stronie jest zamiana pasywnej wizytówki w kompletne narzędzie informacyjno-rezerwacyjne, które zatrzyma pacjenta na witrynie i dostarczy precyzyjnych danych algorytmom Google oraz modelom AI.

### A. Wdrożenie ujednoliconego szablonu podstron poradni (Wzorzec: Poradnia Urologiczna)
Każda poradnia specjalistyczna zostanie przebudowana według stałego układu sekcji zoptymalizowanego pod smartfony:
1. **Nagłówek H1 z lokalizacją:** Np. *„Poradnia Urologiczna Skierniewice – Diagnostyka i Leczenie (NFZ oraz Prywatnie)”*.
2. **Kafelki form przyjęć na samej górze strony:** Wyraźne rozróżnienie ścieżek:
   * **NFZ:** Wymagane skierowanie (lub jego brak w określonych poradniach), zasady rejestracji przez IKP / telefon / osobiście.
   * **Wizyta Prywatna:** Brak skierowania, szybkie terminy, bezpośredni link do e-rejestracji.
3. **Rozbudowany wykaz usług i diagnostyki:** Szczegółowy opis badań wykonywanych na miejscu (np. USG, biopsje, programy DILO, badania laboratoryjne).
4. **Sekcja „W jakich dolegliwościach pomagamy?” (Long-Tail SEO):** Lista objawów i jednostek chorobowych (np. *kamica nerkowa, przerost prostaty, nietrzymanie moczu*), odpowiadająca na konkretne zapytania wpisywane przez pacjentów w Google.
5. **Instrukcja przygotowania do wizyty i badań:** Praktyczne wskazówki obniżające stres pacjenta (np. *wypełniony pęcherz przed USG układu moczowego*, *badanie PSA przed konsultacją*).
6. **Cennik konsultacji i procedur komercyjnych:** Przejrzysta tabela cenowa lub bezpośrednie podpięcie dedykowanego cennika (jak w przypadku subdomeny `ginekologia.centrumogrodowa.pl/cennik/`).
7. **Sekcja FAQ (Najczęściej zadawane pytania):** Zwijane odpowiedzi (akordion) na najczęstsze pytania pacjentów danej poradni.
8. **Mobilny pasek Sticky CTA:** Przypięty do dolnej krawędzi ekranu smartfona pasek z dwoma przyciskami szybkiej akcji: **`📞 Zadzwoń teraz`** oraz **`📅 E-Rejestracja`**.

### B. Przebudowa podstron lekarzy (Wzorzec: lek. Natalia Leśnik-Jackowska)
Przekształcenie wizytówek lekarzy z klasycznego „CV” w karty nastawione na konwersję i SEO lokalne:
* **Ramka praktyczna na górze profilu:** Miejsce przyjęć (konkretny adres placówki), dzień/godziny przyjęć, przyjmowane grupy wiekowe (dorośli / dzieci), status wizyt (**NFZ** vs **Wizyty płatne**), klikalny link do właściwej poradni oraz cennika, a także przyciski **E-Rejestracja** i **Zadzwoń**.
* **Zakres konsultacji i obszarów leczenia:** Wypunktowana lista schorzeń i procedur wykonywanych przez danego specjalistę (zweryfikowana na podstawie oficjalnych kwalifikacji lekarza).
* **Uporządkowane wykształcenie i certyfikaty (E-E-A-T):** Czytelna prezentacja specjalizacji, certyfikatów (np. USG PTG, Kolposkopii PTGiP), badań klinicznych i staży zagranicznych.

### C. Blog tematyczny z przypisaniem do specjalizacji (Content Marketing)
* Publikacja **2 merytorycznych artykułów poradnikowych miesięcznie**, przypisanych bezpośrednio do konkretnych poradni (np. *„Jak przygotować się do badania USG jamy brzusznej?”*, *„Bilans zdrowia osoby dorosłej na NFZ – program Moje Zdrowie”*).
* Każdy wpis zawiera wewnętrzne linkowanie kierujące bezpośrednio do odpowiedniej podstrony poradni, profilu lekarza oraz systemu e-rejestracji.

### D. SEO Techniczne i dane strukturalne Schema.org pod LLM / AI (GEO)
Rozbudowa możliwości zainstalowanej wtyczki **Rank Math** (która w wersji darmowej generuje jedynie ogólne schematy `Organization` i `WebPage`) poprzez wdrożenie dedykowanego kodu **JSON-LD**:
* **`MedicalClinic` oraz `MedicalSpecialty`:** Dla każdej poradni z osobna (powiązanie lokalizacji, telefonu i specjalizacji medycznej).
* **`Physician`:** Na podstronach lekarzy (powiązanie imienia i nazwiska, tytułu, uczelni, specjalizacji oraz miejsca zatrudnienia `worksFor` z placówką).
* **`FAQPage`:** Dla sekcji pytań i odpowiedzi na podstronach poradni (umożliwia wyświetlanie wyników rozszerzonych bezpośrednio w Google oraz ułatwia cytowanie przez ChatGPT / Gemini).
* **Uporządkowanie struktury subdomen i linkowania:** Spójne połączenie głównej domeny `centrumogrodowa.pl` z dedykowanymi podstronami cenników oraz wizytówką **Google Business Profile (Google Maps)**.

---

## 3. Etap II: Strategia SEM (Google Ads)

Na obecnym etapie **rekomenduje się utrzymanie budżetu mediowego Google Ads na poziomie 0 zł** (wstrzymanie stałych kampanii w wyszukiwarce):
* **Uzasadnienie:** Strona posiada bardzo wysoką widoczność organiczną w Skierniewicach (ponad 17 tys. sesji bezpłatnych w kwartale). Płacenie za kliknięcia w wyszukiwarce przed uporządkowaniem treści i konwersji na podstronach poradni prowadziłoby do przepalania budżetu.
* **Wykorzystanie taktyczne (opcjonalne w przyszłości):** Uruchomienie punktowych kampanii w Google Ads lub Google Maps wyłącznie w sytuacjach doraźnych — np. przy otwarciu nowej poradni komercyjnej, promocji wysokomarżowych badań diagnostycznych lub szybkim zapełnianiu wolnych terminów u wybranych specjalistów prywatnych.

---

## 4. Etap III: Promocja w Social Media (Facebook & Instagram)

Celem działań na Facebooku oraz Instagramie jest budowanie rozpoznawalności marki w regionie (**Skierniewice + promień 15 km**), edukacja pacjentów oraz zwiększenie udziału ruchu z mediów społecznościowych z obecnych 0,2%.

### A. Zasady komunikacji (Zgodność z prawem medycznym)
* Wszystkie publikacje mają charakter **edukacyjno-informacyjny oraz profilaktyczny** (bez nachalnej reklamy naruszającej przepisy o działalności leczniczej).
* Każda publikacja przechodzi szybką akceptację merytoryczną ze strony placówki przed emisją.

### B. Harmonogram publikacji i filary treści (6–8 postów / m-c)
Publikacje realizowane są **1–2 razy w tygodniu** równolegle (z dopasowaniem formatu) na **Facebooku** oraz **Instagramie**:
1. **Wtorek – Edukacja i Profilaktyka:** Krótkie poradniki zdrowotne, przygotowanie do badań laboratoryjnych i obrazowych, profilaktyka sezonowa, cykl *„Fakty i Mity”*.
2. **Czwartek – Informacje operacyjne i NFZ:** Wyjaśnienie zasad korzystania ze świadczeń (np. e-skierowania, zapisy przez IKP), promocja bezpłatnych programów profilaktycznych NFZ, informacje o dostępnych terminach w poradniach.
3. **Sobota – Zespół i Zaufanie:** Cykl *„Poznaj naszego lekarza”* (wykorzystujący rozbudowane biogramy ze strony WWW), prezentacja nowoczesnego sprzętu diagnostycznego oraz zaplecza przychodni.

### C. Synergia kanałów: Blog $\rightarrow$ Post (FB/IG) $\rightarrow$ Rolka (Reels)
Każdy większy temat opracowany na potrzeby strony WWW jest dystrybuowany w trzech formatach:
1. **Artykuł ekspercki na blogu (`centrumogrodowa.pl`):** Pełne opracowanie tematu budujące widoczność w Google (SEO).
2. **Post graficzny na Facebooku i Instagramie:** Skondensowane podsumowanie w formie czytelnej grafiki / karuzeli z przekierowaniem do artykułu lub e-rejestracji.
3. **Rolka (Reels – krótkie wideo lub dynamiczna animacja tekstowo-graficzna, 15–30 sek.):** Przygotowywana dla najważniejszych i najbardziej angażujących tematów (np. *„3 objawy, których nie warto lekceważyć”*, *„Jak w 2 minuty zapisać się na wizytę online”*). Rolki zapewniają najwyższe zasięgi organiczne wśród lokalnych odbiorców na obu platformach.

### D. Precyzyjne kampanie płatne Meta Ads (Facebook & Instagram)
* Ręczna konfiguracja kampanii w **Menedżerze Reklam Meta** (zamiast przycisku „Promuj post”).
* Wąskie geotargetowanie lokalne (**Skierniewice + 15 km**) z podziałem na dopasowane grupy odbiorców (np. profilaktyka 50+, badania dla kobiet, pediatria dla rodziców 25–45 lat).
* Kontrolowany miesięczny budżet mediowy (limit do **800 zł / m-c**), rozliczany przejrzyście na podstawie zestawienia wydatków z panelu Meta Ads.

---

## 5. Harmonogram wdrożenia (Pierwsze 3 miesiące)

| Okres | Prace na stronie WWW (SEO / UX / LLM) | Działania Social Media (FB / IG / Meta Ads) |
|---|---|---|
| **Miesiąc 1** | • Wdrożenie szablonu poradni (pilotaż: Urologia + 2–3 kluczowe poradnie).<br>• Wdrożenie szablonu profilu lekarza (pilotaż + kolejne specjalizacje).<br>• Wdrożenie mobilnego paska Sticky CTA oraz bazowego Schema.org (`MedicalClinic`, `Physician`).<br>• Publikacja 2 artykułów blogowych. | • Uporządkowanie i spójny branding profili Facebook oraz Instagram.<br>• Start regularnego harmonogramu (6–8 postów/m-c).<br>• Publikacja pierwszych 1–2 rolek edukacyjnych.<br>• Uruchomienie lokalnych kampanii zasięgowych Meta Ads (Skierniewice + 15 km). |
| **Miesiąc 2** | • Rozbudowa kolejnych podstron poradni specjalistycznych i wizytówek lekarzy.<br>• Wdrożenie sekcji FAQ wraz ze schematem `FAQPage` JSON-LD.<br>• Audyt linkowania wewnętrznego (w tym subdomeny z cennikami) i aktualizacja Google Maps.<br>• Publikacja 2 artykułów blogowych. | • Kontynuacja cyklu publikacji (edukacja, NFZ, prezentacja lekarzy).<br>• Kolejne 1–2 rolki/animacje oparte na wpisach blogowych.<br>• Optymalizacja grup odbiorców i kreacji w kampaniach Meta Ads. |
| **Miesiąc 3** | • Domknięcie wdrożenia szablonów dla pozostałych poradni.<br>• Analiza zmian CTR i ruchu w Google Search Console oraz GA4 po 90 dniach.<br>• Publikacja 2 artykułów blogowych i doprecyzowanie treści pod zapytania z długiego ogona. | • Skalowanie najlepiej konwertujących formatów postów i rolek.<br>• Kwartalne podsumowanie zasięgów, zaangażowania i przejść na stronę e-rejestracji. |

---

## 6. Podsumowanie kosztowe współpracy

* **Stały abonament miesięczny za kompleksową obsługę (SEO, przebudowa strony, wdrożenia Schema.org/LLM, 2 artykuły blogowe/m-c, prowadzenie Facebooka i Instagrama, grafiki, rolki oraz obsługa reklam Meta Ads):** **3 500 – 4 000 zł netto / m-c** (rozliczenie za pośrednictwem Useme.com).
* **Budżet mediowy Meta Ads (Facebook + Instagram):** **do 800 zł / m-c** (zwrot faktycznie poniesionych kosztów emisji reklam na podstawie raportu z Menedżera Reklam Meta).
* **Budżet mediowy Google Ads:** **0 zł / m-c** (rekomendowane wstrzymanie na start ze względu na silne wyniki organiczne).