# ÓvodaKom – fájltérkép és tervezett struktúra

Ez a célstruktúra. A mappák a fejlesztés során, az adott modul tényleges megvalósításakor jönnek létre. A jelenleg létező és a tervezett elemeket külön kell kezelni.

## Dokumentációs és nyilvántartási fájlok

| FILE-ID | Útvonal | Modul | Állapot |
|---|---|---|---|
| FILE-DOC-PROJECT-001 | docs/projektleiras.md | MOD-M0-CORE | Létezik |
| FILE-DOC-MAP-001 | docs/fajlterkep.md | MOD-M0-CORE | Létezik |
| FILE-DOC-ROADMAP-001 | docs/tovabbi_fejlesztesek.md | MOD-M0-CORE | Létezik |
| FILE-DOC-AUTHZ-001 | docs/jogosultsagi_matrix.md | MOD-M0-AUTHZ | Létezik |
| FILE-DOC-UX-001 | docs/kezdooldal_es_navigacio.md | MOD-M1-WEB | Létezik |
| FILE-DOC-STATUS-001 | docs/fejlesztesi_allapotjelentes_2026-12-17.md | MOD-M0-CORE | Létezik |
| FILE-DOC-REGISTRY-001 | docs/modul_es_fajl_nyilvantartas.md | MOD-M0-CORE | Létezik |
| FILE-DOC-DEPENDENCY-001 | docs/modul_fuggosegi_terkep.md | MOD-M0-CORE | Létezik |

## Tervezett projektstruktúra

```text
Ovoda/
├── README.md
├── docs/
│   ├── projektleiras.md
│   ├── fajlterkep.md
│   ├── tovabbi_fejlesztesek.md
│   ├── jogosultsagi_matrix.md
│   ├── kezdooldal_es_navigacio.md
│   ├── fejlesztesi_allapotjelentes_2026-12-17.md
│   ├── modul_es_fajl_nyilvantartas.md
│   └── modul_fuggosegi_terkep.md
├── apps/
│   ├── web/                 # MOD-M1-WEB
│   └── android/             # MOD-M1-ANDROID
├── services/
│   ├── api/                 # API belépési réteg
│   ├── auth/                # MOD-M0-AUTH
│   ├── authorization/       # MOD-M0-AUTHZ
│   ├── notifications/       # MOD-M2-NOTIFY
│   └── messaging/           # MOD-M2-MSG
├── modules/
│   ├── institutions/        # MOD-M0-TENANT
│   ├── groups/              # MOD-M0-CORE
│   ├── families/            # MOD-M0-CORE
│   ├── children/             # MOD-M0-CORE
│   ├── calendar/             # MOD-M2-CAL
│   ├── polls/                # MOD-M3-POLL
│   ├── enrollment/           # MOD-M4-ENROLL
│   └── documents/            # MOD-M4-DOCS
├── packages/
│   ├── shared-types/
│   ├── validation/
│   └── ui/
├── database/
│   ├── migrations/
│   ├── schema/
│   └── seed/                 # MOD-M0-SEED
├── tests/
│   ├── authorization/        # MOD-M0-TEST
│   ├── tenant-isolation/     # MOD-M0-TEST
│   ├── api/
│   └── e2e/
└── security/
    ├── threat-model/
    ├── incident-response/
    └── test-policies/
```

## Szerkezeti és fájlazonosítási szabályok

- Minden forrásfájl egyedi, stabil FILE-ID-t kap; minden funkcionális egység MOD-ID-t kap.
- Az azonosító átnevezés vagy áthelyezés esetén sem változik.
- Minden fájlhoz rögzítjük a célt, a tulajdonos modult, a függőségeket, a fogyasztó modulokat, a hozzáférési szintet és az adatbesorolást.
- A web és Android kliens üzleti szabályokat nem duplikálhat: a jogosultságot a backend ellenőrzi.
- Az intézményi azonosító minden intézményhez kötött rekordnál kötelező.
- A modulok dokumentált API-kon és közös típusokon keresztül kapcsolódnak.
- A későbbi modulok nem kerülhetik meg a központi jogosultsági motort.
- A seed adatok kizárólag fiktívek.
- Titkok, jelszavak, tokenek és valódi személyes adatok nem kerülhetnek a Git repóba.
- Új fájl vagy függőség hozzáadásakor frissíteni kell a modul- és fájlnyilvántartást, valamint a függőségi térképet.


## Ténylegesen létrehozott M0 fájlok – 2026-12-17

A következő útvonalak már léteznek a `te_test_com` ágon. Az „implementált” forrásfájl nem jelenti automatikusan azt, hogy a függőségek telepítve vannak vagy a teszt lefutott.

```text
Ovoda/
├── composer.json
├── .env.example
├── .gitignore
├── artisan
├── bootstrap/
│   ├── app.php
│   └── providers.php
├── config/
│   ├── app.php
│   └── database.php
├── public/
│   └── index.php
├── routes/
│   └── api.php
├── app/
│   ├── Models/
│   │   ├── Group.php
│   │   ├── Institution.php
│   │   └── User.php
│   └── Providers/
│       └── AppServiceProvider.php
├── database/
│   └── migrations/
│       └── 2026_12_17_000001_create_institution_foundation_tables.php
├── tests/
│   ├── TestCase.php
│   └── Feature/
│       └── ApiHealthTest.php
└── phpunit.xml
```

### Első adatkapcsolatok
- `institutions`: intézményi tenantok.
- `users`: platform-felhasználók.
- `institution_user`: felhasználó és intézmény kapcsolata, intézményenkénti szerepkörrel és státusszal.
- `groups`: kötelező `institution_id` kapcsolattal rendelkező csoportok.

A tenant-szűrési middleware, a tényleges hitelesítés és a jogosultsági szabályok még nem készültek el; addig üzleti adatot visszaadó végpontot nem szabad nyitni.
