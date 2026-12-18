# ÓvodaKom – fájltérkép

FILE-ID: FILE-DOC-FILEMAP-001
MOD-ID: MOD-M0-CORE
PURPOSE: A repository fájljainak és mappáinak gyors, azonosító-alapú áttekintése.
DEPENDS_ON: FILE-DOC-REGISTRY-001
USED_BY: fejlesztők és modulfelelősök
ACCESS: fejlesztői dokumentáció
DATA-CLASS: none

## Jelenlegi tényleges szerkezet a te_test_com ágon
```text
Ovoda/
├── index.html                         # GitHub Pages nyilvános bemutatóoldal
├── .github/workflows/ci.yml
├── .env.example, .gitignore, README.md, composer.json, artisan, phpunit.xml
├── app/
│   ├── Http/Middleware/ResolveTenantContext.php
│   ├── Models/{User,Institution,Group}.php
│   ├── Providers/AppServiceProvider.php
│   └── Support/TenantContext.php
├── assets/ui/{kezdooldal-attekintes,navigacios-terkep}.svg
├── bootstrap/{app,providers}.php
├── config/{app,auth,database}.php
├── database/migrations/2026_12_17_000001_create_institution_foundation_tables.php
├── docs/
│   ├── elso_mukodo_weboldal_fejlesztesi_terv.md
│   ├── elso_mukodo_weboldal_fejlesztesi_terv.md
│   ├── file_azonosito_es_kapcsolati_szabvany.md
│   ├── modul_es_fajl_nyilvantartas.md
│   ├── fajlterkep.md, modul_fuggosegi_terkep.md
│   ├── fejlesztesi_allapotjelentes_2026-12-17.md
│   └── projektleiras.md, tovabbi_fejlesztesek.md, jogosultsagi_matrix.md, kezdooldal_es_navigacio.md
├── public/index.php
├── routes/api.php
└── tests/
    ├── TestCase.php
    └── Feature/{ApiHealthTest,TenantContextMiddlewareTest}.php
```

## Gyors tulajdonosi áttekintés

| Terület | Tulajdonos MOD-ID | Elsődleges fájlok |
|---|---|---|
| Alaprendszer és konfiguráció | MOD-M0-CORE | composer.json, bootstrap/*, config/*, artisan, public/index.php |
| Tenant / intézményi elkülönítés | MOD-M0-TENANT | Institution.php, Group.php, TenantContext.php, ResolveTenantContext.php, tenant migration |
| Hitelesítés | MOD-M0-AUTH | User.php, config/auth.php |
| Jogosultság | MOD-M0-AUTHZ | jogosultsagi_matrix.md; teljes motor későbbi |
| Tesztelés és CI | MOD-M0-TEST | phpunit.xml, tests/*, .github/workflows/ci.yml |
| Web UX koncepció | MOD-M1-WEB | assets/ui/*.svg, kezdooldal_es_navigacio.md |

## Elkészült statikus webes belépő

A repository gyökerében található `index.html` egy reszponzív, mobilon és asztali böngészőben használható nyilvános bemutatóoldal. A fájl önálló HTML/CSS/JavaScript, külső buildlépés nélkül. A navigációs hivatkozások a bemutatóoldal szekcióira vezetnek. Nem tartalmaz valódi bejelentkezést, adatbázis-kapcsolatot vagy éles felhasználói funkciót.

## Tervezett, még nem implementált modulok
- Reszponzív webes frontend és szerepkör szerinti munkafelületek.
- Gyermek-, gondviselő- és csoportkezelés.
- Üzenetek, közlemények, értesítések és éves programnaptár.
- SZMK és szavazások.
- Digitális beiratkozás és dokumentumtár.
- Későbbi Android/iOS kliens dokumentált API-n keresztül.

## Kapcsolatok és szabályok

Az első működő webes verzió szakaszait az [első weboldal fejlesztési terve](elso_mukodo_weboldal_fejlesztesi_terv.md) rögzíti.

A teljes, M7-ig tartó webes fejlesztési terv – beleértve a felhasználói profilokat, gyermekprofilokat és családi/gondviselői kapcsolatokat – az [első weboldal fejlesztési tervben](elso_mukodo_weboldal_fejlesztesi_terv.md) található.

A fájlok egyedi FILE-ID-je, elsődleges MOD-ID-je, közvetlen DEPENDS_ON és USED_BY kapcsolata a [központi nyilvántartásban](modul_es_fajl_nyilvantartas.md) található. A teljes logikai kapcsolatot a [modulfüggőségi térkép](modul_fuggosegi_terkep.md) mutatja. Új fájl csak azonosítóval és kapcsolati metaadatokkal kerülhet be.

## PWA és interaktív óvodai demó – 2026-12-18

A `demo/` könyvtár a telepíthető, mobilra optimalizált bemutatóalkalmazást tartalmazza:
- `demo/index.html` – közös intézményvezetői/szülői felület; éves események, értesítések, heti összefoglaló-beállítás és SZMK-szavazási demó.
- `demo/ovodakom-mintaadatok.csv` – kizárólag fiktív gyermek- és gondviselői adatok.
- `demo/manifest.webmanifest` – PWA telepítési metaadatok.
- `demo/sw.js` – statikus alkalmazásváz gyorsítótárazása.
- `demo/icon.svg` – alkalmazásikon.
- `demo/FAJLTÉRKÉP.md` – a bemutató részletes fájl- és adatkapcsolati jegyzéke.

A naptár, értesítések, összefoglaló-beállítás és szavazatok a bemutatóban helyi böngészőtárban maradnak. Valódi többfelhasználós használat előtt backend API, hitelesítés, jogosultságellenőrzés, adatbázis és ütemezett értesítési szolgáltatás szükséges. A PWA nem natív Android APK.


## 2026-12-18 – Szülői üzenetek, óvónői postaláda és SZMK-jogosultság

A demo/index.html (FILE-ID: FILE-DEMO-PWA-INDEX-001) frissítése:
- Óvodai riasztás csak intézményi szerepkörből indítható, három fokozattal.
- Szülői üzenet a gyermek csoportjának két óvónőjéhez vagy egy kiválasztott óvónő privát postaládájába küldhető.
- Óvónői bemutató szerepkör csoporthoz rendelt postaládát és válaszadást biztosít.
- Nagycsaládos bemutató egy családi fiókban két különböző csoportú gyermeket mutat be.
- SZMK-szavazás kezdeményezése csak az admin által jogosított családi fiók számára jelenik meg.


A PWA service worker cache-verziója a 2026-12-18-i felületfrissítés miatt v2-re emelkedett.
