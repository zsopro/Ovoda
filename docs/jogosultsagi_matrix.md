# ÓvodaKom – kezdeti jogosultsági mátrix

## Alapelvek
- Alapértelmezés: tiltás (default deny).
- A jogosultságot minden kérésnél a backend ellenőrzi.
- Az intézményi adatok tenant-azonosítóval elkülönítettek.
- A kliensoldali menü elrejtése önmagában nem jogosultságvédelem.
- A platformadminisztrátor technikai szerepe nem jelent automatikus jogosultságot a privát üzenetek vagy gyermekadatok tartalmi megtekintésére.
- Minden emelt jogosultság és adminisztratív változtatás naplózandó.

## Szerepkörök
| Szerepkör | Hatókör | Alapjogosultság |
|---|---|---|
| Platformadmin | Platform | Intézmények technikai kezelése; személyes tartalomhoz nincs alapértelmezett hozzáférés |
| Óvodavezető | Saját óvoda | Intézményi beállítások, csoportok, dolgozói jogosultságok |
| Óvodai dolgozó | Kijelölt óvoda/csoport | Saját feladatköréhez szükséges csoportadatok |
| Szülő/gondviselő | Saját gyermekkapcsolatok | Saját gyermek alapadatai és számára célzott tartalmak |
| SZMK-tag | Kijelölt SZMK-kör | SZMK-bejegyzések és szavazások kezelése a kijelölt szabályok szerint |

## Kezdeti hozzáférési szabályok
| Erőforrás | Platformadmin | Vezető | Dolgozó | Szülő | SZMK |
|---|---|---|---|---|---|
| Intézményi konfiguráció | Technikai | Saját intézmény | Nincs | Nincs | Nincs |
| Csoportlista | Technikai metaadat | Saját intézmény | Kijelölt csoportok | Saját gyermek csoportja | Csak saját SZMK-körhöz szükséges |
| Gyermek neve és életkora | Nincs automatikus tartalmi hozzáférés | Saját intézmény, feladat szerint | Kijelölt csoport | Saját gyermek | Nincs |
| Szülő elérhetősége | Nincs automatikus tartalmi hozzáférés | Szükséges feladat szerint | Csak ha a feladat indokolja | Saját fiók adatai | Nincs |
| Privát üzenet | Nincs | Nem automatikus; csak dokumentált, jogszerű adminisztratív szükség esetén | Saját kommunikáció | Saját beszélgetés | SZMK-felület saját tartalma |
| Naptár | Technikai metaadat | Saját intézmény | Kijelölt intézmény/csoport | Saját intézmény és csoport releváns eseményei | SZMK-események |
| Szavazás | Technikai | Saját intézmény szabályai szerint | Kijelölt körben | Jogosult szavazások | SZMK-szavazások |
| Jogosultságmódosítás | Platformszintű technikai művelet | Saját intézmény dolgozói és csoportjai | Nincs | Nincs | Nincs |

## Többgyermekes családok
- Egy fiók több gyermekhez kapcsolódhat.
- A gyermekek különböző óvodákhoz és csoportokhoz tartozhatnak.
- A hozzáférést gyermekenként és intézményenként külön kell ellenőrizni.
- Egy szülő csak az általa igazoltan összekapcsolt gyermekek adatait láthatja.
- Mindkét jogosult gondviselő kaphatja a gyermekhez kapcsolódó releváns értesítéseket.
- Az egyik szülő privát fiókadatai nem válnak automatikusan láthatóvá a másik számára.

## Kötelező negatív tesztek
1. A szülő nem kérhet le másik gyermek rekordját azonosító cseréjével.
2. A szülő nem férhet hozzá másik csoport adataihoz.
3. Egy óvoda dolgozója nem férhet hozzá másik óvoda adataihoz.
4. A dolgozó nem módosíthatja saját szerepkörét.
5. A SZMK-szerepkör nem ad általános hozzáférést gyermekadatokhoz.
6. A platformadminisztrátor nem kap automatikus tartalmi hozzáférést.
7. A visszavont tagság vagy jogosultság azonnal érvényesüljön.

## Nyitott döntések
- A szülői jogosultságok igazolásának pontos folyamata.
- Két gondviselő közötti jogosultsági eltérések és vitás esetek kezelése.
- SZMK-felület pontos láthatósága és az óvodai dolgozóktól való elkülönítése.
- Üzenetek megőrzési ideje és törlési folyamata.
