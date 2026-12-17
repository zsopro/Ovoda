# ÓvodaKom – fejlesztési állapotjelentés

FILE-ID: FILE-DOC-STATUS-001
MOD-ID: MOD-M0-CORE
PURPOSE: A ténylegesen implementált, ellenőrzött és hátralévő munkák elkülönítése.
DEPENDS_ON: CI futások, fájl- és modulnyilvántartás
USED_BY: projektgazda és fejlesztők
ACCESS: fejlesztői dokumentáció
DATA-CLASS: none

Dátum: 2026-12-17 | Repository: zsopro/Ovoda | Ág: te_test_com

## Elkészült ebben a fejlesztési körben
- TenantContext: kéréshez kötött scoped szolgáltatás az intézmény és a tagsági szerepkör tárolására.
- ResolveTenantContext middleware: csak hitelesített felhasználót enged tovább; aktív tagságot ellenőriz.
- X-Institution-Id csak választási kérés, tagság nélkül nem ad hozzáférést.
- Egy aktív tagságnál automatikus választás; többnél explicit választás; hiányában 409.
- Idegen/inaktív tagság vagy inaktív intézmény esetén 403.
- Middleware alias regisztrálva tenant néven.
- Laravel session guard és Eloquent user provider konfigurálva.
- SQLite tesztkapcsolat és hét tenant middleware teszteset forrása elkészült.
- GitHub Actions CI workflow létrehozva a `te_test_com` ágon: Composer validálás/telepítés, SQLite adatbázis előkészítés, migráció és PHPUnit.
- Fájlazonosítási szabvány létrehozva; a composer.json, .gitignore, SVG-tervek és README metaadatot kapott.
- A központi fájl- és modulnyilvántartás, fájltérkép és függőségi térkép frissítve.

- Első működő webes kiadás szakaszterve elkészült és a fájlazonosító-nyilvántartásba bekerült.

## Elkészült webes bemutató
- A repository gyökerében létrejött az `index.html` reszponzív, önálló HTML/CSS/JavaScript bemutatóoldal.
- Tartalmaz mobilmenüt, bemutatkozó részt, funkció- és moduláttekintést, adatvédelmi tájékoztatást és GitHub-hivatkozást.
- A felület kizárólag bemutató; nem végez valódi bejelentkezést és nem kezel személyes adatot.
- A README, a fájltérkép és a központi nyilvántartás frissült.
- A GitHub Pages build és deploy workflow sikeresen lefutott a `te_test_com` ág `e34135794cdaf1bb7bd4269d2dff04b009ff0af2` commitján. A közzétételi cím: https://zsopro.github.io/Ovoda/ .

## Újonnan rögzített termékterjedelem
- A teljes M7-es célverzió része a felhasználói profilok, gyermekprofilok és családi/gondviselői kapcsolatok kezelése (M5).
- A gyermekek fizikai óvodai érkeztetése/beléptetése és jelenléti rendszere nem része ennek a terjedelemnek.
- A részletes szakaszterv és az azonosítók a központi nyilvántartásba bekerültek.

## Még nincs igazolva
- A GitHub Actions workflow tényleges futása és zöld eredménye.
- Composer függőségek telepítése, Laravel boot, migrációk és PHPUnit tesztek sikeres futása.
- Bejelentkezési/kijelentkezési folyamat és felület.
- Teljes szerepkör-, csoport-, gyermek- és erőforrás-szintű jogosultsági motor.
- Fiktív A/B intézmény seed és teljes cross-tenant integrációs teszt.
- Fájlmetaadatok automatikus CI-validátora.
- Frontend.

A statikus bemutatóoldal GitHub Pages-en publikálva van. A Laravel backend ettől különálló: a CI migrációs lépése jelenleg hibával leáll, ezért a backend és az adatbázis-funkciók még nem tekinthetők működőnek vagy éles használatra késznek.

## Következő lépések
1. GitHub Actions első futásának ellenőrzése; hibák javítása a `te_test_com` ágon.
2. FILE-ID/MOD-ID metaadat-ellenőrző hozzáadása a CI-hez.
3. Hitelesítési folyamat befejezése.
4. Teljes jogosultsági motor és A/B intézményes negatív tesztek.
5. M1 webes váz a részletes ütemterv szerint; utána M2 fiók/e-mail/tagság, M3 kommunikáció és M4 éves naptár.

A módosítások kizárólag a `te_test_com` ágra kerülnek; a `main` ágat nem módosítottuk.
