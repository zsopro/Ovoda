# Fájlazonosítási és kapcsolati szabvány

FILE-ID: FILE-DOC-METADATA-STANDARD-001
MOD-ID: MOD-M0-CORE
PURPOSE: Egységes szabály a fájlok tulajdonosának, függőségeinek és felhasználóinak követésére.
DEPENDS_ON: MOD-M0-CORE
USED_BY: minden fejlesztési modul
ACCESS: fejlesztői dokumentáció
DATA-CLASS: none

## Kötelező mezők minden új forrásfájlhoz

- **FILE-ID:** egyedi, stabil azonosító. Átnevezéskor sem változik, törölt azonosító nem használható fel újra.
- **MOD-ID:** az a modul, amelyhez a fájl elsődlegesen tartozik. Egy fájlnak egy elsődleges tulajdonos modulja van; közös infrastruktúránál a CORE modul használható.
- **PURPOSE:** egyértelműen leírja, miért létezik a fájl.
- **DEPENDS_ON:** a közvetlenül használt fájlok FILE-ID-jei és/vagy szükséges modulok MOD-ID-jei.
- **USED_BY:** azok a fájlok vagy modulok, amelyek ezt a fájlt közvetlenül használják.
- **ACCESS:** hozzáférési hatókör, például public-read, authenticated, backend-internal, test-only vagy CI-only.
- **DATA-CLASS:** none, synthetic-only, synthetic-personal vagy később külön jóváhagyott adatbesorolás.

## Hová kerüljön a metaadat?

- PHP: a fájl eleji dokumentációs blokkba, a namespace elé.
- YAML, .env, .gitignore: a fájl eleji kommentblokkba.
- SVG/XML: XML-kommentbe a gyökérelem elé.
- Markdown: a dokumentum eleji metaadatblokkba.
- JSON (például composer.json): mivel a JSON nem enged kommentet, a metaadatot a JSON `extra.ovodakom` mezőjében és a központi nyilvántartásban kell tárolni.
- Olyan formátum, amely nem támogat kommentet vagy metaadatmezőt: a központi fájl-nyilvántartás a hiteles forrás.

## Kapcsolati szabályok

1. A DEPENDS_ON csak közvetlen függőségeket soroljon fel, ne a teljes függőségi láncot.
2. A USED_BY a közvetlen fogyasztókat mutassa; a központi térkép ezekből építi fel a teljes képet.
3. Új fájl létrehozásakor az azonosítót és a kapcsolatokat ugyanabban a módosítási körben kell felvenni a nyilvántartásba és a fájltérképbe.
4. Fájl átnevezésekor vagy törlésekor minden hivatkozást frissíteni kell.
5. Minden fejlesztési csomag végén frissítendő a fájl- és modulnyilvántartás, a fájltérkép, a függőségi térkép és az állapotjelentés.
6. A kapcsolatokat a tényleges kódfelhasználás alapján kell rögzíteni; feltételezett jövőbeli kapcsolatot külön TERVD jelöléssel kell megadni.

## Ellenőrzési szabály

A CI későbbi bővítése ellenőrzi az azonosítók egyediségét, a hivatkozott FILE-ID/MOD-ID létezését és a fájlfejlécek meglétét. A jelenlegi CI a Laravel bootot, migrációt és teszteket futtatja; a metaadat-validátor külön következő fejlesztési feladat.
