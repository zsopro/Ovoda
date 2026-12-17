# ÓvodaKom – fájltérkép

## Jelenlegi tényleges szerkezet a te_test_com ágon
```text
Ovoda/
├── composer.json, .env.example, .gitignore, artisan
├── bootstrap/ (app.php, providers.php)
├── config/ (app.php, auth.php, database.php)
├── public/index.php
├── routes/api.php
├── app/Http/Middleware/ResolveTenantContext.php
├── app/Models/ (User.php, Institution.php, Group.php)
├── app/Providers/AppServiceProvider.php
├── app/Support/TenantContext.php
├── database/migrations/2026_12_17_000001_create_institution_foundation_tables.php
├── tests/TestCase.php
├── tests/Feature/ (ApiHealthTest.php, TenantContextMiddlewareTest.php)
├── docs/ (projektleiras, fajlterkep, tovabbi_fejlesztesek, jogosultsagi_matrix,
│          kezdooldal_es_navigacio, fejlesztesi_allapotjelentes, modul_es_fajl_nyilvantartas,
│          modul_fuggosegi_terkep)
└── assets/ui/ (kezdooldal-attekintes.svg, navigacios-terkep.svg)
```

## Tervezett, még nem implementált modulok
- Reszponzív webes frontend és szerepkör szerinti munkafelületek.
- Gyermek-, gondviselő- és csoportkezelés.
- Üzenetek, közlemények, értesítések és éves programnaptár.
- SZMK és szavazások.
- Digitális beiratkozás és dokumentumtár.
- Későbbi Android/iOS kliens dokumentált API-n keresztül.

## Biztonsági és validációs szabályok
- Minden forrásfájl stabil FILE-ID-t, minden modul MOD-ID-t kap.
- Az intézményhez kötött rekordoknál kötelező a tenant kapcsolat.
- A kliensek csak a backend API-t használhatják, adatbázishoz közvetlenül nem csatlakozhatnak.
- A tenant-kontextust a backend oldja fel a hitelesített felhasználó aktív tagságából.
- A kliens intézményazonosítója csak választási szándék; tagságellenőrzés nélkül nem ad hozzáférést.
- A tesztadatok kizárólag fiktívek; titkok és valós személyes adatok nem kerülhetnek a repóba.
- A Composer telepítés, Laravel boot, migráció és PHPUnit futtatás még nincs igazolva.