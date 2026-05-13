# Deployment na InfinityFree - krok za krokem

## 1. Vytvor MySQL databazi v Control Panelu

1. V Control Panelu klikni **MySQL Databases**
2. **Create New Database**: `serialy`
3. Po vytvoreni si zapis zobrazene udaje:
   - **Hostname**: napr. `sql200.infinityfree.com`
   - **Database**: napr. `epiz_38123456_serialy`
   - **Username**: napr. `epiz_38123456`
   - **Password**: tvoje heslo

## 2. Importuj SQL data do databaze

1. V Control Panelu klikni vedle databaze **Admin** (otevre phpMyAdmin)
2. V phpMyAdmin vyber svou databazi v levem panelu
3. Zalozka **Import**
4. Choose File -> vyber `sql/database_schema_infinityfree.sql`
5. Klikni **Go** (mel by byt zeleny uspech)
6. Opakuj s `sql/demo_data_infinityfree.sql`
7. Po importu vidis 7 tabulek v levem panelu

## 3. Uprav konfiguraci pro InfinityFree

1. Zkopiruj `config/config.infinityfree.example.php` jako `config/config.php`
2. Otevri `config/config.php` a vypln udaje z bodu 1
3. Uloz

## 4. Pripravme finalni strukturu pro nahrani

InfinityFree pouziva slozku `htdocs/` jako webroot.
Musime tedy zploštit strukturu - obsah `public/` -> `htdocs/`.

**Co nahrat na FTP do `htdocs/`:**

```
htdocs/
├── index.php              <- z `index.infinityfree.php`, prejmenuj na `index.php`!
├── .htaccess              <- z `htaccess.infinityfree`, prejmenuj na `.htaccess`!
├── routes.php             <- z korene projektu
├── src/                   <- cela slozka
│   ├── Core/
│   ├── Models/
│   ├── Controllers/
│   └── Middleware/
├── config/
│   └── config.php         <- TVOJE upravene (s DB udaji InfinityFree)
└── vendor/
    └── autoload.php       <- nas rucni autoloader
```

**NENAHRAVAT** na hosting:
- Slozka `public/` (uz nepotrebujeme - htdocs je primo webroot)
- Slozka `sql/` (uz importovano do DB)
- Slozka `docs/` (jen dokumentace)
- Soubor `composer.json`, `.gitignore`, `README.md`
- Soubory s `.example.php`
- `index.infinityfree.php` (uz je prejmenovan na index.php)
- `htaccess.infinityfree` (uz je prejmenovan na .htaccess)

## 5. Pripoj se pres FTP (FileZilla)

1. Stahni FileZilla: https://filezilla-project.org/
2. V InfinityFree Control Panelu najdi **FTP Details**
3. Zapis si Host, Username, Password
4. V FileZille:
   - Host: (z Control Panelu)
   - Username: (z Control Panelu)
   - Password: (z Control Panelu)
   - Port: 21
   - Connect

## 6. Nahraj soubory

1. Vpravo (server) prejdi do slozky `htdocs/`
2. Vlevo (lokalne) najdi pripravenou strukturu
3. **DULEZITE V FILEZILLE**: View -> "Force showing hidden files" (jinak `.htaccess` se nenahraje!)
4. Pretahni soubory zleva doprava
5. Pockej, az se vsechny soubory nahraji

## 7. Otestuj

V prohlizeci otevri:
```
https://tvojesubdomena.rf.gd/api/series
```

Mel bys videt JSON s 4 serialy.

## Caste problemy

| Problem | Reseni |
|---|---|
| **Strankou se zobrazuje InfinityFree placeholder** | Pockej 5-10 minut, hosting se aktivuje. Pak refresh. |
| **500 Internal Server Error** | Spatny `config.php` (zkontroluj DB udaje). Zkontroluj prava souboru (644). |
| **404 Not Found** | `.htaccess` se nenahral. Force showing hidden files v FileZille a nahraj znovu. |
| **Database connection failed** | Cekej, az InfinityFree dokonci aktivaci DB (par minut). Zkontroluj hostname. |
| **PHP version too old** | V Control Panelu -> PHP Version Manager nastav 8.0+. |

## Ověření v Postmanu

GET request:
```
https://tvojesubdomena.rf.gd/api/series
```
Mel bys videt JSON.

POST request (s API klicem):
```
URL: https://tvojesubdomena.rf.gd/api/series
Method: POST
Headers:
  Content-Type: application/json
  X-API-Key: demo_api_key_abc123xyz789
Body (raw, JSON):
{
  "title": "Lost",
  "year_start": 2004,
  "country": "USA"
}
```
