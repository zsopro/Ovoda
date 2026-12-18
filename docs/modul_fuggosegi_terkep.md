# ÓvodaKom – modulfüggőségi térkép

FILE-ID: FILE-DOC-DEPENDENCY-MAP-001
MOD-ID: MOD-M0-CORE
PURPOSE: A modulok és fájlok működési függőségeinek áttekintése.
DEPENDS_ON: FILE-DOC-REGISTRY-001
USED_BY: fejlesztők, architektúra- és biztonsági ellenőrzések
ACCESS: fejlesztői dokumentáció
DATA-CLASS: none

Repository: zsopro/Ovoda | Ág: te_test_com | Dátum: 2026-12-17

## Kérésfeldolgozási sorrend
1. A felhasználó hitelesítése.
2. Tenant-kontextus feloldása a felhasználó aktív intézményi tagságából.
3. Az X-Institution-Id csak választás; a tagságot adatbázisból kell ellenőrizni.
4. Több aktív tagság esetén explicit intézményválasztás szükséges.
5. Szerepkör, csoport és konkrét erőforrás kapcsolatának ellenőrzése.
6. Csak engedélyezett adatok visszaadása; tiltott hozzáférés elutasítása.

## Fő függőségi lánc
```mermaid
flowchart TD
  ENV[.env.example] --> CFG[config/*]
  COMP[composer.json] --> BOOT[bootstrap/app.php]
  BOOT --> PROVIDERS[bootstrap/providers.php]
  PROVIDERS --> SERVICE[AppServiceProvider]
  SERVICE --> CTX[TenantContext]
  BOOT --> API[routes/api.php]
  BOOT --> MW[ResolveTenantContext]
  AUTH[config/auth.php] --> USER[User model]
  MIG[tenant migration] --> USER
  MIG --> INST[Institution model]
  MIG --> GROUP[Group model]
  USER --> MW
  INST --> CTX
  CTX --> MW
  MW --> TENANTAPI[Tenant-védett API route csoport]
  API --> HEALTH[Public health endpoint]
  TESTCFG[phpunit.xml] --> TESTS[Feature tests]
  MIG --> TESTS
  MW --> TESTS
  CI[GitHub Actions] --> COMP
  CI --> MIG
  CI --> TESTS
```

## Fájlkapcsolatok és felelősség

| Fájl | Tulajdonos modul | Mit ad? | Közvetlenül mire támaszkodik? |
|---|---|---|---|
| composer.json | MOD-M0-CORE | PHP/Laravel függőségek és tesztparancs | PHP 8.2+, Composer |
| bootstrap/app.php | MOD-M0-CORE | Laravel app és tenant middleware alias | routes/api.php, middleware |
| bootstrap/providers.php | MOD-M0-CORE | Service provider regisztráció | AppServiceProvider |
| AppServiceProvider.php | MOD-M0-CORE | Scoped TenantContext | TenantContext |
| config/auth.php | MOD-M0-AUTH | Session guard és User provider | User model |
| config/database.php | MOD-M0-CORE | PostgreSQL/SQLite kapcsolat | .env.example |
| tenant migration | MOD-M0-TENANT | institutions/users/membership/groups táblák | Laravel Schema |
| User.php | MOD-M0-AUTH | Felhasználó és intézményi tagság reláció | tenant migration |
| Institution.php / Group.php | MOD-M0-TENANT | Intézmény és csoport relációk | tenant migration |
| TenantContext.php | MOD-M0-TENANT | Aktuális intézmény és szerepkör | Institution model |
| ResolveTenantContext.php | MOD-M0-TENANT | Tagság alapján tenant kiválasztása | Auth, User, Institution, TenantContext |
| routes/api.php | MOD-M0-CORE | API health route | Laravel Route |
| tests/* | MOD-M0-TEST | Működés és tenant izoláció ellenőrzése | modellek, migration, middleware, API |
| .github/workflows/ci.yml | MOD-M0-TEST | Automatikus build/migráció/teszt | Composer, PHP, SQLite, PHPUnit |

## Tenant-feloldás
```mermaid
flowchart TD
  REQ[HTTP kérés] --> AUTH{Hitelesített?}
  AUTH -- nem --> U401[401]
  AUTH -- igen --> SEL{Intézmény kiválasztva?}
  SEL -- igen --> CHECK[Aktív tagság ellenőrzése]
  SEL -- nem --> COUNT{Aktív tagságok száma}
  COUNT -- nulla --> F403[403]
  COUNT -- egy --> AUTO[Automatikus kiválasztás]
  COUNT -- több --> C409[409 - választás szükséges]
  CHECK --> VALID{Tagság és intézmény aktív?}
  VALID -- nem --> F403
  VALID -- igen --> CTX[TenantContext]
  AUTO --> CTX
  CTX --> NEXT[Védett végpont]
```

## Webes első kiadás tervezett szakaszai

A részletes, elfogadási feltételeket is tartalmazó, gyermek- és családkezelést is magában foglaló M7-es ütemterv: [első működő weboldal fejlesztési terve](elso_mukodo_weboldal_fejlesztesi_terv.md).

A tervezett sorrend: M0 alapok és CI → M1 reszponzív webes váz és menü → M2 felhasználói fiók/e-mail/tagság → M3 kommunikáció → M4 éves naptár → M5 felhasználói profilok és gyermek-/családkezelés → M6 intézményi kezelőfelület, értesítések és audit → M7 teljes tesztelés és élesítés-előkészítés.

A gyermekprofilok és családi/gondviselői kapcsolatok a teljes terv M5 szakaszában szerepelnek; a gyermekek óvodai érkeztető/beléptető és jelenléti rendszere viszont nem része a jelenlegi célterjedelemnek.

## Következő fejlesztési kapuk

| Sorrend | Munka | Kilépési feltétel |
|---|---|---|
| 1 | GitHub Actions első futása, Laravel boot, migráció, jelenlegi tesztek | CI zöld és futási napló ellenőrizve |
| 2 | Fájlmetaadat-ellenőrző | FILE-ID/MOD-ID létezés, egyediség és kapcsolatok validálva |
| 3 | Bejelentkezés és kijelentkezés | Session auth működik |
| 4 | Teljes jogosultsági motor | Szerepkör-, csoport- és erőforrás-tesztek zöldek |
| 5 | Fiktív A/B intézmény seed | Cross-tenant hozzáférés tiltása bizonyított |
| 6 | Üzleti API | Minden végpont tenant- és authorization-védett |
| 7 | Webes felület | Szerepkör szerinti navigáció és hibakezelés működik |

A middleware forrása elkészült, de futtatással még nincs validálva, és nem helyettesíti a teljes authorization motort. A fájlazonosítók és a közvetlen fájlkapcsolatok hiteles nyilvántartása a `modul_es_fajl_nyilvantartas.md`.

## Mobil PWA, éves naptár, riasztás és SZMK-szavazás – 2026-12-18

### Demó fájlfüggőségek
```text
demo/index.html
 ├── demo/manifest.webmanifest
 ├── demo/sw.js
 ├── demo/icon.svg
 └── demo/ovodakom-mintaadatok.csv
```

A böngészőoldali bemutató a CSV-t tölti be, a változtatható demóadatokat pedig helyben tárolja. A service worker csak az alkalmazás statikus vázát és a fiktív CSV-t gyorsítótárazza.

### Tervezett éles modulkapcsolatok
```mermaid
flowchart TD
 AUTH[Hitelesítés és gondviselői kapcsolat] --> CAL[Éves naptár API]
 AUTH --> POLL[Szavazás API]
 AUTH --> PREF[Szülői értesítési beállítások]
 CAL --> DIGEST[Heti összefoglaló ütemező]
 CAL --> PUSH[Push értesítési szolgáltatás]
 ALERT[Sürgős riasztás] --> PUSH
 PUSH --> RECEIPT[Kézbesítési és nyugtázási napló]
 POLL --> UNIQUE[UNIQUE poll_id + child_id]
 CHILD[Gyermek/család adatmodell] --> AUTH
 CHILD --> POLL
 PWA[Web/PWA/Android kliens] --> AUTH
 PWA --> CAL
 PWA --> POLL
 PWA --> PREF
```

Az egyedi szavazati korlátot kizárólag adatbázis-szintű `UNIQUE(poll_id, child_id)` és tranzakciós backend-ellenőrzés garantálhatja. A kliensoldali tiltás csak felhasználói visszajelzés. A részletes követelményeket a `docs/modul_naptar_ertesites_szavazas.md` rögzíti.


## Jogosultsági és üzenetküldési kapcsolatok – 2026-12-18

- Óvoda/admin → háromfokozatú intézményi riasztás → intézmény vagy kiválasztott csoport szülői fiókjai.
- Szülői fiók → gyermek–csoport kapcsolat → csoport két óvónője (közös postaláda) vagy egy kijelölt óvónő (privát beszélgetés).
- Óvónői fiók → saját csoport tagsága → csak a csoporthoz rendelt szülői üzenetek és privát címzettként neki küldött üzenetek.
- Családi fiók → több gyermek → több csoportnaptár és gyermekenként külön szavazat.
- SZMK-jogosultság → szavazás létrehozása; a szavazás leadása minden jogosult szülői fiók számára elérhető.

Éles backendben a privát beszélgetéshez résztvevői hozzáférés-ellenőrzés, a csoportos postaládához óvónő–csoport tagság, a SZMK kezdeményezéshez pedig szerveroldali permission policy szükséges. A kliensoldali demó-szűrés nem biztonsági határ.
