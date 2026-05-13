# Serialy API

REST API pro evidenci serialu, serii, epizod a uzivatelskych zaznamu
o tom, co kdo videl. Semestralni prace predmetu APR + DBS + WAP.

## Verejne API

API je nasazene a dostupne na verejne domene:

**https://serialyapi.gamer.gd**

Hlavni stranka (welcome page) obsahuje prehled endpointu, demo pristupy
a interaktivni tlacitka pro otestovani API primo z prohlizece.

Hosting: InfinityFree (PHP 8 + MySQL + HTTPS).

## Demo pristupy

V demo datech jsou pripraveni dva testovaci uzivatele:

| Username | Heslo | API klic |
|---|---|---|
| `demo_user` | `demo123` | `demo_api_key_abc123xyz789` |
| `admin` | `demo123` | `admin_api_key_secret999` |

API klic posli v hlavicce pozadavku:
```
X-API-Key: demo_api_key_abc123xyz789
```

## O projektu

API umoznuje:
- spravovat katalog serialu (CRUD nad serialy, seriemi, epizodami)
- registrovat uzivatele a jim pak priradit, ktere epizody videli
- zanrove kategorizovani serialu (M:N vztah)

Veskera komunikace je ve formatu JSON. Modifikace dat vyzaduji autentizaci
pres API klic v hlavicce `X-API-Key`. Cteni katalogu (GET) je verejne.

## Pouzite technologie

- **PHP 8.0+** (ciste OOP, bez frameworku)
- **MySQL/MariaDB** (utf8mb4, InnoDB)
- **PDO** (databazova vrstva, parametrizovane dotazy)
- **Composer** (PSR-4 autoloading)
- **Apache** (mod_rewrite pro routing)
- Nasazeni na **InfinityFree** (verejny PHP+MySQL hosting)

## Architektura

```
Klient (Postman/Browser/Frontend)
        |
        v
   Apache (.htaccess)
        |
        v
   index.php
        |
        v
   Router  ──>  AuthMiddleware (volitelne)
        |
        v
   Controller (validace, business logika)
        |
        v
   Model (mini-ORM, Active Record)
        |
        v
   Database (PDO)
        |
        v
       MySQL
```

Aplikace pouziva vlastni mini-ORM postaveny nad PDO (vzor Active Record).
Vsechny dotazy jsou parametrizovane (ochrana proti SQL injection).

## Struktura projektu

```
serialy-api/
├── public/                    # Webovy root pro lokalni vyvoj (XAMPP)
│   ├── index.php
│   └── .htaccess
├── src/
│   ├── Core/                  # Jadro aplikace
│   │   ├── Database.php       # PDO singleton
│   │   ├── Model.php          # Bazovy model (mini-ORM)
│   │   ├── Router.php         # Routovani requestu
│   │   ├── Request.php        # Obal HTTP requestu
│   │   └── Response.php       # JSON odpovedi
│   ├── Models/                # Konkretni modely (1 na tabulku)
│   ├── Controllers/           # Logika endpointu
│   └── Middleware/
│       └── AuthMiddleware.php # Overeni API klice
├── config/
│   ├── config.example.php             # Sablona pro lokal
│   ├── config.infinityfree.example.php # Sablona pro production
│   └── config.php                      # Skutecna konfigurace (NENI v Gitu)
├── docs/
│   └── er-diagram.png         # ER diagram databaze
├── sql/
│   ├── database_schema.sql              # Schema pro lokal
│   ├── demo_data.sql                    # Demo data pro lokal
│   ├── database_schema_infinityfree.sql # Schema pro InfinityFree
│   └── demo_data_infinityfree.sql       # Demo data pro InfinityFree
├── vendor/
│   └── autoload.php           # Rucni PSR-4 autoloader
├── routes.php                 # Definice vsech API tras
├── index.infinityfree.php     # Vstupni bod pro production
├── htaccess.infinityfree      # Apache config pro production
├── .htaccess
├── .gitignore
├── composer.json
├── DEPLOYMENT_INFINITYFREE.md # Navod na nasazeni
└── README.md
```

## Instalace - lokalni vyvoj (XAMPP/WAMP)

1. Naklonuj repozitar do `htdocs/` nebo `www/`:
   ```bash
   git clone https://github.com/martinvins/serialy-api.git
   cd serialy-api
   ```

2. Vytvor databazi - v MySQL Workbench / phpMyAdmin spust:
   - `sql/database_schema.sql` (vytvori databazi i tabulky)
   - `sql/demo_data.sql` (naplni demo data)

3. Vytvor konfiguraci:
   ```bash
   cp config/config.example.php config/config.php
   ```
   Uprav v `config.php` udaje k databazi (pro WAMP staci default).

4. Otevri v prohlizeci:
   ```
   http://localhost/serialy-api/public/api/series
   ```

## Nasazeni na production

Detailni postup je v `DEPLOYMENT_INFINITYFREE.md`.

## Dokumentace API

Detailni dokumentace vsech endpointu (s parametry, prikladovymi requesty
a response, chybovymi stavy) je v souboru
[`docs/api-documentation.md`](docs/api-documentation.md).

## Rychly priklad pouziti

**Seznam serialu (verejny):**
```bash
curl https://serialyapi.gamer.gd/api/series
```

**Detail serialu:**
```bash
curl https://serialyapi.gamer.gd/api/series/1
```

**Vytvoreni serialu (vyzaduje autentizaci):**
```bash
curl -X POST https://serialyapi.gamer.gd/api/series \
     -H "Content-Type: application/json" \
     -H "X-API-Key: demo_api_key_abc123xyz789" \
     -d '{"title":"Lost","year_start":2004,"year_end":2010,"country":"USA"}'
```

**Smazani serialu:**
```bash
curl -X DELETE https://serialyapi.gamer.gd/api/series/5 \
     -H "X-API-Key: demo_api_key_abc123xyz789"
```

## Architektonicke principy

Projekt dodrzuje:

- **KISS** (Keep It Simple, Stupid) - zadne zbytecne abstrakce, vlastni mini-ORM misto Doctrine
- **DRY** (Don't Repeat Yourself) - sdilena CRUD logika v bazove tride Model
- **Divide and Conquer** - kazda trida ma jednu odpovednost (Database, Model, Router, Controller, Middleware)
- **OOP** - dedicnost (vsechny modely dedi z Model, controllery z Controller), zapouzdreni
- **PSR-4** autoloading

## Bezpecnost

- Hesla hashovana pres bcrypt (`password_hash` s `PASSWORD_BCRYPT`)
- API klice generovane pres `random_bytes(32)` (kryptograficky bezpecne)
- Vsechny SQL dotazy jako prepared statements (ochrana pred SQL injection)
- Whitelist nazvu sloupcu v `Model::where()` (ochrana proti dynamic injection)
- `password_hash` a `api_key` se nikdy nevraceji v API odpovedich
- Citlive soubory (`config/config.php`) v `.gitignore`
- Nasazeni pres HTTPS (Let's Encrypt na InfinityFree) - zajisti integritu komunikace
- Autorizace - uzivatel muze mazat jen sve zaznamy ve `watched`

## Splneni pozadavku zadani

| Pozadavek | Splneno |
|---|---|
| Vlastni navrzena databaze | ANO - 7 tabulek, ER diagram v docs/ |
| API reagujici na HTTP(S) pozadavky | ANO - na verejne domene |
| Vsechny 4 SQL operace (INSERT, UPDATE, DELETE, SELECT) | ANO |
| JSON vystup | ANO |
| Identita odesilatele (autentizace) | ANO - X-API-Key |
| Integrita obsahu | ANO - HTTPS (Let's Encrypt) |
| OOP | ANO |
| ORM | ANO - vlastni mini-ORM (Active Record) |
| Verejna dokumentace | ANO - README |
| ER model s popisem | ANO - docs/er-diagram.png |
| Demo data a pristupy | ANO |
| Verejne nasazeni | ANO - https://serialyapi.gamer.gd |

## Autor

**Martin Vins**  
Email: vins1@seznam.cz  
Vysoka skola banska - Technicka univerzita Ostrava  
Predmety: APR (Algoritmizace a programovani), DBS (Databazove systemy), WAP (Webove aplikace)  
Akademicky rok 2025/2026
