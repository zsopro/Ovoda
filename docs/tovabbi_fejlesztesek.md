# ÓvodaKom – további fejlesztési terv

## A. Alapozás – M0
- [ ] Projektstruktúra és fejlesztői környezet kiválasztása.
- [ ] Központi adatmodell: intézmény, csoport, felhasználó, gyermek, családi kapcsolat.
- [ ] Többintézményes (tenant) adatelkülönítés.
- [ ] Hitelesítés és munkamenet-kezelés.
- [ ] Szerveroldali jogosultsági motor.
- [ ] Fiktív tesztadat-generátor.
- [ ] Jogosultsági és intézményközi izolációs tesztek.

## B. Kommunikáció – M1
- [ ] Intézményi és csoportszintű közlemények.
- [ ] Kétirányú szülő–óvoda üzenetküldés.
- [ ] Célzott üzenetek egy szülőnek/gondviselőnek.
- [ ] Olvasottsági állapot és kézbesítési státusz.
- [ ] Értesítési beállítások és alkalmazáson belüli értesítések.
- [ ] Web Push és Android push külön csatornaként.
- [ ] Sürgős közlemények megfelelő jogosultsággal.

## C. Éves programnaptár – M2
- [ ] Teljes nevelési év áttekintése.
- [ ] Havi, heti és napi nézet.
- [ ] Intézményi és csoportszintű események.
- [ ] Eseményhez kapcsolt felszerelési/öltözködési lista.
- [ ] Eseményfelelős, határidő, helyszín és megjegyzések.
- [ ] Ismétlődő események és emlékeztetők.
- [ ] Éves programterv másolása és archiválása.
- [ ] Ütközésvizsgálat és módosítási értesítések.

## D. Szavazás és SZMK – M3
- [ ] Egyszerű szavazások és határidők.
- [ ] Jogosult szavazók körének meghatározása.
- [ ] Eredmények megjelenítése.
- [ ] SZMK-felület elkülönített hozzáféréssel.
- [ ] Szülők közötti általános, szabad csevegés nem része az első tervnek.

## E. Digitális beiratkozás – M4
- [ ] Óvodánként konfigurálható űrlapok.
- [ ] Jelentkezési folyamat és státuszok.
- [ ] Dokumentumfeltöltés és PDF-generálás.
- [ ] Hiánypótlás és intézményi ellenőrzés.
- [ ] Nyomtatható és e-mailben továbbítható példányok.
- [ ] Valós adatok használata előtt külön jogi/adatvédelmi felülvizsgálat.

## F. További intézményi modulok
- [ ] Dokumentumtár és nyilatkozatkezelés.
- [ ] Többgyermekes, többóvodás családi nézet.
- [ ] Hiányzásjelzés.
- [ ] Fotóalbum és médiamegosztás külön hozzájárulás-kezeléssel.
- [ ] Óvodai dolgozói szerepkörök finomítása.

## G. Későbbi, külön jogi és biztonsági kapu mögötti modulok
- [ ] Egészségügyi és allergiaadatok kezelése.
- [ ] Sürgősségi gyermekbiztonsági adatlap.
- [ ] Étkezési allergén-ellenőrző.
- [ ] Részletes egészségügyi hozzáférési és megőrzési szabályok.

## Minőségi kapuk
Minden modul csak akkor tekinthető késznek, ha:
1. a szerveroldali jogosultsági tesztek sikeresek;
2. az intézmények közötti adatszivárgási tesztek sikeresek;
3. a hibás és jogosulatlan kérések biztonságosan elutasításra kerülnek;
4. a mobil és web kliens ugyanazt a backend-szabályrendszert használja;
5. a dokumentáció és a tesztek frissülnek.

## Pilot előtti kapu
Valódi óvodai és szülői adatok csak az adatkezelési szerepek, szerződések, tájékoztatók, szolgáltatói feltételek, megőrzési idők, incidenskezelés és biztonsági felülvizsgálat rendezése után használhatók.
