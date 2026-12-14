# Bibliotēka 2.0

Laravel programma bibliotēkas lasītāju, grāmatu eksemplāru un izsniegumu uzskaitei, ar filiāļu tīklu (izmaiņa #1).

## Pieteikšanās (administrators)

- **Sākumlapa un katalogs** ir publiski: to var pārlūkot ikviens, bet viesi neredz, kurš lasītājs grāmatu paņēmis.
- **Pārējās sadaļas** un visas izmaiņas ir pieejamas tikai pēc pieteikšanās (`/ienakt`).
- Pēc 5 neveiksmīgiem mēģinājumiem minūtē pieteikšanās uz laiku tiek bloķēta.

**Testa administrators lokālai izstrādei** (izveido `AdminSeeder`):

| E-pasts | Parole |
|---|---|
| `admin@biblioteka.lv` | `biblioteka2026` (vai `ADMIN_PASSWORD` vērtība no `.env`) |

```
php artisan db:seed --class=AdminSeeder
```

Savu administratoru ar paša izvēlētu paroli izveido ar šo komandu (parole tiek prasīta un netiek rādīta):

```
php artisan biblioteka:admin vards@epasts.lv "Vārds Uzvārds"
```

## Lapas

| Lapa | Ko dara |
|---|---|
| Sākums (`/`) | Meklēšana, jaunākās grāmatas, filiāles ar pieejamo eksemplāru skaitu; darbiniekam arī dienas kopsavilkums |
| Katalogs (`/katalogs`) | Meklē grāmatas pēc nosaukuma vai autora, rāda katra eksemplāra filiāli un statusu, pievieno jaunu grāmatu ar eksemplāriem |
| Izsniegšana (`/izsniegumi`) | Izsniedz pieejamu eksemplāru lasītājam, atgriež grāmatu, iezīmē izsniegumus, kas ilgāki par 30 dienām |
| Lasītāji (`/lasitaji`) | Lasītāju meklēšana un pievienošana |
| Eksemplāri un filiāles (`/eksemplari`) | Pārvieto eksemplāru uz citu filiāli, pievieno filiāli |
| Vēsture un pārbaude (`/vesture`) | Izsniegumu un pārvietojumu vēsture, migrācijas pārbaude T1–T4 |

Galvenē izvēlētā **darba filiāle** filtrē eksemplārus un izsniegšanai pieejamās grāmatas.

## Kā izpildītas prasības

- **Vairāki eksemplāri**: tabula `eksemplari` (grāmatai var būt daudz eksemplāru).
- **Izsniegšanas un atgriešanas datumi**: tabula `izsniegumi` (`izsniegts`, `atgriezts`).
- **Vairāki darbinieki vienlaikus**: izsniedzot un pārvietojot, eksemplāra rinda tiek bloķēta transakcijā (`lockForUpdate`), tāpēc vienu eksemplāru nevar izsniegt divreiz.
- **Vienkārša meklēšana katalogā**: lapa Katalogs.
- **Filiāļu tīkls**: migrācija `2026_12_01_000000_add_filiales.php`:
  1. izveido rezerves kopijas `eksemplari_backup` un `izsniegumi_backup`;
  2. izveido tabulu `filiales`;
  3. ar `ALTER TABLE` pievieno `eksemplari.filiales_id`;
  4. migrē visus esošos eksemplārus uz Centrālo bibliotēku un tikai tad padara kolonnu `NOT NULL`;
  5. izveido tabulu `parvietojumi`, kurā glabājas pārvietojumu vēsture.

  Tabulas netiek dzēstas (`DROP TABLE` netiek lietots). Izsniegšanas vēsture saglabājas, jo izsniegumi ir piesaistīti eksemplāra id, kas pārvietojot nemainās.

## Palaišana (Laragon)

Komandas jāpalaiž projekta mapē, piemēram, Laragon terminālī (Cmder).

Pirmā reize. Šī secība parāda pāreju: veco struktūru, vecos datus un tad filiāļu migrāciju.

```
php artisan migrate --path=database/migrations/2026_10_01_000000_create_biblioteka_tables.php
php artisan db:seed --class=SakotnejieDatiSeeder
php artisan migrate
php artisan db:seed --class=AdminSeeder
php artisan biblioteka:parbaude
```

Pēdējā komanda izdrukā testus T1–T4. Visiem jābūt `OK`.

Servera palaišana:

```
php artisan serve
```

Pēc tam atver http://127.0.0.1:8000.

Datubāze pēc noklusējuma ir SQLite (`database/database.sqlite`). Lai lietotu PostgreSQL, `.env` failā iestati `DB_CONNECTION=pgsql` un savienojuma datus. Migrācijas darbojas abās datubāzēs.
