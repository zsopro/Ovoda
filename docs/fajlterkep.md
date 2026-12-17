# ÓvodaKom – fájltérkép és tervezett struktúra

Ez a kezdeti célstruktúra. A mappák a fejlesztés során, az adott modul tényleges megvalósításakor jönnek létre.

```text
Ovoda/
├── README.md
├── docs/
│   ├── projektleiras.md
│   ├── fajlterkep.md
│   ├── tovabbi_fejlesztesek.md
│   └── jogosultsagi_matrix.md
├── apps/
│   ├── web/
│   └── android/
├── services/
│   ├── api/
│   ├── auth/
│   ├── authorization/
│   ├── notifications/
│   └── messaging/
├── modules/
│   ├── institutions/
│   ├── groups/
│   ├── families/
│   ├── children/
│   ├── calendar/
│   ├── polls/
│   ├── enrollment/
│   └── documents/
├── packages/
│   ├── shared-types/
│   ├── validation/
│   └── ui/
├── database/
│   ├── migrations/
│   ├── schema/
│   └── seed/
├── tests/
│   ├── authorization/
│   ├── tenant-isolation/
│   ├── api/
│   └── e2e/
└── security/
    ├── threat-model/
    ├── incident-response/
    └── test-policies/
```

## Szerkezeti szabályok
- A web és Android kliens üzleti szabályokat nem duplikálhat: a jogosultságot a backend ellenőrzi.
- Az intézményi azonosító minden intézményhez kötött rekordnál kötelező.
- A modulok dokumentált API-kon és közös típusokon keresztül kapcsolódnak.
- A későbbi modulok nem kerülhetik meg a központi jogosultsági motort.
- A seed adatok kizárólag fiktívek.
- Titkok, jelszavak, tokenek és valódi személyes adatok nem kerülhetnek a Git repóba.
