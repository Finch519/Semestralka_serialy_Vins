# Finalni navod - co kde nahrat

Tento navod ti rekne, co kde mas mit. Pro 2 ucely:

## A) Co je uz HOTOVO na hostingu

Na InfinityFree (`htdocs/`) mas nahrane:
- `index.php` (z `index.infinityfree.php`)
- `.htaccess` (z `htaccess.infinityfree`)
- `routes.php`
- `config/config.php` (s tvymi DB udaji)
- `src/` (cele)
- `vendor/autoload.php`

## B) Co JESTE musis nahrat na hosting (welcome page)

Tyto 3 soubory jsou nove a musi prijit do `htdocs/`:

1. **`welcome.html`** -> nahraj do `htdocs/welcome.html`
2. **`src/Controllers/HomeController.php`** -> nahraj do `htdocs/src/Controllers/HomeController.php`
3. **`routes.php`** -> PREPIS soubor v `htdocs/routes.php` novou verzi

Po nahrani otevri:
```
https://serialyapi.gamer.gd/
```
A uvidi welcome page misto JSON 404.

---

## C) Co nahrat na GitHub

Pred uploadem na GitHub:

### 1. Smaz `config/config.php`!

Tento soubor obsahuje tvoje DB heslo - **NESMI** se dostat na verejny GitHub.
V rozbalene slozce ho najdi v `config/config.php` a smaz ho. V Gitu pak
zustanou jen `.example.php` sablony (to je v poradku).

### 2. Pripoj se na github.com

- Vlevo nahore klikni **+** -> **New repository**
- Repository name: `serialy-api`
- Description: `Semestralni prace APR + DBS + WAP - REST API pro evidenci serialu`
- Vyber **Public**
- NEZASKRTAVEJ "Add README", "Add .gitignore", "Add license"
- Klikni **Create repository**

### 3. Upload souboru

- Na strance noveho repozitare klikni **uploading an existing file** (modry odkaz)
- Otevri Pruzkumnik s rozbalenou slozkou `serialy-api/`
- Zapni v Pruzkumniku zobrazeni skrytych souboru (kvuli .htaccess a .gitignore)
- Oznac VSECHNO ve slozce (Ctrl+A) a pretahni do upload pole na GitHubu
- Pred commitnutím zkontroluj ze v seznamu NENI `config/config.php`
- Dolu napis commit message: `Pocatecni nahrani projektu`
- Klikni **Commit changes**

### 4. Hotovo

Pockej par sekund, GitHub dokonci processing.
Nasledne vidis svuj projekt na URL ve tvaru:
```
https://github.com/<tvuj-username>/serialy-api
```

---

## D) Odevzdani do MS Teams

V MS Teams jdi do "Zadani" prislusneho predmetu a poslej tam **odkaz na GitHub repo**:
```
https://github.com/<tvuj-username>/serialy-api
```

---

## Rychly checklist pred odevzdanim

- [ ] Hosting funguje: `https://serialyapi.gamer.gd/api/series` vraci JSON
- [ ] Welcome page funguje: `https://serialyapi.gamer.gd/` vraci HTML
- [ ] GitHub repo je verejny (Public, ne Private)
- [ ] V repu NENI `config/config.php` (bezpecnost)
- [ ] V repu JE `er-diagram.png` v `docs/`
- [ ] V repu JE `api-documentation.md` v `docs/`
- [ ] V README mam sve jmeno a verejnou URL
- [ ] Odkaz na repo poslan do MS Teams

Hotovo!
