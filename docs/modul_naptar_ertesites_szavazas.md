# ÓvodaKom – éves naptár, értesítések, heti összefoglaló és SZMK-szavazás

FILE-ID: FILE-DOC-CALENDAR-NOTIFY-POLL-001
MOD-ID: MOD-M2-COMMUNICATION
PURPOSE: A naptár-, értesítési, összefoglaló- és gyermekenkénti szavazási funkciók termék- és műszaki követelményei.
DEPENDS_ON: MOD-M0-AUTH, MOD-M0-TENANT, MOD-M0-AUTHZ, MOD-M5-CHILD-FAMILY
USED_BY: MOD-M1-WEB, MOD-M1-ANDROID, MOD-M2-CALENDAR, MOD-M2-NOTIFY, MOD-M3-POLL
ACCESS: fejlesztői specifikáció
DATA-CLASS: gyermekhez és családhoz kapcsolódó személyes adatok – éles környezetben védendő

Dátum: 2026-12-18
Repository: zsopro/Ovoda
Aktív fejlesztési ág: te_test_com

## 1. Termékdöntés: közös mobil- és webes alkalmazás

Elsőként egy reszponzív, telepíthető Progressive Web App (PWA) készüljön. Ugyanazt a felületet használja az intézményvezető, az óvodapedagógus és a szülő asztali böngészőben, Android Chrome-ban és később natív Android-kliensben. Minden kliens ugyanazt a hitelesített backend API-t használja; külön adatforrás vagy külön üzleti logika nem készül.

A PWA Androidon a böngésző „Telepítés / Hozzáadás a kezdőképernyőhöz” műveletével alkalmazásszerűen indítható. Ez nem Play Áruházból telepített APK és nem natív Android-alkalmazás. A natív csomag később készíthető, ha olyan képesség indokolja, amelyet a PWA nem biztosít megfelelően.

## 2. Éves óvodai és csoportnaptár

### Óvodai adminisztrátor / intézményvezető
- Teljes nevelési év és naptári év kezelése.
- Intézményi esemény létrehozása, szerkesztése, visszavonása és archiválása.
- Esemény célzása az egész intézményre vagy egy/több konkrét csoportra.
- Dátum, kezdés/befejezés, helyszín, leírás, felelős, résztvevők és mellékletek.
- „Mit hozzanak magukkal?” és „Mire kell előre felkészülni?” külön mező.
- Ismétlődő események és kivételnapok kezelése; egyetlen esemény módosítása ne írja át automatikusan a teljes sorozatot.
- Eseményváltozásról automatikus értesítés az érintett családoknak.
- Korábbi nevelési év másolása új évbe, dátumok és szünnapok felülvizsgálatával.

### Szülő
- Láthatja az intézményi eseményeket és a saját gyermekei csoportjának eseményeit.
- Más csoport gyermekeihez kapcsolódó adatot vagy belső megjegyzést nem láthat.
- Az esemény részleteiben jól elkülönítve jelenjen meg a dátum, idő, helyszín, teendő és a szükséges felszerelés.
- Az esemény hozzáadható legyen a telefon saját naptárához (ICS export / későbbi naptár-integráció).

## 3. Heti összefoglaló

Alapértelmezett beállítás: vasárnap 17:00. A szülő ezt saját maga módosíthatja; javasolt napok: péntek, szombat, vasárnap vagy hétfő, választható időponttal. A pénteki küldés különösen hasznos a következő hétfői beszerzések miatt.

Az összefoglaló tartalma:
- következő hét eseményei időrendben;
- eseményenként csoport, időpont, helyszín;
- szükséges tárgyak, ruházat, befizetés vagy előkészület;
- módosult vagy elmaradt programok;
- közelgő határidők és nyitott szülői szavazások.

Küldési csatornák: alkalmazáson belüli értesítés és push; opcionálisan e-mail. A kiküldést szerveroldali ütemező végezze, ne a szülő telefonja, mert a telefon kikapcsolt állapotában is el kell készülnie. A szülői beállítás a küldési napot és időt tárolja időzónával együtt (Europe/Budapest). Küldési napló és sikertelen kézbesítés újrapróbálása szükséges.

## 4. Sürgős óvodai riasztás

A normál közlemény és a sürgős riasztás külön kezelendő.

Sürgősségi folyamat:
1. Jogosult óvodai dolgozó kiválasztja a célcsoportot (egy csoport / több csoport / teljes intézmény).
2. Kiválasztja a riasztás kategóriáját és megírja a rövid, egyértelmű szöveget.
3. A rendszer azonnal küld push értesítést, és rögzíti a kézbesítési állapotokat.
4. A szülő „Megértettem” visszajelzéssel nyugtázhatja; a nyugtázás gyermekenként és családonként követhető.
5. A meg nem nyitott / nem nyugtázott riasztásnál beállítható emlékeztető és alternatív csatorna (e-mail/SMS).
6. A riasztás lezárása után az esemény auditnaplóba kerül.

Javasolt riasztási kategóriák:
- azonnali intézkedést igényel;
- sürgős tájékoztatás;
- programváltozás / rendkívüli zárás;
- általános közlemény (nem sürgős).

Hang és rezgés:
- Androidon külön értesítési csatorna és a felhasználó által választható hangprofil készülhet.
- A sürgős hangos értesítést a felhasználónak előzetesen engedélyeznie kell.
- A web/PWA és Android értesítési hangja az operációs rendszer, böngésző, eszközbeállítások és engedélyek korlátai között működik. Némítás, Ne zavarjanak, akkumulátorkímélés vagy letiltott engedély nem kerülhető meg.
- Kritikus, életveszélyes helyzetben az alkalmazás nem helyettesíti a 112-t, a telefonhívást vagy az óvoda hivatalos vészhelyzeti eljárását.
- Ne legyen korlátlan „sziréna”: riasztás csak jogosult szerepkörnek, auditálva, kategóriával, célcsoporttal és visszaélés elleni korláttal.

## 5. SZMK ötletbevitel és szavazás

### Ötletbevitel
- A szülői munkaközösség tagjai ötletet/javaslatot rögzíthetnek a szülői felületen.
- Minden javaslat tartalmaz címet, részletes leírást, témakört, érintett csoportot/intézményt és opcionális határidőt.
- Az ötlet először „beküldve” állapotú; SZMK-felelős vagy jogosult adminisztrátor ellenőrzi és dönt a közzétételről.
- A jóváhagyott ötletből szavazás készíthető; a javaslat nem válik automatikusan kötelező érvényű döntéssé.

### Szavazás
- Választható opciók, szavazási kezdés és zárás, érintett intézmény/csoport, rövid indoklás.
- Kötelező választási lehetőség: „Tartózkodom”.
- Egy gyermek egy szavazatot adhat le egy adott szavazásban.
- Két gondviselő ugyanahhoz a gyermekhez nem adhat le két külön szavazatot.
- Ha egy családnak két óvodás gyermeke van, a család mindkét gyermek nevében külön-külön szavazhat, amennyiben mindkettő érintett a szavazásban.
- A szavazatot a gyermek jogosultsági kapcsolata alapján kell azonosítani, nem a szülői fiók alapján.
- A szavazat leadása után a szülő lássa, hogy az adott gyermek szavazott; újabb szavazatot ne tudjon leadni.
- A tartózkodás beleszámít a részvételbe, de egyik érdemi válaszlehetőség támogatottságát sem növeli.
- A lezárás után eredmény és részvételi arány jeleníthető meg a jogosultaknak.

### Kötelező backend-integritás
- Adatbázis egyedi kulcs: UNIQUE(poll_id, child_id).
- A szavazatot tranzakcióban kell rögzíteni; párhuzamos két kérés sem hozhat létre két szavazatot.
- A backend minden szavazásnál ellenőrzi: a bejelentkezett felhasználó aktív gondviselő-e az adott gyermeknél, a gyermek részt vehet-e a szavazásban, és a szavazás nyitva van-e.
- A frontend oldali tiltás önmagában nem biztonsági kontroll.
- A szavazás adatmodelljében a gyermek legyen a szavazati egység; a gondviselő csak meghatalmazott leadó.
- Módosítás/visszavonás szabályát a szavazás megnyitása előtt egyértelműen rögzíteni kell. Alapértelmezésben a leadott szavazat nem módosítható.

## 6. Gyermekek, csoportok és szülői kapcsolatok

- Az óvoda jogosult dolgozója hozza létre az intézményt, csoportokat és gyermekprofilokat.
- A szülő saját e-mail-címét és telefonszámát adja meg.
- Az e-mail-címet és telefonszámot külön ellenőrző kóddal kell validálni.
- A szülő nem kereshet és nem kapcsolhat önállóan tetszőleges gyermekprofilt magához.
- A gondviselő–gyermek kapcsolatot az óvoda által küldött egyszer használatos meghívó/jóváhagyási folyamat köti össze.
- A gyermeknek több gondviselője lehet; a gondviselőnek több, akár különböző csoportba járó gyermeke lehet.
- Intézmény- és csoporthatárok szerveroldalon érvényesülnek.

## 7. Adatvédelem és biztonság

A demóban kizárólag fiktív adatok szerepelhetnek. Élesítés előtt szükséges az adatkezelési célok és jogalapok, adatkezelői/adatfeldolgozói szerepek, megőrzési idők, hozzáférési szabályok, incidenskezelés, naplózás, mentés, titkosítás és adatvédelmi tájékoztatók felülvizsgálata. Gyermekadatokhoz csak a szükséges mértékű hozzáférés adható.

## 8. Megvalósítási sorrend

1. **M1-PWA-UI:** modern mobilnavigáció, telepíthető PWA keret, közös webes/Androidos felület.
2. **M0-AUTH/AUTHZ:** valódi fiók, e-mail/telefon ellenőrzés, intézményi és gyermekkapcsolati jogosultság.
3. **M5-GROUP-CHILD-FAMILY:** csoport-, gyermek- és gondviselői adatmodell, meghívási folyamat.
4. **M2-CALENDAR:** éves intézményi és csoportnaptár, eseménykezelés és módosítások.
5. **M2-NOTIFY:** push, kézbesítési napló, nyugtázás, sürgős riasztási folyamat, tartalék csatorna.
6. **M2-DIGEST:** szerveroldali ütemezés és szülőnkénti heti összefoglaló.
7. **M3-SZMK-POLL:** ötletmoderáció, szavazás, tartózkodás és adatbázis-szintű gyermekenkénti egyszeri szavazat.
8. **QA/SECURITY:** több eszközös, csoportközi, jogosultsági, párhuzamos szavazási és értesítési tesztek.

## 9. A jelenlegi demó korlátai

A `demo/index.html` bemutató helyi böngészőtárban tárolja a teszt eseményeket, beállításokat, üzeneteket és szavazatokat. Ez eszközönkénti demonstráció; nem közös adatbázis, nem hitelesített hozzáférés, és nem garantálható vele a családok közötti egyszeri szavazat. A heti összefoglaló időzítése jelenleg csak beállításként menthető, automatikus küldést nem végez. A böngésző Notification API előtérben megjelenő helyi értesítést tud tesztelni, szerveres push-t és háttérben garantált riasztást nem.

Ezek a funkciók csak a fenti backend-, adatbázis-, hitelesítési és kézbesítési lépések után tekinthetők élesnek.


## 10. Jogosultsági és kommunikációs pontosítás – 2026-12-18

### Irányított riasztás
- A háromfokozatú riasztást kizárólag intézményi, erre jogosított dolgozó indíthatja a szülők felé.
- A fokozatok: 1. tájékoztatás, 2. fontos, 3. azonnali intézkedés.
- A szülői kliensben nincs riasztásindítási lehetőség. A szülő csak üzenetet küldhet az óvodának.
- A riasztás célja lehet az egész intézmény vagy egy kijelölt csoport.

### Szülő–óvónő üzenetküldés
- A szülő csak olyan gyermek ügyében írhat, aki a saját családi fiókjához tartozik.
- A címzett alapértelmezésben a gyermek csoportjának mindkét kijelölt óvónője.
- Alternatív címzés: egy konkrét csoportos óvónő privát beszélgetése.
- A csoportos üzenetet kizárólag a gyermek csoportjához rendelt óvónők láthatják.
- A privát üzenetet kizárólag a kiválasztott óvónő és a családhoz rendelt szülői fiók láthatja.
- A demóban óvónői szerepkör-váltó és csoporthoz rendelt óvónői fiókok segítik a jogosultsági út kipróbálását; az óvónő válaszolhat, a szülő pedig ugyanabban a beszélgetésben láthatja a választ.
- Backendben az üzenetszál hozzáférését szerveroldali résztvevői lista és csoporttagság alapján kell ellenőrizni. A privát beszélgetés tartalmát az intézményi adminisztrátor sem kapja meg automatikusan; külön, naplózott kivételjog szükséges.

### Többgyermekes család
- Egy gondviselői fiókhoz több gyermek kapcsolható, akár eltérő csoportokból.
- A szülői naptár, üzenetküldés és szavazási folyamat a kiválasztott család gyermekei között választhat.
- A szavazat továbbra is gyermekhez kötött, nem szülői fiókhoz. Két különböző gyermek két külön szavazatot adhat le ugyanabban a szavazásban; ugyanazon gyermek két gondviselője együtt is csak egy szavazatot adhat le.

### SZMK kezdeményezési jog
- Szavazást csak SZMK-kezdeményezési jogosultsággal rendelkező szülő hozhat létre.
- Minden szülői fiók – SZMK-jogosultságtól függetlenül – részt vehet a nyitott szavazásokban a család gyermekei nevében.
- Az intézményi adminisztráció kezeli az SZMK-jogosultság kiosztását és visszavonását.
- A jogosultságot éles rendszerben felhasználó–intézmény tagsághoz kell kötni és minden létrehozási API-kérésnél ellenőrizni kell.

### Demóban kipróbálható
- Szerepkörök: óvoda/admin, óvónő, szülő.
- Óvónői fiókok: csoportonként két külön bemutató óvónő.
- Csoportos és privát szülői üzenet, valamint óvónői válasz.
- Nagycsaládos bemutató két, különböző csoportba járó gyermekkel.
- SZMK-jogosultság adminisztrátori ki- és bekapcsolása, kezdeményezési gomb csak jogosult családi fióknál.

A demó továbbra is kizárólag helyi böngészőtárat használ. A szerepkörváltó nem hitelesítés; a csoport- és privát üzenetek tényleges titkosságát, valamint az SZMK-jogosultságot éles környezetben csak szerveroldali hitelesítés, jogosultság-ellenőrzés és adatbázis biztosítja.
