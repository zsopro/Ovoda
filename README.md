# ÓvodaKom

<!-- FILE-ID: FILE-DOC-README-001 | MODULE: MOD-M0-CORE | PURPOSE: Repository entry point and documentation index | DEPENDS_ON: project documentation | USED_BY: developers and contributors | ACCESS: public-read | DATA-CLASS: none -->

Több óvodát kiszolgáló, moduláris digitális kommunikációs és intézményi platform.

**Nyilvános bemutatóoldal:** [ÓvodaKom weboldal](https://zsopro.github.io/Ovoda/).  
**Interaktív, mobilra optimalizált PWA-demó:** [ÓvodaKom alkalmazásbemutató](https://zsopro.github.io/Ovoda/demo/) – Android Chrome-ban telepíthető PWA-váz, fiktív adatokkal.

A bemutató kezdőoldal forrása a repository gyökerében található `index.html`; statikus HTML/CSS/JavaScript, bejelentkezést és éles adatkezelést nem végez.

**Aktív fejlesztési ág:** `te_test_com`  
**Első fejlesztési cél:** fiktív adatokkal működő prototípus és jogosultsági alapok.

## Dokumentáció
- [Projektleírás](docs/projektleiras.md)
- [Fájltérkép](docs/fajlterkep.md)
- [További fejlesztési terv](docs/tovabbi_fejlesztesek.md)
- [Jogosultsági mátrix](docs/jogosultsagi_matrix.md)
- [Kezdőoldal és navigációs koncepció](docs/kezdooldal_es_navigacio.md)
- [Fejlesztési állapotjelentés – 2026-12-17](docs/fejlesztesi_allapotjelentes_2026-12-17.md)
- [Modul- és fájlazonosítási nyilvántartás](docs/modul_es_fajl_nyilvantartas.md)
- [Modulfüggőségi térkép](docs/modul_fuggosegi_terkep.md)
- [Fájlazonosítási és kapcsolati szabvány](docs/file_azonosito_es_kapcsolati_szabvany.md)
- [Első működő weboldal – szakaszokra bontott fejlesztési terv](docs/elso_mukodo_weboldal_fejlesztesi_terv.md)
- [Éves naptár, értesítések, heti összefoglaló és SZMK-szavazás specifikációja](docs/modul_naptar_ertesites_szavazas.md)
- [Interaktív PWA-demó fájltérképe](demo/FAJLTÉRKÉP.md)
- [Kezdőoldal UI-terv (SVG)](assets/ui/kezdooldal-attekintes.svg)
- [Navigációs térkép (SVG)](assets/ui/navigacios-terkep.svg)

## Technológiai alap
- PHP 8.2+ és Laravel 12 backend.
- PostgreSQL adatbázis.
- HTML/CSS/JavaScript webes kliens; későbbi mobilkliens dokumentált API-n keresztül.
- Első API ellenőrző végpont: `GET /api/health`.

A backend telepítéséhez Composer és PostgreSQL szükséges. A tényleges telepítési és migrációs ellenőrzés még hátravan.

## Alapelv
Az első prototípus kizárólag fiktív tesztadatokat használ. Nem kezelünk valódi gyermekadatokat, egészségügyi adatokat, TAJ-számot vagy valódi családi elérhetőségeket. Éles óvodai használat csak a tényleges adatkezelési szerepek, szerződések, tájékoztatók és biztonsági feltételek rendezése után indulhat.

## Nyomon követhetőség
Minden új fájl FILE-ID-t, minden funkcionális modul MOD-ID-t kap. A függőségeket, használó modulokat és hozzáférési szinteket a docs/modul_es_fajl_nyilvantartas.md tartja nyilván. A modulkapcsolatokat a docs/modul_fuggosegi_terkep.md dokumentálja.

## Fejlesztési korlátozás
A jelen munkafolyamat kizárólag a `te_test_com` ágon dolgozik. A `main` ágat nem módosítjuk.


## Friss demófunkciók – 2026-12-18

Az interaktív PWA-demóban már kipróbálható az óvodai riasztás és a szülői üzenetküldés elkülönítése, a csoport két óvónőjének postaládája, az egy óvónővel folytatott privát beszélgetés, a többgyermekes családi nézet és az SZMK-kezdeményezési jogosultság. Részletek: [kommunikációs és szavazási specifikáció](docs/modul_naptar_ertesites_szavazas.md).

A fenti folyamatok jelenleg helyi demóadatokkal működnek; nem jelentenek valódi hitelesítést vagy több eszköz közötti szinkronizációt.
