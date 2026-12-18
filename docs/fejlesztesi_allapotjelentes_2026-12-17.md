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

## Kiegészítő fejlesztési állapot – 2026-12-18

### Implementált bemutatófelület a `te_test_com` ágon
- A korábbi egyszerű mobil vízszintes menü helyett mobilon rögzített, ikon-alapú alsó navigáció készült; az asztali oldalsó navigáció megmaradt.
- A felület reszponzív kártyákat, mobilra igazított űrlapokat és Android PWA manifestet kapott.
- Service worker és SVG alkalmazásikon került a `demo/` mappába.
- A demóban intézményi/csoportos esemény rögzíthető, a szülő a saját csoportja programjait látja.
- A heti összefoglaló napja és időpontja állítható és helyben menthető.
- Az óvodai sürgős értesítés demója közzétehető; engedélyezett böngészőben előtérbeli helyi értesítés tesztelhető.
- SZMK-javaslat és szavazás hozható létre, a „Tartózkodom” válasz választható, és a demó egy gyermekazonosítóhoz legfeljebb egy helyi szavazatot rögzít.
- A kapcsolódó műszaki és termékkövetelmény külön specifikációba került.

### Ellenőrzési korlátok és hátralévő élesítési feladatok
- A JavaScript szintaktikai ellenőrzése sikeres.
- A GitHub fájlok mentése megtörtént; Android eszközön történő telepítési és működési tesztet még nem igazoltunk.
- A demó adatai a böngésző helyi tárában vannak; nincs több eszköz közötti szinkron.
- A heti összefoglaló beállítása nem küld automatikusan e-mailt/push-t; szerveres ütemező szükséges.
- A sürgős értesítés nem valódi háttérben küldött push és nem garantált hangos riasztás.
- A szavazás helyi demókorlátozása nem biztonsági garancia; éles rendszerhez adatbázis UNIQUE(poll_id, child_id), tranzakció és gondviselői jogosultság-ellenőrzés szükséges.
- Nincs natív Android APK és Play Áruház-csomag; a mostani Android cél a telepíthető PWA.
- A korábbi Laravel CI/migrációs hiba javítása és zöld CI-futása továbbra is külön blokkoló feladat.

Részletes követelmények: `docs/modul_naptar_ertesites_szavazas.md`. A bemutató fájljai és helyi tárolási korlátai: `demo/FAJLTÉRKÉP.md`.


## Kiegészítő fejlesztés – 2026-12-18 (szülői üzenetirányok és SZMK)

### Demóban implementált
- A riasztásküldés óvodai/admin szerepkörre korlátozott, három választható fokozattal.
- A szülői felületből eltávolítottuk a riasztásindítás lehetőségét; a szülő üzenetet küldhet az óvodának.
- Csoportos üzenet esetén a csoport két bemutató óvónője látja a beérkezett üzenetet.
- Privát üzenet esetén csak a kiválasztott csoportos óvónő bemutató postaládájában jelenik meg.
- Az óvónő és a szülő is válaszolhat ugyanabban a beszélgetésben. A privát üzenetszál csak a kijelölt óvónő és az érintett család számára látható a demó szerepkör-szűrésében.
- A nagycsaládos bemutató egy családi fiókhoz két különböző csoportba járó gyermeket kapcsol.
- Szavazás kezdeményezése csak SZMK-jogosultságú szülői fiókból lehetséges; a jogosultságot az admin demófelületén állíthatja.
- A többgyermekes család gyermekei külön-külön szavazhatnak, de gyermekenként továbbra is egy szavazat rögzíthető.

### Ellenőrzés és korlátozások
- A frissített JavaScript szintaktikai ellenőrzése sikeres.
- A teljes böngészős, több szerepkörös interakciós és Android-eszközteszt még hátravan.
- A demó minden adatot helyi böngészőtárban tárol; a szerepkörváltó nem valódi hitelesítés.
- A csoportos/privát üzenetek adatvédelmi elkülönítését és az SZMK-jogosultságot élesben backend API policy-knek kell kikényszeríteniük.
- A riasztási fokozat UI-ja nem jelent valódi push-kézbesítést vagy garantált hangos riasztást.
- A backend migrációs/CI állapotát ez a demófejlesztés nem változtatja meg; a CI zöld állapota továbbra sincs igazolva.


### Utóellenőrzés – 2026-12-18
- A véglegesített demo/index.html JavaScript-részének szintaktikai ellenőrzése sikeres.
- Ellenőriztük az HTML ID-k egyediségét: duplikált azonosító nincs.
- Statikus ellenőrzés igazolta a szülői riasztásindítás tiltását, az óvónői csoportszűrést, a privát címzett ellenőrzését, a kétirányú válaszkezelőket, a gyermekazonosítós szavazatot, az SZMK-kezdeményezési korlátozást és az admin panelek szerepkör szerinti rejtését.
- A PWA service worker cache-neve v2-re emelkedett, hogy a korábban telepített demó új statikus felületet töltsön be.
- A teljes böngészős és Android-eszközös interakciós teszt továbbra sincs lefuttatva.


### CI-hiba gyökérok és javítás – 2026-12-18
- A 50261836359 futás naplójában a migráció előtt a Laravel ezt jelezte: a bootstrap/cache könyvtárnak léteznie és írhatónak kell lennie.
- A hiba nem SQL- vagy migrációs sémahiba volt. A CI workflow új, előkészítő lépést kapott, amely létrehozza a bootstrap/cache és a szükséges storage könyvtárakat, majd beállítja az írható jogosultságokat.
- A javított workflow újrafutása a 7224f39da9f94e7ee2c650da72c006a75dfa6d19 commiton elindult; végleges siker még nincs igazolva.
- A GitHub Pages build a demo-felületet tartalmazó def16b82f89ef919766573d4c7692c30a1e1860a commiton sikeres lett. A legutolsó workflow-javító commit Pages-futása még folyamatban van.


### PHPUnit parancs javítása – 2026-12-18
- A cache-könyvtár javítása után a migráció már sikeres volt, a CI a tesztfuttatásnál állt meg.
- A log szerint az artisan test parancs nincs regisztrálva ebben a Laravel-projektkonfigurációban.
- A composer.json test scriptje most közvetlenül a telepített PHPUnit binárist indítja: @php vendor/bin/phpunit.
- A friss CI-futás eredménye még várakozik; a tesztcsomag zöld állapotát csak a futás lezárása után lehet kijelenteni.


### CI végső ellenőrzés – 2026-12-18
- A Composer tesztparancs közvetlen PHPUnit-futtatásra váltott, a Mockery tesztfüggőség bekerült a fejlesztői függőségek közé.
- A 50262244733 számú CI-futás a 1e255d972498b240fb22af62f9c928f89be2f4f1 commiton sikeres: Composer-validálás, függőségtelepítés, SQLite-előkészítés, migráció és PHPUnit tesztek mind zöldek.
- A legutóbbi Pages build ugyanazon a commiton a lekérdezés pillanatában még folyamatban volt.


### Végleges CI és Pages státusz – 2026-12-18
- A véglegesített 8b6ac12e2330d9484efd208097dc759c5f9f246b commiton az ÓvodaKom CI sikeres: Composer, függőségtelepítés, Laravel migráció és PHPUnit tesztek mind sikeresen lefutottak.
- Ugyanezen a commiton a GitHub Pages build és deployment is sikeres.
- A demó publikált címe: https://zsopro.github.io/Ovoda/demo/
