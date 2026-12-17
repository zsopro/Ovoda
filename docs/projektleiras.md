# ÓvodaKom – projektleírás

## 1. Projektcél
Az ÓvodaKom egy központi szerveren futó, több óvodát kiszolgáló, moduláris platform. Célja az óvoda, a dolgozók és a szülők közötti megbízható, könnyen használható kommunikáció, valamint az óvodai programok és későbbi intézményi folyamatok digitális támogatása.

A rendszer webes felületen és Android-alkalmazásban indul. A későbbi iOS-kliens ugyanazt a backend/API-rendszert használhatja.

## 2. Első prototípus hatóköre
Az első fejlesztési szakasz fiktív adatokkal készül. Célja a műszaki működés, a felhasználói élmény és a jogosultsági elkülönítés ellenőrzése.

Az első prototípusban szereplő adatok:
- gyermek belső azonosítója, neve és életkora;
- szülő/gondviselő fiktív neve, e-mail-címe és teszt telefonszáma;
- óvoda, csoport, felhasználói szerepkör és kapcsolatok.

Nem része az első prototípusnak:
- egészségügyi adat, diagnózis, allergia vagy gyógyszerelés;
- TAJ-szám, lakcím, születési hely vagy orvosi dokumentum;
- valódi gyermek, szülő vagy dolgozó személyes adata;
- valódi e-mail/SMS küldés tesztadatokra.

A tesztkörnyezetben az e-mail-címek dokumentációs célú, nem kézbesíthető `.invalid` domaineket használjanak, a telefonszámok pedig egyértelműen fiktív tesztértékek legyenek.

## 3. Tervezett fő modulok
1. Intézmény- és csoportkezelés.
2. Felhasználói fiókok és hitelesítés.
3. Jogosultsági motor.
4. Kétirányú üzenetküldés és közlemények.
5. Teljes nevelési évre szóló programnaptár, intézményi és csoportszintű bontással.
6. Értesítési motor.
7. Szavazások és korlátozott SZMK-felület.
8. Digitális beiratkozás és dokumentumkezelés.
9. Később külön jogi és biztonsági kapuval: gyermekbiztonsági/egészségügyi funkciók.

## 4. Éves programnaptár
A naptár nem pusztán havi nézet. Támogatnia kell:
- teljes nevelési év áttekintését;
- óvodai és csoportszintű eseményeket;
- ünnepségeket, kirándulásokat, szülői értekezleteket, fogadóórákat;
- eseményhez kapcsolt felszerelési, öltözködési és előkészületi listákat;
- határidőket, emlékeztetőket és értesítéseket;
- ismétlődő eseményeket;
- korábbi nevelési évek archiválását és következő évre másolható programtervet.

## 5. Digitális beiratkozás
Külön modul legyen, óvodánként konfigurálható űrlapokkal, folyamatállapotokkal és dokumentumkezeléssel. A valódi személyes adatok és hivatalos nyilatkozatok kezelése csak külön jogi/adatvédelmi felülvizsgálat után kapcsolható be.

## 6. Többintézményes működés
Minden intézmény adatai logikailag elkülönülnek. A hozzáférés-ellenőrzés szerveroldali, nem kizárólag a felületen történik. Egy családi fiók több gyermekhez és akár több óvodához is kapcsolódhat, de minden gyermek-hozzárendelést külön ellenőrizni kell.

## 7. Platformszerepek
- Platformadminisztrátor: rendszerüzemeltetési feladatok; személyes adatokhoz nincs automatikus tartalmi hozzáférése.
- Óvodavezető: saját intézmény adminisztrációja.
- Óvodai dolgozó/óvónő: csak a kijelölt intézmény és csoport feladatai.
- Szülő/gondviselő: kizárólag a hozzá rendelt gyermekek és az őt érintő tartalmak.
- SZMK-tag: kizárólag az erre kijelölt SZMK-felület és szavazások.

## 8. Fejlesztési alapelvek
- moduláris, bővíthető architektúra;
- közös backend/API a webes és mobilkliensekhez;
- legkisebb jogosultság elve;
- intézmények közötti adatelkülönítés;
- auditálható jogosultság- és adminisztrációs műveletek;
- tesztadatok és éles adatok teljes elkülönítése;
- egészségügyi modul külön biztonsági és jogi kapu mögött.

## 9. Jogi státusz
Ez a dokumentum műszaki-termékterv, nem jogi szakvélemény és nem éles adatkezelési engedély. A központi szerveres szolgáltatás valós személyes adatokkal történő használata előtt meg kell határozni az adatkezelői/adatfeldolgozói szerepeket, az al-adatfeldolgozókat, a szerződéseket, tájékoztatókat, megőrzési időket és incidenskezelési folyamatokat.
