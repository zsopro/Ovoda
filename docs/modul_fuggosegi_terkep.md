# ÓvodaKom – modulfüggőségi térkép

Repository: zsopro/Ovoda | Ág: te_test_com | Dátum: 2026-12-17

## Kérésfeldolgozási sorrend
1. A felhasználó hitelesítése.
2. Tenant-kontextus feloldása a felhasználó aktív intézményi tagságából.
3. Az X-Institution-Id csak választás; a tagságot adatbázisból kell ellenőrizni.
4. Több aktív tagság esetén explicit intézményválasztás szükséges.
5. Szerepkör, csoport és konkrét erőforrás kapcsolatának ellenőrzése.
6. Csak engedélyezett adatok visszaadása; tiltott hozzáférés elutasítása.

## Tenant-feloldás
```mermaid
flowchart TD
  REQ[HTTP kérés] --> AUTH{Hitelesített?}
  AUTH -- nem --> U401[401]
  AUTH -- igen --> SEL{Intézmény kiválasztva?}
  SEL -- igen --> CHECK[Aktív tagság ellenőrzése]
  SEL -- nem --> COUNT{Aktív tagságok száma}
  COUNT -- nulla --> F403[403]
  COUNT -- egy --> AUTO[Automatikus kiválasztás]
  COUNT -- több --> C409[409 - választás szükséges]
  CHECK --> VALID{Tagság és intézmény aktív?}
  VALID -- nem --> F403
  VALID -- igen --> CTX[TenantContext]
  AUTO --> CTX
  CTX --> NEXT[Védett végpont]
```

## Implementált fájlok szerepe
| Fájl | Felelősség |
|---|---|
| config/auth.php | Laravel session guard és Eloquent user provider |
| app/Support/TenantContext.php | Aktuális intézmény és tagsági szerepkör tárolása |
| app/Http/Middleware/ResolveTenantContext.php | Aktív tagság ellenőrzése és tenant kiválasztása |
| bootstrap/app.php | tenant middleware alias |
| app/Providers/AppServiceProvider.php | Scoped TenantContext regisztráció |
| tests/Feature/TenantContextMiddlewareTest.php | 7 pozitív/negatív teszteset |

## Következő fejlesztési kapuk
| Sorrend | Munka | Kilépési feltétel |
|---|---|---|
| 1 | Laravel boot, migráció, jelenlegi tesztek | Minden teszt sikeres |
| 2 | Bejelentkezés és kijelentkezés | Session auth működik |
| 3 | Teljes jogosultsági motor | Szerepkör-, csoport- és erőforrás-tesztek zöldek |
| 4 | Fiktív A/B intézmény seed | Cross-tenant hozzáférés tiltása bizonyított |
| 5 | Üzleti API | Minden végpont tenant- és authorization-védett |
| 6 | Webes felület | Szerepkör szerinti navigáció és hibakezelés működik |

A middleware forrása elkészült, de futtatással még nincs validálva, és nem helyettesíti a teljes authorization motort.