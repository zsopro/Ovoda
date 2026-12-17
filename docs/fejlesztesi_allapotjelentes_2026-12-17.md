# ÓvodaKom – fejlesztési állapotjelentés

**Jelentés dátuma:** 2026-12-17  
**Vizsgált repository:** `zsopro/Ovoda`  
**Vizsgált ág:** `te_test_com`  
**Állapot:** M0 első kódszelete létrehozva; futtatási ellenőrzésre vár

## 1. Vezetői összefoglaló

A projekt célja egy központi szerveren futó, több óvodát kiszolgáló, webes és később Androidon is használható platform. A jelenlegi GitHub-állapot alapján az alapötlet, a fő modulok, a jogosultsági elvek és a navigációs koncepció dokumentálva vannak. A tényleges implementáció első kódszelete már megtalálható a vizsgált ágon: Laravel 12 projektindító, PostgreSQL-konfiguráció, intézményi alapséma, Eloquent modellek és health endpoint. A függőségek telepítése, migráció futtatása és tesztfuttatás még nincs igazolva.

## 2. Ellenőrzött, már meglévő elemek

| Terület | Állapot | Megjegyzés |
|---|---|---|
| Projektleírás | Kész dokumentáció | Cél, hatókör, modulok és alapelvek |
| Fájltérkép | Kész dokumentáció | Jelenlegi fájlok és tervezett szerkezet |
| További fejlesztési terv | Kész dokumentáció | Tervezett modulok és fejlesztési irány |
| Jogosultsági mátrix | Kész dokumentáció | Szerepkörök és hozzáférési elvek |
| Kezdőoldal koncepció | Kész vizuális terv | SVG, nem működő weboldal |
| Navigációs térkép | Kész vizuális terv | SVG, nem működő navigáció |
| UX/navigációs leírás | Kész dokumentáció | Szerepkörök és oldalak leírása |
| README | Frissítve | A dokumentumokra és tervekre mutató hivatkozások |

## 3. Már létrehozott M0 kódelemek\n\n- Laravel 12 / PHP 8.2 projektindító és HTTP/CLI belépési pont.\n- PostgreSQL alapértelmezett adatbázis-konfiguráció.\n- Intézmények, felhasználók, intézményi tagságok és csoportok migrációs sémája.\n- Institution, Group és User Eloquent modellek.\n- Nem érzékeny `GET /api/health` API végpont.\n- PHPUnit feature teszt a health végponthoz.\n\nEzek forráskódként kerültek fel a GitHubra, de a futtatásuk és a tesztek sikeressége még nincs igazolva.\n\n## 4. Még el nem készült fejlesztési elemek

A vizsgált ágban nem találtam implementált alkalmazáskódot vagy futtatható rendszert az alábbiakhoz:

- frontend alkalmazás és reszponzív oldalak;
- backend/API;
- adatbázis-séma és migrációk;
- bejelentkezés és munkamenet-kezelés;
- szerveroldali jogosultsági motor;
- több óvoda adatainak technikai elkülönítése;
- fiktív tesztadat-generátor;
- automatikus jogosultsági és integrációs tesztek;
- telepítési és futtatási konfiguráció.

Ezért jelenleg nincs olyan működő prototípus, amelyet böngészőben vagy Androidon tesztelni lehetne.

## 5. Rögzített termék- és adatkezelési alapelvek

1. Központi, többintézményes szolgáltatás.
2. Kizárólag fiktív adatok az első fejlesztési és tesztelési szakaszban.
3. A gyermek első körben csak névvel és életkorral szerepel.
4. A szülői tesztprofil kizárólag fiktív névvel és nem kézbesíthető teszt e-maillel, illetve fiktív telefonszámmal készül.
5. Egészségügyi adat, TAJ-szám és más érzékeny adat nem része az első prototípusnak.
6. A hozzáférés alapja a szerepkör, az intézményi tagság, a csoport-hozzárendelés és a gyermek–gondviselő kapcsolat.
7. A jogosultságokat minden védett műveletnél a szerver ellenőrzi; a menüpontok elrejtése nem elegendő.
8. A platformadminisztrátor nem kap automatikus tartalmi hozzáférést a gyermekek és szülők adataihoz.

## 6. Tervezett teljes termékmodulok

- intézmény- és csoportkezelés;
- felhasználók, gondviselők és jogosultságok;
- üzenetek és közlemények;
- teljes nevelési évre szóló programnaptár;
- értesítések és emlékeztetők;
- szavazások és SZMK-funkciók;
- digitális beiratkozás;
- dokumentumtár.

Ezek a projektterv részei, nem elkészült funkciók. A digitális beiratkozás és bármely valós gyermekadatot érintő funkció külön adatvédelmi és jogi előkészítést igényel az éles pilot előtt.

## 7. Javasolt következő fejlesztési sorrend

### M0 – Működő technikai alap
1. Frontend és backend projektváz létrehozása.
2. Adatbázis-séma: intézmény, csoport, felhasználó, gyermek, gondviselői kapcsolat.
3. Fiktív tesztadatok betöltése.
4. Bejelentkezés és szerepkör-alapú hozzáférés.
5. Szerveroldali intézményi és csoportszintű elkülönítés.
6. Automatikus negatív jogosultsági tesztek.

### M1 – Kezdőoldal és navigáció
1. Reszponzív kezdőoldal implementálása a jóváhagyott koncepció alapján.
2. Szülői, óvónői és vezetői kezdőoldal-változat.
3. Menüpontok és védett útvonalak összekötése a jogosultsági motorral.
4. Betöltési, üres, hiba- és hozzáférés-megtagadási állapotok.

### M2 – Első felhasználói modulok
1. Üzenetek és közlemények.
2. Éves programnaptár.
3. Értesítések.

A szavazások, digitális beiratkozás és dokumentumtár ezután következhetnek.

## 8. Elfogadási feltételek az első működő prototípushoz

- A és B óvoda tesztadatai között nincs jogosulatlan átjárás.
- A szülő kizárólag a hozzá rendelt gyermeket vagy gyermekeket látja.
- Az óvónő csak a kijelölt csoportjai adatait éri el.
- A vezető csak a saját intézményét kezeli.
- A tiltott adatok közvetlen API-hívással sem kérhetők le.
- A jogosultságmegtagadás és a jogosultságváltozás naplózható.
- Minden tesztadat egyértelműen fiktív.

## 9. GitHub-állapot és korlátozások

A vizsgálat a `te_test_com` ágra korlátozódott. A repository alapértelmezett ága `main`, de ez a munkafolyamat nem módosította. A jelentés a GitHubon látható fájlok és commitok állapotát tükrözi; helyi, fel nem töltött munkáról nem állít semmit.

**Összegzés:** a specifikációs és tervezési alapok elkészültek. A következő valódi mérföldkő nem újabb dokumentum, hanem az első futtatható M0 prototípus és annak automatizált jogosultsági tesztje.
\n\n## 10. Következő konkrét munkák\n\n1. Laravel függőségek telepítése és a projekt tényleges bootolásának ellenőrzése.\n2. Migráció futtatása PostgreSQL-en.\n3. Tenant-kontextus middleware és intézményi tagság ellenőrzése.\n4. Két fiktív intézmény seedelése.\n5. Negatív tesztek: A intézmény felhasználója nem olvashatja B intézmény adatait.\n\nA `main` ág változatlan; minden felsorolt módosítás a `te_test_com` ágon készült.\n