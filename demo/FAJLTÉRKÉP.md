# ÓvodaKom interaktív bemutató – fájlkapcsolati jegyzék

**Projekt:** zsopro/Ovoda  
**Célág:** `te_test_com`  
**Nyelv:** magyar  
**Adatbesorolás:** kizárólag szintetikus bemutatóadat; éles gyermek- vagy családi adatot nem tartalmaz.

| FILE-ID | Fájl | Felelős modul | Kapcsolat / szerep |
|---|---|---|---|
| `FILE-DEMO-DASHBOARD-001` | `demo/index.html` | `MOD-M1-DEMO-UI` | A böngészőben futó, interaktív magyar demó. Betölti a CSV-t, megjeleníti a csoportokat és gyermekadatlapokat, valamint a műveleti naplót. |
| `FILE-DEMO-DATA-001` | `demo/ovodakom-mintaadatok.csv` | `MOD-M1-DEMO-DATA` | 60 gyermekrekord, csoportonként 20, gyermekenként két fiktív gondviselővel. A dashboard adatforrása. |

## Adatmodell és ellenőrzött mennyiségek

- Katica csoport: 20 gyermek.
- Süni csoport: 20 gyermek.
- Delfin csoport: 20 gyermek.
- Összesen: 60 gyermek és 120 gondviselői rekord.
- CSV-adatsorok száma fejléc nélkül: 60.
- A gyermekek azonosítója csoportonként egyedi.
- Az e-mail-címek `.example` végződésűek.
- A telefonszám mezők `+36-00-000-xxxx` helyőrzők, nem hívható elérhetőségek.

## Működő bemutató-műveletek

- Csoportlista és csoportonkénti gyermeklista megnyitása.
- Gyermek keresése név, csoport vagy azonosító alapján.
- Gyermek adatlapjának megnyitása, két gondviselő adatainak megjelenítése.
- Naptáresemények és mintaüzenetek részleteinek megnyitása.
- Üzenetírási, szerkesztési és jelenléti műveletek demó-visszajelzése.
- A bemutatóban végzett navigációk és kattintások időbélyeges, helyi műveleti naplója.

## Fontos korlátozás

Ez a felület demonstrációs prototípus. A műveleti napló csak a böngészőben él, az űrlapok és gombok nem írnak adatbázisba, nem küldenek e-mailt vagy SMS-t, és nem módosítanak éles gyermekadatot. A CSV nyilvános demóadatként kerül kiszolgálásra, ezért kizárólag fiktív adatokkal használható.

## Függőségi irány

`demo/index.html` → `demo/ovodakom-mintaadatok.csv`

A két fájl együtt alkotja az önálló bemutatóegységet. A backend adatmodellhez később külön, ellenőrzött import- és jogosultsági réteg kapcsolható; a CSV-t nem szabad éles adatbázisnak tekinteni.


## Két külön szerepkörű bemutatófelület

A `demo/index.html` fájl szerepkörváltóval két, egymástól elkülönített nézetet tartalmaz:

- **Intézményvezetői nézet:** intézményi áttekintés, mindhárom csoport, mind a 60 gyermek kereshető listája, gyermekadatlapok és gondviselői adatok, intézményi eseménynaptár, közlemények és műveleti napló.
- **Szülői nézet:** a három fiktív család egyikének kiválasztása után csak a kiválasztott gyermek adatai, a saját gondviselői kapcsolati adatok, a gyermek csoportjának eseményei és a szülőknek szóló mintaüzenetek jelennek meg. Más gyermekek listája és más családok adatai nem jelennek meg ebben a nézetben.

A szülői fiókválasztó három bemutatócsaládot kínál (csoportonként egyet), a CSV első gyermekrekordjának első gondviselőjével. A szerepkörváltó és a családfiók-váltó demonstrációs célú.

**Biztonsági megjegyzés:** ez nem valódi bejelentkezés és nem szerveroldali jogosultságkezelés. A statikus CSV minden látogató számára elérhető, ezért kizárólag fiktív adatokkal publikálható. Éles rendszerben hitelesített felhasználói munkamenet, intézményhez és gyermekhez kötött szerveroldali hozzáférés-ellenőrzés, naplózás és adatvédelmi kontroll szükséges.

## PWA és kibővített bemutatófelület – 2026-12-18

| FILE-ID | Fájl | Modul | Szerep |
|---|---|---|---|
| `FILE-DEMO-PWA-MANIFEST-001` | `demo/manifest.webmanifest` | `MOD-M1-PWA` | Telepíthető PWA neve, kezdőútvonala, megjelenítése és ikonja. |
| `FILE-DEMO-PWA-SW-001` | `demo/sw.js` | `MOD-M1-PWA` | Alkalmazásváz és statikus demóadatok gyorsítótárazása/offline indíthatósága. |
| `FILE-DEMO-PWA-ICON-001` | `demo/icon.svg` | `MOD-M1-PWA` | ÓvodaKom alkalmazásikon. |

A demó mobilnézete alsó, ikon-alapú navigációt, keskeny képernyőn egyoszlopos kártyákat, biztonságos területhez igazodó alsó sávot és mobilra optimalizált űrlapokat használ. A közös PWA felület Android Chrome-ból telepíthető.

A demóban hozzáadott funkciók:
- intézményi és csoportnaptár-esemény rögzítése;
- szülői eseménynaptár csoportszűréssel;
- heti összefoglaló nap- és időbeállításának helyi mentése;
- óvodai sürgős közlemény közzététele, böngésző-értesítés engedélyezett előtérbeli tesztjével;
- SZMK-javaslat és válaszlehetőségek felvitele;
- „Tartózkodom” opció és gyermekazonosítóhoz kötött helyi demó-szavazat.

**Korlátozás:** a demó az adatokat a böngésző `localStorage` tárában tárolja. Nem szinkronizál több telefon között, a szavazási korlátozás nem szerveroldali és nem tekinthető érvényes választási garanciának. Nincs valódi push, SMS/e-mail kézbesítés vagy automatikus heti levélküldés.


## Jogosultsági és kommunikációs demófrissítés – 2026-12-18

A demo/index.html (FILE-ID: FILE-DEMO-PWA-INDEX-001) a következő bemutatófolyamatokat tartalmazza:
- **Óvoda/admin:** háromfokozatú, kizárólag intézményből indítható riasztás; SZMK-kezdeményezési jog kiosztása családi fiókoknak.
- **Óvónő:** csoportonként két elkülönített bemutató fiók. A csoportos üzenetet mindkét óvónő látja; az egy óvónőnek címzett privát üzenetet csak a kiválasztott óvónő látja. Az óvónő válaszolhat a beszélgetésben.
- **Szülő:** a saját családi fiókjához rendelt gyermek ügyében írhat. A címzett lehet a csoport mindkét óvónője vagy egy kiválasztott óvónő. A szülő nem indíthat riasztást.
- **Nagycsaládos bemutató:** egy családi fiókban két, különböző csoportba járó gyermek szerepel. A szavazási űrlap gyermekenként választ szavazót.
- **SZMK:** csak az admin által SZMK-jogosultsággal felruházott családi fiók kezdeményezhet szavazást; minden szülői fiók szavazhat.

A bemutató óvónői fiókjai: Katica (2), Süni (2), Delfin (2). Az üzenetek és jogosultságok helyi böngészőtárban tárolódnak, nem valódi felhasználói fiókokhoz kapcsolódnak.


A PWA service worker cache-verziója a módosított kliens miatt v2-re emelkedett; a régi cache az aktiváláskor törlődik.
