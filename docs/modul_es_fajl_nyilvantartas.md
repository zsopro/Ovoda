# ÓvodaKom – modul- és fájlazonosítási nyilvántartás

FILE-ID: FILE-DOC-REGISTRY-001
MOD-ID: MOD-M0-CORE
PURPOSE: Központi, egyedi fájlazonosító- és modultulajdonosi nyilvántartás.
DEPENDS_ON: docs/file_azonosito_es_kapcsolati_szabvany.md
USED_BY: minden fejlesztési modul és fejlesztő
ACCESS: fejlesztői dokumentáció
DATA-CLASS: none

Repository: zsopro/Ovoda  
Ág: te_test_com  
Verzió: 1.4 | Dátum: 2026-12-17

## Modulnyilvántartás

| MOD-ID | Modul | Felelősség | Állapot |
|---|---|---|---|
| MOD-M0-CORE | Alaprendszer | Laravel bootstrap, konfiguráció, API-keret, CI | Részben implementált; CI első futása még nincs igazolva |
| MOD-M0-TENANT | Intézményi elkülönítés | Intézmény, tagság, csoport, tenant-kontextus | Forrás és tesztek elkészültek; futtatásra vár |
| MOD-M0-AUTH | Hitelesítés | Felhasználómodell, guard, későbbi login/logout | Alapkonfiguráció kész; login/logout nincs kész |
| MOD-M0-AUTHZ | Jogosultság | Szerepkör- és erőforrás-szintű backend-engedélyezés | Részleges; teljes motor még nincs |
| MOD-M0-TEST | Minőségbiztosítás | PHPUnit, migrációs és tenant tesztek, GitHub Actions | CI workflow létrehozva; futási eredményre vár |
| MOD-M0-SEED | Tesztadatok | Fiktív A/B intézmény és tesztfelhasználók | Tervezett |
| MOD-M0-AUDIT | Audit | Biztonsági események és adminisztratív naplózás | Tervezett |
| MOD-M1-WEB | Webes kliens | Kezdőoldal, navigáció, szerepkör szerinti felület | UX-koncepció; frontend nincs |
| MOD-M1-ANDROID | Android kliens | Mobilalkalmazás API-kliensként | Későbbi |
| MOD-M2-MSG/CAL/NOTIFY | Kommunikáció | Üzenetek, naptár, értesítések | Tervezett |
| MOD-M5-PROFILE | Profilok | Felhasználói profilok és fiókbeállítások | Tervezett |
| MOD-M5-CHILD-FAMILY | Gyermek- és családkezelés | Gyermekprofilok, gondviselői kapcsolatok, csoporttagságok | Tervezett; M5-ben, a jogosultsági alapok után |
| MOD-M6-INSTITUTION | Intézményi adminisztráció | Intézményi beállítások, értesítések, audit | Tervezett |
| MOD-M3-POLL | Szavazások | SZMK és intézményi szavazások | Tervezett |
| MOD-M4-ENROLL/DOCS | Beiratkozás és dokumentumok | Digitális ügyintézés és dokumentumtár | Tervezett |

## Fájl- és kapcsolati nyilvántartás

| FILE-ID | Útvonal | Tulajdonos MOD-ID | Közvetlen függőségek (DEPENDS_ON) | Közvetlen használók (USED_BY) |
|---|---|---|---|---|
| FILE-COMPOSER-001 | composer.json | MOD-M0-CORE | PHP 8.2+, Composer | CI, Laravel bootstrap, fejlesztők |
| FILE-CONFIG-ENV-001 | .env.example | MOD-M0-CORE | Laravel environment | config/app.php, config/database.php, telepítés |
| FILE-GITIGNORE-001 | .gitignore | MOD-M0-CORE | Git | minden modul fejlesztői folyamata |
| FILE-DOC-README-001 | README.md | MOD-M0-CORE | projekt- és moduldokumentáció | fejlesztők |
| FILE-BOOT-ARTISAN-001 | artisan | MOD-M0-CORE | FILE-BOOT-APP-001, Composer autoload | CI, fejlesztői CLI |
| FILE-BOOT-APP-001 | bootstrap/app.php | MOD-M0-CORE | FILE-MW-TENANT-001, routes/api.php | artisan, public/index.php |
| FILE-BOOT-PROVIDERS-001 | bootstrap/providers.php | MOD-M0-CORE | FILE-CORE-PROVIDER-001 | Laravel bootstrap |
| FILE-CORE-PROVIDER-001 | app/Providers/AppServiceProvider.php | MOD-M0-CORE | FILE-SVC-TENANT-CONTEXT-001 | Laravel service container |
| FILE-CONFIG-APP-001 | config/app.php | MOD-M0-CORE | FILE-CONFIG-ENV-001 | Laravel runtime |
| FILE-CONFIG-AUTH-001 | config/auth.php | MOD-M0-AUTH | FILE-MODEL-USER-001 | Laravel Auth, tenant middleware |
| FILE-CONFIG-DATABASE-001 | config/database.php | MOD-M0-CORE | FILE-CONFIG-ENV-001 | migrations, Eloquent, tests |
| FILE-DB-MIGRATION-TENANT-001 | database/migrations/2026_12_17_000001_create_institution_foundation_tables.php | MOD-M0-TENANT | Laravel Schema, database config | Institution, User, Group, tenant tests |
| FILE-MODEL-INSTITUTION-001 | app/Models/Institution.php | MOD-M0-TENANT | FILE-DB-MIGRATION-TENANT-001 | User, Group, TenantContext |
| FILE-MODEL-GROUP-001 | app/Models/Group.php | MOD-M0-TENANT | Institution, migration | későbbi csoport- és gyermekfolyamatok |
| FILE-MODEL-USER-001 | app/Models/User.php | MOD-M0-AUTH | migration, Institution | Auth, tenant middleware, authorization |
| FILE-SVC-TENANT-CONTEXT-001 | app/Support/TenantContext.php | MOD-M0-TENANT | Institution model | middleware, tenant-scoped services |
| FILE-MW-TENANT-001 | app/Http/Middleware/ResolveTenantContext.php | MOD-M0-TENANT | TenantContext, User, Institution | tenant-védett API route csoportok |
| FILE-API-HEALTH-001 | routes/api.php | MOD-M0-CORE | Laravel Route | health monitor, web/mobile clients |
| FILE-HTTP-INDEX-001 | public/index.php | MOD-M0-CORE | bootstrap/app.php, Composer autoload | web server |
| FILE-TEST-CONFIG-001 | phpunit.xml | MOD-M0-TEST | PHPUnit, SQLite | GitHub Actions, PHPUnit |
| FILE-TEST-BASE-001 | tests/TestCase.php | MOD-M0-TEST | Laravel test framework | all feature tests |
| FILE-TEST-API-HEALTH-001 | tests/Feature/ApiHealthTest.php | MOD-M0-TEST | API health route, TestCase | CI, PHPUnit |
| FILE-TEST-TENANT-MIDDLEWARE-001 | tests/Feature/TenantContextMiddlewareTest.php | MOD-M0-TEST | tenant middleware, models, migration | CI, PHPUnit |
| FILE-CI-GITHUB-ACTIONS-001 | .github/workflows/ci.yml | MOD-M0-TEST | Composer, PHP 8.2, SQLite, PHPUnit, migration | GitHub push/PR/manual validation |
| FILE-ASSET-HOME-001 | assets/ui/kezdooldal-attekintes.svg | MOD-M1-WEB | UX concept | docs/kezdooldal_es_navigacio.md, frontend implementation later |
| FILE-ASSET-NAV-001 | assets/ui/navigacios-terkep.svg | MOD-M1-WEB | UX concept | docs/kezdooldal_es_navigacio.md, frontend implementation later |
| FILE-DOC-METADATA-STANDARD-001 | docs/file_azonosito_es_kapcsolati_szabvany.md | MOD-M0-CORE | repository conventions | every new file and module |
| FILE-DOC-FILEMAP-001 | docs/fajlterkep.md | MOD-M0-CORE | registry, repository tree | developers |
| FILE-DOC-DEPENDENCY-MAP-001 | docs/modul_fuggosegi_terkep.md | MOD-M0-CORE | FILE-ID/MOD-ID registry | developers, architecture reviews |
| FILE-DOC-STATUS-001 | docs/fejlesztesi_allapotjelentes_2026-12-17.md | MOD-M0-CORE | CI and implementation evidence | project owner, developers |
| FILE-DOC-PROJECT-001 | docs/projektleiras.md | MOD-M0-CORE | product scope | all modules |
| FILE-DOC-ROADMAP-001 | docs/tovabbi_fejlesztesek.md | MOD-M0-CORE | project scope | module owners |
| FILE-DOC-WEB-ROADMAP-001 | docs/elso_mukodo_weboldal_fejlesztesi_terv.md | MOD-M0-CORE | project scope, UX concept, tenant foundation | MOD-M1-WEB, MOD-M2-MSG/CAL, MOD-M5-PROFILE, MOD-M5-CHILD-FAMILY, MOD-M6-INSTITUTION, MOD-M7-TEST |
| FILE-DOC-ROLE-MATRIX-001 | docs/jogosultsagi_matrix.md | MOD-M0-AUTHZ | role and tenant model | authorization implementation, tests |
| FILE-DOC-NAV-CONCEPT-001 | docs/kezdooldal_es_navigacio.md | MOD-M1-WEB | two SVG design assets | frontend implementation |

| FILE-WEB-PUBLIC-HOME-001 | index.html | MOD-M1-WEB | none (static HTML/CSS/JS) | GitHub Pages public entry point, public visitors |

## Fontos azonosítók

- A FILE-ID egy fájl tartós azonosítója; fájl átnevezésekor is változatlan marad.
- A MOD-ID a fájl elsődleges tulajdonos modulja. A több modul általi használatot a USED_BY mező jelöli.
- A DEPENDS_ON közvetlen függőség, nem a teljes függőségi lánc.
- A TERVD jelölés jövőbeli, még nem implementált kapcsolatot jelent.
- JSON fájlban nem használunk kommentet; ott a metaadat a `extra.ovodakom` mezőben és ebben a nyilvántartásban található.

## Biztonsági szabályok

- A tenant middleware csak hitelesített felhasználó aktív intézményi tagságából old fel kontextust.
- Az X-Institution-Id fejléc csak választási kérés; önmagában nem jogosít hozzáférésre.
- Több aktív tagságnál explicit intézményválasztás szükséges.
- Idegen vagy inaktív tagság, illetve inaktív intézmény esetén hozzáférés-megtagadás történik.
- A platformadmin technikai jogosultsága nem jelent automatikus hozzáférést privát gyermek- vagy üzenettartalomhoz.
- A prototípus kizárólag fiktív adatokat használ.

## Kötelező változáskezelés

Minden új fájl kap stabil FILE-ID és MOD-ID azonosítót, valamint PURPOSE, DEPENDS_ON, USED_BY, ACCESS és DATA-CLASS mezőt. Minden kódmódosítási csomagban frissítendő a fájlfejléc vagy formátumspecifikus metaadat, ez a nyilvántartás, a fájltérkép, a függőségi térkép és az állapotjelentés. Késznek csak az implementált, futtatással tesztelt és dokumentált elem nevezhető.

## 2026-12-18 – új PWA és kommunikációs specifikáció

### Új modulazonosítók
| MOD-ID | Modul | Felelősség | Állapot |
|---|---|---|---|
| MOD-M1-PWA | Telepíthető mobil/web kliens | Reszponzív közös UI, PWA manifest, service worker | Demóban implementált; natív Android nincs |
| MOD-M2-CALENDAR | Éves naptár | Intézményi és csoportos események, módosítások | Demóban helyi tárolással; backend tervezett |
| MOD-M2-NOTIFY | Értesítések és sürgős riasztás | Push, kézbesítés, nyugtázás, tartalék csatorna | UI-demó; éles kézbesítés tervezett |
| MOD-M2-DIGEST | Heti összefoglaló | Szülőnkénti időzítés, szerveres kiküldés | Beállító UI-demó; ütemező tervezett |
| MOD-M3-SZMK-POLL | SZMK ötlet és szavazás | Moderált ötletek, gyermekenként egyszeri szavazat | UI-demó; adatbázis-garancia tervezett |

### Új fájlazonosítók
| FILE-ID | Útvonal | Modul | Függőség / szerep |
|---|---|---|---|
| FILE-DEMO-PWA-INDEX-001 | demo/index.html | MOD-M1-PWA | Közös web/PWA kliens: naptár, intézményi riasztás, szülő–óvónő üzenetek, családi fiókok és SZMK-demó |\n| FILE-DEMO-PWA-MANIFEST-001 | demo/manifest.webmanifest | MOD-M1-PWA | PWA telepítési metaadat |
| FILE-DEMO-PWA-SW-001 | demo/sw.js | MOD-M1-PWA | Statikus asset-cache |
| FILE-DEMO-PWA-ICON-001 | demo/icon.svg | MOD-M1-PWA | PWA ikon |
| FILE-DOC-CALENDAR-NOTIFY-POLL-001 | docs/modul_naptar_ertesites_szavazas.md | MOD-M2-COMMUNICATION | Naptár, riasztás, heti összefoglaló, SZMK és biztonsági követelmények |

A `demo/index.html` meglévő FILE-ID-je változatlan. A demó új funkcióit és korlátait a `demo/FAJLTÉRKÉP.md` részletezi.


## 2026-12-18 – Kommunikációs és családi jogosultságok kiegészítése

A demo/index.html továbbra is a MOD-M1-PWA, MOD-M2-NOTIFY és MOD-M3-SZMK-POLL demófelületeinek közös belépési fájlja. A benne kezelt új viselkedések:
- intézményi riasztás három fokozattal, kizárólag óvodai szerepkörből;
- szülői üzenet csoportos vagy egyetlen óvónőnek szóló címzéssel;
- csoporthoz kötött óvónői postaláda és válasz;
- többgyermekes családi fiók;
- SZMK kezdeményezési jogosultság adminisztratív kiosztása.

A fenti funkciók demóállapotúak; a hozzáférés-ellenőrzést éles környezetben a backend MOD-M0-AUTHZ, MOD-M5-CHILD-FAMILY, MOD-M2-MSG és MOD-M3-POLL moduljai végzik.


A composer.json fejlesztői függőségei között a PHPUnit mellett Mockery is szerepel; a Composer test script közvetlenül a vendor/bin/phpunit futtatható állományt hívja. A CI workflow a Laravel cache és storage írható könyvtárait a Composer- és migrációs lépések előtt előkészíti.
