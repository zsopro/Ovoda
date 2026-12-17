# ÓvodaKom – modul- és fájlazonosítási nyilvántartás

Repository: zsopro/Ovoda
Ág: te_test_com
Verzió: 1.2 | Dátum: 2026-12-17

## Modulállapot
| Modul | Állapot |
|---|---|
| MOD-M0-CORE | Részben implementált |
| MOD-M0-TENANT | Alapséma, TenantContext és tagságellenőrző middleware forrása elkészült; futtatásra vár |
| MOD-M0-AUTH | User modell és Laravel session guard konfiguráció elkészült; login/logout folyamat még nincs |
| MOD-M0-AUTHZ | Tenant tagságellenőrzés elkészült; teljes erőforrás-szintű jogosultsági motor még nincs |
| MOD-M0-TEST | Health és tenant middleware tesztek forrása elkészült; futtatás nincs igazolva |
| MOD-M0-SEED | Tervezett |
| MOD-M0-AUDIT | Tervezett |
| MOD-M1-WEB | Koncepció kész, frontend még nincs |
| MOD-M1-ANDROID | Későbbi megvalósítás |
| MOD-M2-MSG / CAL / NOTIFY | Tervezett |
| MOD-M3-POLL | Tervezett |
| MOD-M4-ENROLL / DOCS | Tervezett |

## Forrásfájl-nyilvántartás
| FILE-ID | Útvonal | Modul | Feladat / állapot |
|---|---|---|---|
| FILE-BOOT-APP-001 | bootstrap/app.php | CORE | Bootstrap és tenant middleware alias |
| FILE-CORE-PROVIDER-001 | app/Providers/AppServiceProvider.php | CORE | Scoped TenantContext regisztráció |
| FILE-API-HEALTH-001 | routes/api.php | CORE | Nyilvános health végpont |
| FILE-CONFIG-AUTH-001 | config/auth.php | AUTH | Session guard és Eloquent user provider |
| FILE-CONFIG-DATABASE-001 | config/database.php | CORE | PostgreSQL és SQLite tesztkapcsolat |
| FILE-DB-MIGRATION-TENANT-001 | database/migrations/2026_12_17_000001_create_institution_foundation_tables.php | TENANT | Intézmény, user, tagság, csoport séma |
| FILE-MODEL-INSTITUTION-001 | app/Models/Institution.php | TENANT | Intézmény modell |
| FILE-MODEL-GROUP-001 | app/Models/Group.php | TENANT | Intézményi csoport |
| FILE-MODEL-USER-001 | app/Models/User.php | AUTH | Felhasználó és intézményi tagság |
| FILE-SVC-TENANT-CONTEXT-001 | app/Support/TenantContext.php | TENANT | Kéréshez kötött intézményi kontextus |
| FILE-MW-TENANT-001 | app/Http/Middleware/ResolveTenantContext.php | TENANT | Aktív tagság ellenőrzése, tenant kiválasztás |
| FILE-TEST-TENANT-MIDDLEWARE-001 | tests/Feature/TenantContextMiddlewareTest.php | TEST | 7 pozitív/negatív tenant teszteset |
| FILE-TEST-API-HEALTH-001 | tests/Feature/ApiHealthTest.php | TEST | Health endpoint tesztforrás |

## Biztonsági szabályok
- A tenant middleware csak hitelesített felhasználó aktív intézményi tagságából old fel kontextust.
- Az X-Institution-Id fejléc csak választási kérés; önmagában nem jogosít hozzáférésre.
- Több aktív tagságnál explicit intézményválasztás szükséges.
- Idegen vagy inaktív tagság, illetve inaktív intézmény esetén hozzáférés-megtagadás történik.
- A platformadmin technikai jogosultsága nem jelent automatikus hozzáférést privát gyermek- vagy üzenettartalomhoz.
- A prototípus kizárólag fiktív adatokat használ.

## Változáskezelés
Minden új fájl kap stabil FILE-ID és MOD-ID azonosítót. Kódmódosítás után frissítendő a fájltérkép, a függőségi térkép és ez a nyilvántartás. Késznek csak az implementált, futtatással tesztelt és dokumentált elem nevezhető.