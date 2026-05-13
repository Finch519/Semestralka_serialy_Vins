# API Dokumentace - Serialy API

Verze: 1.0  
Base URL (produkce): `https://serialyapi.gamer.gd`  
Base URL (lokal): `http://localhost/serialy-api/public`  
Autor: Martin Vins

## Obsah

- [Obecne informace](#obecne-informace)
- [Autentizace](#autentizace)
- [Chybove odpovedi](#chybove-odpovedi)
- [Endpointy](#endpointy)
  - [Serialy](#serialy)
  - [Serie](#serie)
  - [Epizody](#epizody)
  - [Uzivatele](#uzivatele)
  - [Sledovane epizody](#sledovane-epizody)
- [Priklady pouziti](#priklady-pouziti)

---

## Obecne informace

### Format komunikace

- Request body i odpovedi jsou ve formatu **JSON**
- Hlavicka `Content-Type: application/json` u POST/PUT/PATCH
- Kodovani: UTF-8

### HTTP metody a operace

| Metoda | Vyznam | SQL operace |
|---|---|---|
| GET | Cteni dat | SELECT |
| POST | Vytvoreni | INSERT |
| PUT/PATCH | Uprava | UPDATE |
| DELETE | Smazani | DELETE |

### HTTP status kody

| Kod | Vyznam | Kdy nastava |
|---|---|---|
| 200 | OK | Uspech (GET, UPDATE, DELETE) |
| 201 | Created | Uspesne vytvoreni (POST) |
| 400 | Bad Request | Chybny vstup (chybi pole, neplatne hodnoty) |
| 401 | Unauthorized | Chybi/neplatny API klic |
| 403 | Forbidden | Nemate opravneni (napr. mazani cizich dat) |
| 404 | Not Found | Zaznam neexistuje |
| 409 | Conflict | Poruseni unique constraintu |
| 500 | Server Error | Vnitrni chyba serveru |

---

## Autentizace

API pouziva **autentizaci pres API klic** v HTTP hlavicce.

### Ziskani API klice

Pri registraci uzivatele (`POST /api/users`) dostanete v odpovedi
vygenerovany `api_key`. Klic je vracen **jen jednou** - ulozte si jej.

V demo datech jsou pripraveni dva testovaci uzivatele:

| Username | Heslo | API klic |
|---|---|---|
| `demo_user` | `demo123` | `demo_api_key_abc123xyz789` |
| `admin` | `demo123` | `admin_api_key_secret999` |

### Pouziti API klice

V kazdem chranenem pozadavku posilejte hlavicku:

```
X-API-Key: vas_api_klic
```

### Verejne vs. chranene endpointy

**Verejne** (bez API klice):
- `GET /api/series`, `GET /api/series/{id}`
- `GET /api/seasons`, `GET /api/seasons/{id}`
- `GET /api/episodes`, `GET /api/episodes/{id}`
- `POST /api/users` (registrace)

**Chranene** (vyzaduji API klic):
- Vsechny ostatni endpointy

---

## Chybove odpovedi

Vsechny chyby maji jednotny format:

```json
{
  "error": true,
  "message": "Popis chyby"
}
```

V debug rezimu (lokalni vyvoj) muze odpoved obsahovat i `file` a `line`
pro snadnejsi ladeni. V produkci je debug vypnut.

---

## Endpointy

### Serialy

#### `GET /api/series` - Seznam vsech serialu

**Autentizace:** Neni potreba

**Response 200:**
```json
{
  "count": 4,
  "data": [
    {
      "id": 1,
      "title": "Breaking Bad",
      "description": "Ucitel chemie zjisti, ze ma rakovinu...",
      "year_start": 2008,
      "year_end": 2013,
      "country": "USA",
      "created_at": "2026-05-08 10:37:54"
    }
  ]
}
```

---

#### `GET /api/series/{id}` - Detail serialu

**Autentizace:** Neni potreba

**URL parametry:**
- `id` (int) - ID serialu

**Response 200:**
```json
{
  "data": {
    "id": 1,
    "title": "Breaking Bad",
    "description": "Ucitel chemie zjisti...",
    "year_start": 2008,
    "year_end": 2013,
    "country": "USA",
    "created_at": "2026-05-08 10:37:54"
  }
}
```

**Response 404:**
```json
{ "error": true, "message": "Serial s ID 99 neexistuje" }
```

---

#### `POST /api/series` - Vytvoreni serialu

**Autentizace:** Vyzadovana

**Request body:**
```json
{
  "title": "Lost",
  "description": "Skupina lidi po havarii letadla...",
  "year_start": 2004,
  "year_end": 2010,
  "country": "USA"
}
```

| Pole | Typ | Povinne |
|---|---|---|
| title | string | ANO |
| description | string | NE |
| year_start | int | ANO |
| year_end | int | NE |
| country | string | NE |

**Response 201:**
```json
{
  "message": "Serial vytvoren",
  "data": {
    "title": "Lost",
    "year_start": 2004,
    "year_end": 2010,
    "country": "USA",
    "id": 5
  }
}
```

**Response 400:**
```json
{ "error": true, "message": "Chybi povinna pole: title, year_start" }
```

**Response 401:**
```json
{ "error": true, "message": "Chybi hlavicka X-API-Key..." }
```

---

#### `PUT/PATCH /api/series/{id}` - Uprava serialu

**Autentizace:** Vyzadovana

**Poznamka:** PUT i PATCH se chovaji stejne - aktualizuji jen poslana pole.

**Request body** (vsechna pole volitelna):
```json
{
  "title": "Novy nazev",
  "year_end": 2024
}
```

**Response 200:**
```json
{
  "message": "Serial upraven",
  "data": { ... }
}
```

---

#### `DELETE /api/series/{id}` - Smazani serialu

**Autentizace:** Vyzadovana

**Pozor:** Pri smazani serialu se kaskadove smazou i vsechny jeho serie a epizody.

**Response 200:**
```json
{ "success": true, "message": "Serial s ID 5 smazan" }
```

---

### Serie

#### `GET /api/seasons` - Seznam serii

**Autentizace:** Neni potreba

**Query parametry (volitelne):**
- `series_id` - filtrovat jen serie konkretniho serialu

**Priklad:** `GET /api/seasons?series_id=1` vrati jen serie Breaking Bad.

**Response 200:**
```json
{
  "count": 5,
  "data": [
    {
      "id": 1,
      "series_id": 1,
      "season_number": 1,
      "year": 2008,
      "episode_count": 7
    }
  ]
}
```

---

#### `GET /api/seasons/{id}` - Detail serie

**Autentizace:** Neni potreba

#### `POST /api/seasons` - Vytvoreni serie

**Autentizace:** Vyzadovana

**Request body:**
```json
{
  "series_id": 1,
  "season_number": 3,
  "year": 2010,
  "episode_count": 13
}
```

| Pole | Typ | Povinne |
|---|---|---|
| series_id | int | ANO |
| season_number | int | ANO |
| year | int | NE |
| episode_count | int | NE |

#### `PUT/PATCH /api/seasons/{id}` - Uprava
#### `DELETE /api/seasons/{id}` - Smazani

---

### Epizody

#### `GET /api/episodes` - Seznam epizod

**Autentizace:** Neni potreba

**Query parametry:**
- `season_id` - filtrovat jen epizody dane serie

**Priklad:** `GET /api/episodes?season_id=1` vrati epizody prvni serie Breaking Bad.

#### `GET /api/episodes/{id}` - Detail epizody

#### `POST /api/episodes` - Vytvoreni epizody

**Autentizace:** Vyzadovana

**Request body:**
```json
{
  "season_id": 1,
  "episode_number": 4,
  "title": "Cancer Man",
  "air_date": "2008-02-17",
  "duration_minutes": 48
}
```

| Pole | Typ | Povinne |
|---|---|---|
| season_id | int | ANO |
| episode_number | int | ANO |
| title | string | ANO |
| air_date | string (YYYY-MM-DD) | NE |
| duration_minutes | int | NE |

#### `PUT/PATCH /api/episodes/{id}` - Uprava
#### `DELETE /api/episodes/{id}` - Smazani

---

### Uzivatele

#### `POST /api/users` - Registrace uzivatele

**Autentizace:** Neni potreba (toto je registrace)

**Request body:**
```json
{
  "username": "novyuzivatel",
  "email": "novy@example.com",
  "password": "tajneheslo"
}
```

| Pole | Typ | Povinne | Poznamka |
|---|---|---|---|
| username | string | ANO | Unikatni |
| email | string | ANO | Unikatni |
| password | string | ANO | Min. 6 znaku doporuceno |

**Response 201:**
```json
{
  "message": "Uzivatel vytvoren. Ulozte si api_key, uz ho neuvidite.",
  "data": {
    "id": 3,
    "username": "novyuzivatel",
    "email": "novy@example.com",
    "created_at": "2026-05-09 14:30:00",
    "api_key": "f47ac10b58cc4372a5670e02b2c3d479..."
  }
}
```

**Response 409:**
```json
{ "error": true, "message": "Username nebo email uz existuje" }
```

#### `GET /api/users` - Seznam uzivatelu

**Autentizace:** Vyzadovana

V odpovedi se nikdy nevraci `password_hash` ani `api_key`.

#### `GET /api/users/{id}` - Detail uzivatele
#### `DELETE /api/users/{id}` - Smazani uzivatele

---

### Sledovane epizody

#### `GET /api/watched` - Seznam epizod, ktere jsem videl

**Autentizace:** Vyzadovana

Vraci **jen zaznamy prihlaseneho uzivatele** (z hlavicky API klice).

**Response 200:**
```json
{
  "count": 4,
  "data": [
    {
      "id": 1,
      "user_id": 1,
      "episode_id": 1,
      "watched_at": "2024-01-10 20:30:00"
    }
  ]
}
```

#### `POST /api/watched` - Oznacit epizodu jako zhlednutou

**Autentizace:** Vyzadovana

**Request body:**
```json
{
  "episode_id": 5
}
```

| Pole | Typ | Povinne |
|---|---|---|
| episode_id | int | ANO |

**Poznamka:** `user_id` se odvozuje automaticky z API klice. Klient ho neposila.

**Response 409:** Pokud uz uzivatel tuto epizodu oznacil jako zhlednutou.

#### `DELETE /api/watched/{id}` - Odstraneni zaznamu

**Autentizace:** Vyzadovana

Mazat lze pouze sve zaznamy. Pokus o smazani ciziho vrati 403 Forbidden.

---

## Priklady pouziti

### cURL

```bash
# Verejne cteni
curl https://serialyapi.gamer.gd/api/series

# Vytvoreni s API klicem
curl -X POST https://serialyapi.gamer.gd/api/series \
     -H "Content-Type: application/json" \
     -H "X-API-Key: demo_api_key_abc123xyz789" \
     -d '{"title":"Lost","year_start":2004,"country":"USA"}'

# Smazani
curl -X DELETE https://serialyapi.gamer.gd/api/series/5 \
     -H "X-API-Key: demo_api_key_abc123xyz789"
```

### JavaScript (fetch)

```javascript
// Seznam serialu
const res = await fetch('https://serialyapi.gamer.gd/api/series');
const data = await res.json();
console.log(data.data);

// Vytvoreni
const newSeries = await fetch('https://serialyapi.gamer.gd/api/series', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'X-API-Key': 'demo_api_key_abc123xyz789'
  },
  body: JSON.stringify({
    title: 'Lost',
    year_start: 2004,
    country: 'USA'
  })
});
```

### PHP (cURL)

```php
$ch = curl_init('https://serialyapi.gamer.gd/api/series');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'X-API-Key: demo_api_key_abc123xyz789'
    ],
    CURLOPT_POSTFIELDS => json_encode([
        'title' => 'Lost',
        'year_start' => 2004
    ])
]);
$response = curl_exec($ch);
curl_close($ch);
$data = json_decode($response, true);
```

### Hoppscotch / Postman

1. **Vytvor request:**
   - Method: POST
   - URL: `https://serialyapi.gamer.gd/api/series`

2. **Hlavicky:**
   - `Content-Type: application/json`
   - `X-API-Key: demo_api_key_abc123xyz789`

3. **Telo (raw, JSON):**
```json
{
  "title": "Lost",
  "year_start": 2004
}
```

4. **Odeslat** -> dostanete 201 Created s vytvorenym serialem.
