# ÓvodaKom – első működő webes változat fejlesztési terve

FILE-ID: FILE-DOC-WEB-ROADMAP-001
MOD-ID: MOD-M0-CORE
PURPOSE: Az ÓvodaKom kommunikációs, naptári, felhasználói, gyermek- és családi funkciókat tartalmazó webes verziójának szakaszolt megvalósítási terve.
DEPENDS_ON: FILE-DOC-PROJECT-001, FILE-DOC-NAV-CONCEPT-001, FILE-DOC-REGISTRY-001, MOD-M0-TENANT
USED_BY: MOD-M0-CORE, MOD-M0-AUTH, MOD-M0-AUTHZ, MOD-M1-WEB, MOD-M2-MSG, MOD-M2-CAL, MOD-M2-NOTIFY
ACCESS: fejlesztői dokumentáció
DATA-CLASS: none

Repository: zsopro/Ovoda
Fejlesztési ág: te_test_com
Dátum: 2026-12-17
Állapot: tervezett megvalósítási sorrend

## 1. A cél – mit tudjon az első használható verzió, és mi a teljes M7-es cél?

A fejlesztés két egymásra épülő kiadási szintet tartalmaz. Az első használható kiadás a webes alapokat, fiókokat, intézményi kommunikációt és éves naptárat adja. A teljes, M7-ig tartó cél ezen felül tartalmazza a felhasználói profilokat, a gyermekprofilokat és a családi/gondviselői kapcsolatokat is. Ezeket nem hagyjuk ki: a biztonságos alapok után, külön fejlesztési szakaszban építjük meg.

Az első ÓvodaKom webes változat egy reszponzív, telefonon és számítógépen is használható intézményi kommunikációs felület legyen. Az óvoda és a hozzá tartozó felhasználók biztonságosan tudjanak közleményeket, üzeneteket és éves naptári eseményeket kezelni.

### Az első verzió része
- Nyilvános bemutatkozó/kezdőoldal és jól áttekinthető, a korábban megtervezett menüstruktúra.
- Felhasználói regisztráció vagy meghívásos fióklétrehozás, bejelentkezés és kijelentkezés.
- E-mail-cím mentése a felhasználói fiókhoz, egyediség-ellenőrzés és e-mail-cím megerősítése.
- Intézményhez tartozó felhasználói tagságok és szerveroldali szerepkör-ellenőrzés.
- Intézményi közlemények és célzott kommunikáció.
- Éves naptár: események létrehozása, módosítása, törlése és megtekintése.
- Alapvető értesítések a fontos közleményekről és naptári eseményekről.
- Mobilra optimalizált felület, hibajelzések és alapvető akadálymentesség.

### Nem része az első kiadásnak, de része a teljes M7-es célverziónak
- Gyermekek adatainak rögzítése, gyermekprofilok és gyermekhez rendelt családi/gondviselői kapcsolatok. Ezek az M5 szakaszban készülnek, nem az első kiadásban.
- Gyermekek óvodai érkeztető/beléptető rendszere, jelenléti nyilvántartása vagy automatikus átadás-átvételi napló.
- Egészségügyi adatok, TAJ-számok és különleges érzékeny adatok – ezek nem tartoznak a jelenlegi célba.
- Díjbeszedés, étkezésrendelés, beiratkozási ügyintézés és egyéb későbbi adminisztráció.
- Natív Android/iOS alkalmazás; az első körben reszponzív weboldal készül.

Fontos különbség: a weboldal felhasználóinak bejelentkezése szükséges a védett kommunikációhoz. Ez nem gyermekbeléptetés, és nem rögzít gyermekek érkezését vagy távozását.

## 2. Fejlesztési szakaszok

### M0 – Alapok és automatikus ellenőrzés
**Cél:** stabil backend, adatbázis, intézményi elkülönítés és tesztelési folyamat.
- Laravel alkalmazás és PostgreSQL-alapú éles adatmodell.
- Intézmények, felhasználók, intézményi tagságok és csoportok alapjai.
- Tenant-izoláció: minden intézményi adat csak az arra jogosult intézmény felhasználóinak érhető el.
- GitHub Actions: Composer, migrációk és PHPUnit tesztek futtatása.
- FILE-ID/MOD-ID metaadat-ellenőrzés beépítése a CI-folyamatba.
**Elfogadási feltétel:** a CI zöld; a migrációk és a tenant negatív tesztek ténylegesen lefutnak; idegen intézmény adatai nem érhetők el.

### M1 – A weboldal váza és a menürendszer
**Cél:** a korábban elfogadott képernyőtervekből működő, reszponzív weboldal.
- Közös fejléc, ÓvodaKom arculat, logó és lábléc.
- Nyilvános bemutatkozó kezdőoldal.
- A megbeszélt főmenü és almenük felépítése; a még nem elkészült modulok egyértelmű „később érkezik” állapottal jelennek meg.
- Mobil hamburger menü, asztali navigáció, aktív menüpont és visszanavigálás.
- Bejelentkezés után szerepkörhöz igazított áttekintő oldal.
- Egységes komponensek, betöltési állapotok, üres állapotok és hibaüzenetek.
**Elfogadási feltétel:** a fő oldalak telefonon és asztali nézetben is használhatók; a menü minden pontja a megfelelő oldalra visz; a Generátorokhoz nem nyúlunk, ha az külön projektterület.

### M2 – Felhasználói fiók, e-mail és intézményi tagság
**Cél:** az intézményi kommunikáció résztvevői biztonságosan be tudjanak lépni.
- Fiók létrehozása meghívással vagy jóváhagyott regisztrációval.
- E-mail-cím mentése, egyediségvizsgálata, megerősítő levél és címváltoztatási folyamat.
- Biztonságos jelszókezelés, jelszó-visszaállítás, kijelentkezés.
- Intézményi meghívók és tagságok kezelése.
- Alapszerepkörök: platformadminisztrátor, óvodavezető, dolgozó és szülő/gondviselő.
- A felhasználó csak aktív intézményi tagság alapján érheti el az intézmény felületét.
**Elfogadási feltétel:** a fiókfolyamat végig működik; az e-mail-cím megerősíthető; a szerepkörök és intézményi határok szerveroldalon érvényesülnek.

### M3 – Intézményi közlemények és kommunikáció
**Cél:** az óvoda digitális közleményeket és üzeneteket tudjon küldeni a megfelelő felhasználóknak.
- Intézményi közlemény létrehozása, szerkesztése, archiválása.
- Célcsoport kiválasztása: minden intézményi felhasználó, dolgozók vagy szülők/gondviselők.
- Későbbi bővítésként csoportszintű célzás, gyermekprofilok nélkül, a felhasználók intézményi/csoporttagsága alapján.
- Szülői válasz vagy kétirányú üzenetküldés külön jogosultsággal.
- Olvasottsági állapot és időbélyeg, ahol ez szükséges.
- Mellékletek csak biztonságos fájltípus- és méretkorláttal, későbbi almodulként.
**Elfogadási feltétel:** a címzett csak a neki szánt közleményt látja; másik intézmény felhasználója nem fér hozzá; minden művelet jogosultság-ellenőrzött.

### M4 – Éves naptár és eseménykezelés
**Cél:** az intézmény éves programjai egy közös, naprakész naptárban jelenjenek meg.
- Éves, havi és heti nézet.
- Esemény létrehozása, módosítása, törlése.
- Esemény neve, leírása, kezdete/vége, helyszíne és célközönsége.
- Intézményi és – később – csoportszintű események.
- Ismétlődő események, szünetek és fontos határidők kezelése.
- Naptári események megjelenítése a kezdőoldali áttekintőn.
**Elfogadási feltétel:** az események helyes időzónával jelennek meg, csak jogosult szerepkör módosíthatja őket, és a célközönség megfelelően szűrhető.

### M5 – Felhasználói profilok, gyermekprofilok és családi kapcsolatok
**Cél:** a kommunikációs és naptári alapokra építve az intézmény kezelhesse a gyermekekhez és családokhoz tartozó alapvető, szükséges adatokat.
- Felhasználói profil: név, e-mail-cím, elérhetőségi és értesítési beállítások.
- Gyermekprofil: kizárólag a működéshez szükséges alapadatok, például név, intézmény és csoport.
- Családi/gondviselői kapcsolatok: egy gyermekhez több jogosult gondviselő kapcsolható, és egy gondviselő több gyermekhez is tartozhat.
- Meghívás és jóváhagyás a gondviselői fiók összekapcsolásához; a kapcsolatot nem pusztán a kliensoldal állítja be.
- Jogosultsági szintek: ki láthatja és módosíthatja az adott gyermek adatait, illetve ki kapja a közleményeket.
- Csoportba sorolás, áthelyezés és a kapcsolatok változásának naplózása.
- Tesztelés kizárólag kitalált gyermek- és családi adatokkal.
- Egészségügyi adat, TAJ-szám, gyermekbeléptetés és jelenléti/érkeztetési funkció nem része ennek a szakasznak.
**Elfogadási feltétel:** csak ellenőrzött gondviselői kapcsolat és megfelelő intézményi szerepkör ad hozzáférést; intézmények és családok adatai között nincs jogosulatlan átjárás; minden érzékeny művelet auditált.

### M6 – Intézményi kezelőfelület, értesítések és audit
**Cél:** az óvodavezető és a kijelölt dolgozók a saját intézményük feladatait kezelhessék.
- Intézményi profil és alapadatok.
- Felhasználói meghívók, tagságok és szerepkörök kezelése.
- Közlemények, naptári események, csoportok és családi kapcsolatok adminisztrációja a jogosultságok szerint.
- Alkalmazáson belüli és e-mail értesítések, felhasználói beállításokkal.
- Fontos adminisztratív műveletek és hozzáférés-változások naplózása.
- Platformadminisztráció elkülönítése az intézményi és privát tartalmaktól.
**Elfogadási feltétel:** az intézményvezető csak a saját intézményét kezelheti; a dolgozók csak a rájuk bízott adatokat érhetik el; a platformadmin nem kap automatikus hozzáférést privát tartalmakhoz.

### M7 – Teljes körű tesztelés, adatvédelem és élesítésre előkészítés
**Cél:** a weboldal stabil, biztonságos és éles környezetbe telepíthető legyen.
- Funkcionális tesztek minden fő felhasználói szerepkörrel.
- Tenant-izolációs, jogosultsági, session- és e-mail-folyamat tesztek.
- Mobil/asztali böngészőtesztek, hozzáférhetőségi és teljesítményellenőrzés.
- Biztonságos naplózás, mentési és visszaállítási terv.
- Adatkezelési tájékoztató, adatmegőrzési szabályok és éles használat előtti jogi ellenőrzés.
- Éles tárhely és domain kiválasztása, HTTPS, környezeti titkok, migrációs és visszaállítási eljárás.
**Elfogadási feltétel:** minden kritikus teszt sikeres; nincs ismert kritikus biztonsági hiba; az élesítési ellenőrzőlista teljes.

## 3. Javasolt menü az első működő változathoz

| Főmenü | Első verzióban |
|---|---|
| Áttekintés | Aktuális közlemények, közelgő események, fontos információk |
| Üzenetek / Közlemények | Intézményi közlemények és jogosultság szerinti üzenetek |
| Éves naptár | Intézményi programok, események, határidők |
| Intézmény | Intézményi adatok és tagságok – jogosultság szerint |
| Felhasználók | Meghívások, szerepkörök – vezetői jogosultsággal |
| Értesítések | Alkalmazáson belüli és e-mail értesítések |
| Dokumentumtár | Első körben kikapcsolt vagy „később érkezik” |
| Felhasználói profilok | M2-ben alap, M5-ben kibővített profilkezelés |
| Gyermekek / Családok | M5-ben készül el, megfelelő gondviselői jogosultságokkal |
| Beiratkozás / Jelenlét / gyermekbeléptetés | Nem része a jelenlegi M7-es célterjedelemnek |

## 4. Fejlesztési és dokumentációs szabályok

- Minden fejlesztés kizárólag a `te_test_com` ágon történik; a `main` érintetlen marad.
- Minden új fájl stabil FILE-ID-t és tulajdonos MOD-ID-t kap.
- A fájlfejlécben vagy formátumspecifikus metaadatban szerepel a PURPOSE, DEPENDS_ON, USED_BY, ACCESS és DATA-CLASS.
- Minden változtatás után frissül a központi fájl- és modulnyilvántartás, a fájltérkép, a függőségi térkép és az állapotjelentés.
- Egy szakasz csak akkor kész, ha a kód elkészült, a CI-ben a tesztek lefutottak, az eredmény ellenőrzött, és a dokumentáció naprakész.
- A prototípus kizárólag fiktív tesztadatokkal készül; valódi gyermekadatot nem töltünk fel.

## 5. Azonnali következő fejlesztési sorrend

1. A jelenlegi GitHub Actions CI hibáinak javítása és zöld futás elérése.
2. Fájlazonosító- és függőségellenőrző hozzáadása a CI-hez.
3. M1 webes váz: fejléc, menü, nyilvános kezdőoldal, belépés utáni áttekintő és reszponzív megjelenés.
4. M2 fiók, e-mail-megerősítés, intézményi tagság és szerepkörök.
5. M3 közlemények/kommunikáció.
6. M4 éves naptár.
7. M5 felhasználói profilok, gyermekprofilok és családi/gondviselői kapcsolatok.
8. M6 intézményi kezelőfelület, értesítések és audit.
9. M7 teljes körű tesztelés, adatvédelmi ellenőrzés és élesítés-előkészítés.

A teljes terv M7-ig tart, és magában foglalja a felhasználói profilokat, a gyermekprofilokat és a családi/gondviselői kapcsolatokat. A gyermekek fizikai óvodai beléptetése, érkeztetése és jelenléti rendszere ettől különálló funkció, és jelenleg nem része a vállalt terjedelemnek.
