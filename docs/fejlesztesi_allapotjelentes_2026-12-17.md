# ÓvodaKom – fejlesztési állapotjelentés

Dátum: 2026-12-17 | Repository: zsopro/Ovoda | Ág: te_test_com

## Elkészült ebben a fejlesztési körben
- TenantContext: kéréshez kötött scoped szolgáltatás az intézmény és a tagsági szerepkör tárolására.
- ResolveTenantContext middleware: csak hitelesített felhasználót enged tovább; aktív tagságot ellenőriz.
- X-Institution-Id csak választási kérés, tagság nélkül nem ad hozzáférést.
- Egy aktív tagságnál automatikus választás; többnél explicit választás; hiányában 409.
- Idegen/inaktív tagság vagy inaktív intézmény esetén 403.
- Middleware alias regisztrálva tenant néven.
- Laravel session guard és Eloquent user provider konfigurálva.
- SQLite memória-adatbázis beállítva a tesztekhez; PostgreSQL marad az alapértelmezett adatbázis.
- 7 tenant middleware teszteset forrása elkészült.

## Még nincs igazolva
- Composer függőségek telepítése és Laravel boot.
- Migrációk futtatása.
- PHPUnit tesztek futtatása.
- Bejelentkezési/kijelentkezési folyamat és felület.
- Teljes szerepkör-, csoport-, gyermek- és erőforrás-szintű jogosultsági motor.
- Fiktív A/B intézmény seed és teljes cross-tenant integrációs teszt.
- Frontend.

Ezért a kód implementált, de futtatással még nem validált és nem éles használatra kész.

## Következő lépések
1. Laravel boot és függőségek ellenőrzése.
2. Migrációk és jelenlegi tesztek futtatása.
3. Hitelesítési folyamat befejezése.
4. Teljes jogosultsági motor és A/B intézményes negatív tesztek.
5. Csak ezek után üzleti adatot visszaadó API és frontend.

A módosítások kizárólag a te_test_com ágra kerülnek; a main ágat nem módosítottuk.