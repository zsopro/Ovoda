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
