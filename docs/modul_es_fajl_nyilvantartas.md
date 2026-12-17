# ÓvodaKom – modul- és fájlazonosítási nyilvántartás

**Repository:** zsopro/Ovoda  
**Kötelező ág:** te_test_com  
**Verzió:** 1.1  
**Dátum:** 2026-12-17

## 1. Cél
Ez a nyilvántartás biztosítja, hogy minden projektfájl egyértelműen azonosítható legyen: melyik projekthez és modulhoz tartozik, mi a feladata, mely komponensektől függ, mely komponensek használják, és mely szerepkörök férhetnek hozzá.

## 2. Azonosító-konvenció

| Előtag | Jelentés | Példa |
|---|---|---|
| OK | ÓvodaKom projekt | OK |
| MOD | Funkcionális modul | MOD-M0-AUTHZ |
| FILE | Egyedi fájlazonosító | FILE-SVC-AUTHZ-001 |
| API | Backend végpont vagy szerződés | API-AUTHZ-001 |
| DB | Adatbázis-objektum | DB-TABLE-CHILDREN |
| TEST | Teszteset vagy tesztcsomag | TEST-TENANT-001 |
| DOC | Dokumentum | DOC-ARCH-001 |

Az azonosító stabil: átnevezéskor vagy áthelyezéskor nem változik. Törölt azonosítót nem osztunk ki újra.

## 3. Modulazonosítók

| Modulazonosító | Modul | Hatókör | Állapot |
|---|---|---|---|
| MOD-M0-CORE | Alaprendszer és adatmodell | Közös technikai alapok | Részben implementált |
| MOD-M0-TENANT | Intézményi elkülönítés | Tenant-határok és intézményi adatok | Adatséma első része implementált; izolációs middleware még hiányzik |
| MOD-M0-AUTH | Hitelesítés | Bejelentkezés, munkamenetek | User modell és tábla alapja implementált; login még hiányzik |
| MOD-M0-AUTHZ | Jogosultsági motor | Szerepkörök, kapcsolatok, szabályok | Specifikált, implementálatlan |
| MOD-M0-SEED | Fiktív tesztadatok | Seed és tesztadat-generálás | Tervezett |
| MOD-M0-AUDIT | Auditnapló | Jogosultság- és adminműveletek | Tervezett |
| MOD-M0-TEST | Biztonsági és integrációs tesztek | Tenant-izoláció, hozzáférések | API health teszt implementálva; tenant tesztek még hiányoznak |
| MOD-M1-WEB | Webes felület | Reszponzív felhasználói felület | Koncepció kész |
| MOD-M1-ANDROID | Android-kliens | Mobilalkalmazás | Későbbi megvalósítás |
| MOD-M2-MSG | Kommunikáció | Üzenetek, közlemények | Tervezett |
| MOD-M2-CAL | Éves programnaptár | Nevelési éves események | Tervezett |
| MOD-M2-NOTIFY | Értesítések | Alkalmazáson belüli és push értesítések | Tervezett |
| MOD-M3-POLL | Szavazások és SZMK | Korlátozott szavazási funkciók | Tervezett |
| MOD-M4-ENROLL | Digitális beiratkozás | Jelentkezés és státuszkezelés | Tervezett |
| MOD-M4-DOCS | Dokumentumtár | Dokumentumok és nyilatkozatok | Tervezett |

## 4. Fájlazonosítási szabály
Minden új forrásfájl fejlécében vagy a hozzá tartozó manifestben szerepeljen:
- FILE-ID
- Modulazonosító
- Relatív fájlútvonal
- Rövid felelősség/leírás
- Közvetlen függőségek
- Használó/függő komponensek
- Érintett jogosultsági szabály vagy adatbesorolás

Javasolt TypeScript/JavaScript fejléc:

```js
/**
 * FILE-ID: FILE-SVC-AUTHZ-001
 * MODULE: MOD-M0-AUTHZ
 * PURPOSE: Központi szerveroldali hozzáférés-ellenőrzés.
 * DEPENDS_ON: MOD-M0-AUTH, MOD-M0-TENANT, MOD-M0-CORE
 * USED_BY: MOD-M1-WEB, MOD-M2-MSG, MOD-M2-CAL, MOD-M3-POLL, MOD-M4-ENROLL
 * ACCESS: backend-internal
 */
```

## 5. Nyilvántartási mezők
| Mező | Kötelező | Magyarázat |
|---|---|---|
| FILE-ID | Igen | Stabil egyedi azonosító |
| Path | Igen | Aktuális repository-útvonal |
| Module-ID | Igen | Tulajdonos modul |
| Status | Igen | planned / implemented / tested / deprecated |
| Purpose | Igen | Egyetlen világos felelősség |
| Depends-on | Igen | Közvetlen függőségek vagy „none” |
| Used-by | Igen | Ismert fogyasztó modulok |
| Access | Igen | public / authenticated / role-scoped / backend-internal / test-only |
| Data-class | Igen | none / synthetic-personal / personal / special-category |
| Tests | Implementációkor | Kapcsolódó TEST-ID-k |

## 6. Kezdeti dokumentum- és eszköznyilvántartás

| FILE-ID | Útvonal | Modul | Állapot | Használat / függőség |
|---|---|---|---|---|
| FILE-DOC-README-001 | README.md | MOD-M0-CORE | Létezik | Projekt belépési pont; dokumentumokra mutat |
| FILE-DOC-PROJECT-001 | docs/projektleiras.md | MOD-M0-CORE | Létezik | Termékhatókör és alapelvek |
| FILE-DOC-MAP-001 | docs/fajlterkep.md | MOD-M0-CORE | Létezik | Tervezett repository-szerkezet |
| FILE-DOC-ROADMAP-001 | docs/tovabbi_fejlesztesek.md | MOD-M0-CORE | Létezik | Mérföldkövek és minőségi kapuk |
| FILE-DOC-AUTHZ-001 | docs/jogosultsagi_matrix.md | MOD-M0-AUTHZ | Létezik | Jogosultsági követelmények; minden védett modul használja |
| FILE-DOC-UX-001 | docs/kezdooldal_es_navigacio.md | MOD-M1-WEB | Létezik | UI-koncepció és navigáció |
| FILE-DOC-STATUS-001 | docs/fejlesztesi_allapotjelentes_2026-12-17.md | MOD-M0-CORE | Létezik | Dátumozott státuszriport |
| FILE-DOC-REGISTRY-001 | docs/modul_es_fajl_nyilvantartas.md | MOD-M0-CORE | Létezik | Ez a nyilvántartás |
| FILE-DOC-DEPENDENCY-001 | docs/modul_fuggosegi_terkep.md | MOD-M0-CORE | Létezik | Modulkapcsolatok és fejlesztési sorrend |
| FILE-UI-HOME-SVG-001 | assets/ui/kezdooldal-attekintes.svg | MOD-M1-WEB | Létezik | Statikus kezdőoldal-koncepció; nem futtatható UI |
| FILE-UI-NAV-SVG-001 | assets/ui/navigacios-terkep.svg | MOD-M1-WEB | Létezik | Navigációs térkép; nem működő router |


## 6/A. Első M0 kódfájlok nyilvántartása – 2026-12-17

| FILE-ID | Útvonal | Modul | Állapot | Függőségek / használók |
|---|---|---|---|---|
| FILE-BOOT-ARTISAN-001 | artisan | MOD-M0-CORE | Implementált, nem futtatott | Laravel CLI; FILE-BOOT-APP-001 |
| FILE-BOOT-APP-001 | bootstrap/app.php | MOD-M0-CORE | Implementált, nem futtatott | Laravel bootstrap; API route regisztráció |
| FILE-BOOT-PROVIDERS-001 | bootstrap/providers.php | MOD-M0-CORE | Implementált, nem futtatott | AppServiceProvider |
| FILE-CORE-PROVIDER-001 | app/Providers/AppServiceProvider.php | MOD-M0-CORE | Implementált, üres alap | Laravel service container |
| FILE-API-HEALTH-001 | routes/api.php | MOD-M0-CORE | Implementált, teszttel lefedett forrás | FILE-BOOT-APP-001; kliens/deployment health check |
| FILE-HTTP-INDEX-001 | public/index.php | MOD-M0-CORE | Implementált, nem futtatott | Webszerver HTTP belépési pont |
| FILE-CONFIG-ENV-001 | .env.example | MOD-M0-CORE | Implementált | Lokális/deployment konfigurációs minta; titok nélkül |
| FILE-CONFIG-APP-001 | config/app.php | MOD-M0-CORE | Implementált | Laravel app konfiguráció |
| FILE-CONFIG-DATABASE-001 | config/database.php | MOD-M0-CORE | Implementált | PostgreSQL kapcsolat |
| FILE-DB-MIGRATION-TENANT-001 | database/migrations/2026_12_17_000001_create_institution_foundation_tables.php | MOD-M0-TENANT | Implementált, migráció nem futtatott | institutions, users, institution_user, groups |
| FILE-MODEL-INSTITUTION-001 | app/Models/Institution.php | MOD-M0-TENANT | Implementált | Intézmény és tagságok/csoportok kapcsolata |
| FILE-MODEL-GROUP-001 | app/Models/Group.php | MOD-M0-TENANT | Implementált | Intézményhez rendelt csoport |
| FILE-MODEL-USER-001 | app/Models/User.php | MOD-M0-AUTH | Implementált | Hitelesíthető felhasználó és intézményi tagság |
| FILE-TEST-CONFIG-001 | phpunit.xml | MOD-M0-TEST | Implementált | PHPUnit konfiguráció |
| FILE-TEST-BASE-001 | tests/TestCase.php | MOD-M0-TEST | Implementált | Feature tesztek közös alapja |
| FILE-TEST-API-HEALTH-001 | tests/Feature/ApiHealthTest.php | MOD-M0-TEST | Implementált, nem futtatott | FILE-API-HEALTH-001 |
| FILE-CONFIG-GITIGNORE-001 | .gitignore | MOD-M0-CORE | Implementált | Kizárja a vendor, .env és generált fájlokat |

## 7. Fájl- és modulhasználati jogosultság
- A repository-ban a fejlesztők módosíthatják a kódot, de az alkalmazás felhasználói nem kapnak közvetlen fájlhozzáférést.
- A webes és Android-kliensek csak dokumentált API-kon keresztül használhatják a backend modulokat.
- Az adatbázist kizárólag a backend szolgáltatások érik el; kliens közvetlen adatbázis-kapcsolatot nem kap.
- A jogosultsági motor belső szolgáltatás; minden adatot visszaadó vagy módosító backend modul köteles meghívni.
- A tesztadat-generátor csak fejlesztői/teszt környezetben futhat.
- A platformadmin technikai hozzáférése nem jelent automatikus hozzáférést privát gyermek- vagy üzenettartalomhoz.

## 8. Változáskezelés
1. Új fájl létrehozása előtt azonosítót kell foglalni ebben a nyilvántartásban.
2. Fájl áthelyezésekor az azonosító változatlan marad; az útvonal frissül.
3. Modulfüggőség módosításakor a függőségi térképet is frissíteni kell.
4. Jogosultságot érintő változáskor a jogosultsági mátrix és a negatív tesztek is frissítendők.
5. Minden commit csak a te_test_com ágra készülhet, amíg külön döntés nem születik.
6. Késznek csak az implementált, tesztelt és dokumentált elem nevezhető; a koncepció nem kész funkció.

## 9. Kötelező lezárási ellenőrzőlista
- [ ] FILE-ID és MODULE-ID szerepel.
- [ ] A fájl felelőssége egyértelmű és nem duplikál másik modult.
- [ ] A függőségek és fogyasztók rögzítve vannak.
- [ ] A hozzáférési szint és az adatbesorolás meg van adva.
- [ ] A kapcsolódó tesztek lefutottak.
- [ ] A fájltérkép és ez a nyilvántartás frissült.