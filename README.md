# Newinky - Moderní Agregátor Českých Zpráv

Newinky jsou pokročilý agregátor zpráv zaměřený na český mediální trh. Projekt automaticky shromažďuje, filtruje a prezentuje obsah z desítek relevantních RSS zdrojů v reálném čase. Systém je navržen s důrazem na čitelnost, rychlost a inteligenci při zpracování duplicitního obsahu.

## Hlavní Funkcionality

### Agregace a Kategorizace
Systém sleduje široké spektrum zdrojů rozdělených do logických kategorií, jako jsou Domácí, Politika, Zahraniční, Ekonomika, Technologie, Sport, Věda, Kultura a další. Každý zdroj má definovanou barvu a ikonu pro snadnou vizuální orientaci.

### Inteligentní Deduplikace
Projekt využívá algoritmus pro porovnávání podobnosti titulků. Pokud se stejná zpráva objeví ve více zdrojích, systém automaticky vybere verzi z důvěryhodnějšího zdroje (na základě interního ratingu) nebo nejnovější publikovanou verzi. Tím se eliminuje informační šum a opakující se zprávy.

### Multimediální Žebříčky
Kromě zpráv systém v reálném čase sleduje a agreguje žebříčky popularity napříč různými platformami:
- **Hudba:** Top skladby a alba z Apple Music (možnost přepínání zemí CZ, SK, US, UK atd.).
- **Filmy a Seriály:** Aktuální trendy z iTunes a Netflixu (včetně lokálních dat pro ČR).
- **Televize:** Nejsledovanější pořady z archivu iVysílání České televize.
Data jsou dynamicky scrapována a cachována, aby uživatel měl vždy přehled o tom, co aktuálně hýbe světem zábavy.

### Hodnocení Důvěryhodnosti
Každý zpravodajský zdroj má přiřazen koeficient důvěryhodnosti (1-10). Uživatelé tak mohou preferovat zprávy z veřejnoprávních médií nebo hloubkových analýz před bulvárními deníky.

### Pokročilé Zpracování Textu
Backend obsahuje robustní logiku pro opravu kódování (mojibake), což je častý problém českých RSS feedů. Systém automaticky detekuje a opravuje špatně dekódované znaky s diakritikou, čímž zajišťuje konzistentní a profesionální vzhled textu.

### Moderní Uživatelské Rozhraní
Front-end je postaven jako Single Page Application (SPA) s využitím moderního designového stylu glassmorphism. Podporuje pět vizuálních témat:
- Midnight (tmavé s fialovými akcenty)
- Aurora (tmavé se zelenými akcenty)
- Contrast (vysoký kontrast pro maximální čitelnost)
- Ivory (čistý světlý design)
- Sand (teplý, papírový vzhled)

## Technická Architektura

### Backend (PHP)
- **API Endpointy:** Poskytují data pro novinky, články, žebříčky a kategorie ve formátu JSON.
- **Caching:** Vlastní souborový cache systém s nastavitelným TTL, který minimalizuje zátěž externích serverů a zrychluje odezvu aplikace.
- **Parsing:** Efektivní zpracování XML/RSS feedů s podporou pro mediální přílohy a rozšíření.
- **Security:** Sanitizace vstupů a ochrana proti běžným webovým hrozbám.

### Frontend (Vanilla JavaScript & CSS)
- **Výkon:** Využití virtual scrollingu pro plynulé procházení tisíců zpráv i na mobilních zařízeních.
- **Vyhledávání:** Pokročilé full-text vyhledávání, které ignoruje diakritiku (search-friendly).
- **Interaktivita:** Podpora pro drag & drop řazení kategorií a ukládání uživatelských preferencí do localStorage.
- **PWA:** Plná podpora progresivní webové aplikace včetně manifestu a ikon, což umožňuje instalaci na plochu telefonu.

## Struktura Projektu

- **index.php**: Hlavní router a front controller aplikace.
- **src/api/**: PHP skripty obsluhující jednotlivé API požadavky.
- **src/helpers.php**: Jádro aplikace obsahující logiku pro fetchování, caching a opravu textu.
- **assets/js/app.js**: Kompletní frontendová logika, správa stavu (state management) a UI komponenty.
- **assets/css/style.css**: Rozsáhlý stylový předpis definující témata a glassmorphism efekty.
- **templates/index.html**: Šablona pro SPA shell.
- **cache/**: Adresář pro dočasné ukládání JSON dat ze zdrojů.

## Instalace a Nastavení

### Požadavky
- Webový server (Apache / Nginx) s podporou PHP 8.1 nebo novějším.
- Rozšíření PHP: `curl`, `mbstring`, `simplexml`, `iconv`, `dom`.

### Postup
1. Naklonujte repozitář do kořenového adresáře vašeho serveru.
2. Zajistěte, aby měl webový server práva pro zápis do adresáře `cache/`.
3. V případě použití Apache je k dispozici přiložený `.htaccess` pro správné směrování API požadavků.
4. Aplikace je okamžitě připravena k běhu na adrese vašeho domény.

## Konfigurace Zdrojů
Zdroje a jejich parametry (URL, barva, důvěryhodnost) lze upravovat v souboru `src/helpers.php` ve funkci `hn_sources()`. Každý zdroj je definován jako asociativní pole v rámci seznamu.

## Licence
Projekt je vyvíjen pro osobní i komunitní účely. Všechna práva na obsah článků náleží původním vydavatelům, na které aplikace korektně odkazuje.
