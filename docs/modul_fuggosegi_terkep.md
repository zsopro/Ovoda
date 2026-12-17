# ÓvodaKom – modulfüggőségi térkép

**Repository:** zsopro/Ovoda  
**Ág:** te_test_com  
**Dátum:** 2026-12-17

## 1. Függőségi alapelv
A függőség egyirányú legyen: a magasabb szintű üzleti modulok használhatják az alaprendszert, de az alaprendszer nem függhet az üzleti moduloktól. A web és Android kliens nem kerülheti meg a backend/API réteget.

## 2. Logikai rétegek

```mermaid
flowchart TD
  UI[Web / Android kliens] --> API[API réteg]
  API --> AUTH[Hitelesítés]
  API --> AUTHZ[Jogosultsági motor]
  API --> DOMAIN[Intézményi és üzleti modulok]
  DOMAIN --> CORE[Közös típusok és validáció]
  DOMAIN --> DB[Adatbázis-hozzáférési réteg]
  AUTHZ --> TENANT[Intézményi kontextus]
  AUTHZ --> AUTH
  DB --> STORE[(Adatbázis)]
  DOMAIN --> AUDIT[Auditnapló]
  API --> NOTIFY[Értesítési szolgáltatás]
```

## 3. Modulonkénti függőségek és fogyasztók

| Modul | Közvetlenül függ | Kik használják |
|---|---|---|
| MOD-M0-CORE | Nincs | Minden modul |
| MOD-M0-TENANT | MOD-M0-CORE | AUTHZ, intézményi modulok, API |
| MOD-M0-AUTH | MOD-M0-CORE | API, AUTHZ |
| MOD-M0-AUTHZ | CORE, TENANT, AUTH | Minden védett backend modul |
| MOD-M0-AUDIT | CORE, AUTH | AUTHZ, vezetői és platform-admin műveletek |
| MOD-M0-SEED | CORE, TENANT | Csak fejlesztői és tesztkörnyezet |
| MOD-M0-TEST | AUTHZ, TENANT, SEED | CI és fejlesztői ellenőrzés |
| MOD-M1-WEB | API-szerződések, közös UI-típusok | Felhasználók böngészője |
| MOD-M1-ANDROID | API-szerződések, közös típusok | Felhasználók Android-eszköze |
| MOD-M2-MSG | API, AUTHZ, AUDIT, NOTIFY | Szülő, dolgozó, vezető – célzott jogosultság szerint |
| MOD-M2-CAL | API, AUTHZ, AUDIT, NOTIFY | Szülő, dolgozó, vezető – intézmény/csoport szerint |
| MOD-M2-NOTIFY | AUTH, AUTHZ, üzenet- és naptáresemények | Jogosult címzettek |
| MOD-M3-POLL | API, AUTHZ, AUDIT, intézmény/csoport | Jogosult szavazók és kezelők |
| MOD-M4-ENROLL | API, AUTHZ, AUDIT, dokumentumtár | Jelentkező gondviselő és kijelölt intézményi dolgozó |
| MOD-M4-DOCS | API, AUTHZ, AUDIT, biztonságos fájltárolás | Dokumentumhoz rendelt jogosultak |

## 4. Kötelező kérésfeldolgozási sorrend
1. Hitelesítsd a felhasználót.
2. Hozd létre a szerveroldali tenant- és felhasználói kontextust; ezt a kliens nem írhatja felül.
3. Ellenőrizd a szerepkört és a konkrét erőforráshoz fűződő kapcsolatot.
4. Ellenőrizd az intézményi és csoportszintű hatókört.
5. Csak a megengedett adatmezőket add vissza.
6. Módosításkor ellenőrizd a műveleti jogosultságot, majd naplózd a szükséges eseményt.
7. A jogosultság hiányát következetesen utasítsd el; ne szivárogjon ki más intézmény rekordjának létezése sem.

## 5. Tiltott függőségek
- Kliensalkalmazás nem férhet közvetlenül az adatbázishoz.
- Üzleti modul nem valósíthat meg saját, párhuzamos jogosultsági motort.
- Egy modul nem importálhat másik modul belső adatbázis-implementációjából; csak publikus szolgáltatási szerződést használhat.
- A tesztadat-generátor nem futhat éles környezetben.
- Értesítési modul nem küldhet tesztkörnyezetből valódi e-mailt vagy SMS-t.
- A platformadmin jogosultság nem használható tartalmi adatok általános böngészésére.

## 6. Fejlesztési sorrend és kapuk

| Sorrend | Munka | Kilépési feltétel |
|---|---|---|
| 0 | Projektstruktúra és közös típusok | Build és lint alap működik |
| 1 | Tenant és adatmodell | Intézményi rekordok kötelező tenant-kapcsolattal |
| 2 | Hitelesítés | Fiók és munkamenet tesztelhető |
| 3 | Jogosultsági motor | Pozitív és negatív hozzáférési tesztek |
| 4 | Fiktív seed és tesztcsomag | A/B óvoda izolációs tesztje sikeres |
| 5 | API és webes váz | Csak engedélyezett adatok jelennek meg |
| 6 | Üzenetek és éves naptár | Modulonkénti jogosultsági és integrációs tesztek |

## 7. Változáskövetés
Ha bármely modul új függőséget vezet be, a változtatást ebben a dokumentumban és a modul-/fájlazonosítási nyilvántartásban is rögzíteni kell. A PR/commit leírás nevezze meg az érintett MOD-ID-ket és FILE-ID-ket.

**Állapot:** architekturális terv. A diagram nem bizonyítja, hogy a modulok már implementálva vannak.

## 8. Első implementált kódszelet – 2026-12-17

```mermaid
flowchart TD
  CLI[artisan] --> BOOT[Laravel bootstrap]
  HTTP[public/index.php] --> BOOT
  BOOT --> ROUTE[routes/api.php]
  ROUTE --> HEALTH[GET /api/health]
  MIG[tenant foundation migration] --> DB[(PostgreSQL)]
  MODEL[Institution / Group / User models] --> MIG
  TEST[ApiHealthTest] --> HEALTH
```

| Fájl / komponens | Közvetlen függőség | Fogyasztó / határ |
|---|---|---|
| Laravel bootstrap | composer autoload, app config | HTTP és CLI belépési pont |
| API health route | Laravel routing | Csak szolgáltatásállapotot ad vissza; üzleti adatot nem |
| Tenant foundation migration | PostgreSQL | Intézmény, felhasználó, tagság és csoport alapséma |
| Eloquent modellek | Migráció által létrehozott táblák | Backend szolgáltatások |
| API health feature teszt | Laravel test harness | CI / fejlesztői ellenőrzés |

**Biztonsági korlát:** a jelenlegi adatmodell még nem valósít meg tenant middleware-t vagy erőforrásonkénti jogosultság-ellenőrzést. A következő M0 lépés az intézményi kontextus szerveroldali feloldása, majd a negatív tenant-izolációs tesztek. Ezt megelőzően gyermek-, üzenet- vagy dokumentumadatot kiszolgáló API nem kerülhet be.
