# ÓvodaKom – kezdőoldal és navigációs koncepció

**Státusz:** UX-koncepció / nem kész, működő felület  
**Célág:** `te_test_com`  
**Adat:** kizárólag fiktív tesztadatok

## Mellékelt képernyőtervek

- [Kezdőoldal – áttekintő képernyő (SVG)](../assets/ui/kezdooldal-attekintes.svg)
- [Oldalak közötti navigáció (SVG)](../assets/ui/navigacios-terkep.svg)

Az SVG-k böngészőben közvetlenül megnyithatók, és vektorgrafikaként nagyíthatók. A kezdőoldal minta szülői nézetet szemléltet; a vezetői és óvónői kezdőoldal tartalma a szerepkör alapján eltér.

## 1. Fő navigáció

1. **Áttekintés** – személyre szabott kezdőoldal, közelgő programok és fontos közlemények.
2. **Üzenetek** – intézményi és csoportkommunikáció, jogosultság szerint.
3. **Éves naptár** – teljes nevelési év, intézményi és csoportszintű események.
4. **Gyermekek / család** – csak a felhasználóhoz rendelt gyermekek és szükséges alapadatok.
5. **Digitális beiratkozás** – külön jogosultságú jelentkezési folyamat; a valódi adatok kezelése csak megfelelőségi ellenőrzés után.
6. **Szavazások / SZMK** – célzott szavazások és feladatok.
7. **Dokumentumtár** – csak az adott felhasználónak hozzáférhető dokumentumok.

## 2. Navigációs útvonal

**Belépés → jogosultság-ellenőrzés → szerepkör szerinti kezdőoldal → kiválasztott modul → részletező oldal.**

A menüpontok megjelenítése kényelmi funkció; a valódi hozzáférést minden kérésnél a backend ellenőrzi. A kliensoldali elrejtés önmagában nem jogosultságvédelem.

## 3. Kezdőoldalak szerepkörönként

- **Szülő:** saját gyermek(ek)hez kapcsolódó események, közlemények, üzenetek és teendők.
- **Óvónő:** kijelölt csoportok programjai, közleményei és csoportfeladatai.
- **Óvodavezető:** saját intézmény áttekintése, csoportok, dolgozók, éves programterv és intézményi beállítások.
- **Platformadminisztrátor:** rendszerállapot és technikai üzemeltetés; nem kap automatikus tartalmi hozzáférést a gyermek- és szülői adatokhoz.

## 4. Fontos navigációs és adatvédelmi szabályok

- Intézmények között nincs átjárás jogosultság nélkül.
- A szülő kizárólag a hozzá rendelt gyermek(ek) adatait láthatja.
- Az óvónő csak a kijelölt csoportokat érheti el.
- A szülők egymás privát elérhetőségeit nem látják automatikusan.
- Közvetlen URL megnyitásakor is kötelező a szerveroldali jogosultság-ellenőrzés.
- A képernyőtervekben szereplő nevek, események és számlálók szemléltető, fiktív adatok.

## 5. Következő UI-fejlesztési lépések

1. Reszponzív webes váz és mobilnézet kialakítása.
2. Szerepkörönkénti kezdőoldal-variánsok.
3. Navigációs útvonalak és visszalépési viselkedés.
4. Betöltési, üres, hiba- és jogosultságmegtagadási állapotok.
5. A navigáció és a jogosultsági motor összekötése.
6. Automatizált tesztek: tiltott oldal közvetlen URL-lel sem érhető el.

> Ez a dokumentum termék- és felületkoncepció. Nem állítja, hogy a felsorolt képernyők már implementálva vannak.
