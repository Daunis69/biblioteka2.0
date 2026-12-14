# Bibliotēka 2.0

Tīmekļa programma pilsētas bibliotēkai. Ar to darbinieki uzskaita grāmatas, to eksemplārus, lasītājus un izsniegumus vairākās filiālēs. Lasītāji katalogā var paši pārbaudīt, vai grāmata ir pieejama.

Programma veidota ar **Laravel** (PHP). Pēc noklusējuma tā izmanto **SQLite** datubāzi, tāpēc atsevišķs datubāzes serveris nav vajadzīgs.

---

## Saturs

1. [Ko programma prot](#ko-programma-prot)
2. [Kas vajadzīgs](#kas-vajadzigs)
3. [Uzstādīšana soli pa solim](#uzstadisana-soli-pa-solim)
4. [Pirmā pieteikšanās](#pirma-pieteiksanas)
5. [Kā lietot](#ka-lietot)
6. [Biežākās problēmas](#biezakas-problemas)
7. [Noderīgas komandas](#noderigas-komandas)
8. [Tehniskā informācija](#tehniska-informacija)

---

## Ko programma prot

| Sadaļa | Kas tur notiek | Kas var piekļūt |
|---|---|---|
| **Sākums** | Meklēšana, jaunākās grāmatas, filiāles un to adreses, kā arī īsa instrukcija lasītājiem. Pieteikušies darbinieki redz arī dienas kopsavilkumu. | Ikviens |
| **Katalogs** | Grāmatu meklēšana pēc nosaukuma vai autora. Redzams, cik eksemplāru ir pieejami un kurā filiālē tie atrodas. | Ikviens |
| **Izsniegšana** | Grāmatas izsniegšana lasītājam un pieņemšana atpakaļ. Izsniegumi, kas ilgāki par 30 dienām, tiek iezīmēti sarkanā krāsā. | Darbinieki |
| **Lasītāji** | Lasītāju saraksts, meklēšana un jauna lasītāja pievienošana. | Darbinieki |
| **Eksemplāri un filiāles** | Eksemplāru pārvietošana starp filiālēm un jaunas filiāles pievienošana. | Darbinieki |
| **Vēsture un pārbaude** | Visi izsniegumi un pārvietojumi, kā arī datu pārbaudes rezultāti. | Darbinieki |

Galvenās īpašības:

- **Vienai grāmatai var būt vairāki eksemplāri**, un katram ir savs numurs.
- **Tiek saglabāti izsniegšanas un atgriešanas datumi.**
- **Vienlaikus var strādāt vairāki darbinieki.** Ja divi darbinieki mēģina izsniegt vienu eksemplāru vienā brīdī, izdodas tikai vienam. Otrs saņem paziņojumu, ka eksemplārs jau ir izsniegts.
- **Filiāļu tīkls.** Eksemplārs pieder filiālei un var tikt pārvietots uz citu, nezaudējot izsniegumu vēsturi.
- **Darbojas arī telefonā**, gaišajā un tumšajā režīmā.

---

## Kas vajadzīgs

Vienkāršākais veids Windows datorā ir **[Laragon](https://laragon.org/)**. Tajā jau ir viss nepieciešamais:

- **PHP 8.3** vai jaunāka versija;
- **Composer** (PHP pakotņu pārvaldnieks).

Node.js un npm **nav vajadzīgi**.

> Ja Laragon nelieto, der jebkura PHP 8.3+ instalācija ar Composer. Vajadzīgie PHP paplašinājumi: `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`.

Pārbaudi, vai viss ir uzstādīts. Atver Laragon termināli (poga **Terminal**) un ieraksti:

```
php -v
composer -V
```

Abām komandām jāparāda versijas numurs.

---

## Uzstādīšana soli pa solim

Visas komandas raksta **Laragon terminālī**, atrodoties projekta mapē.

### 1. Novieto projektu

Projekta mapei jāatrodas `C:\laragon\www\e-biblioteka`. Pēc tam pārej uz to:

```
cd C:\laragon\www\e-biblioteka
```

### 2. Uzstādi PHP pakotnes

```
composer install
```

Tas var aizņemt minūti vai divas. Izveidosies mape `vendor`.

### 3. Izveido iestatījumu failu

```
copy .env.example .env
php artisan key:generate
```

> PowerShell vidē pirmās komandas vietā raksti `Copy-Item .env.example .env`.

### 4. Izveido datubāzi

Izveido tukšu datubāzes failu:

```
type nul > database\database.sqlite
```

> PowerShell vidē: `New-Item database\database.sqlite`

Pēc tam izveido tabulas un ieliec sākuma datus. Komandas jāpalaiž tieši šādā secībā:

```
php artisan migrate --path=database/migrations/2026_10_01_000000_create_biblioteka_tables.php
php artisan db:seed --class=SakotnejieDatiSeeder
php artisan migrate
php artisan db:seed --class=AdminSeeder
```

Kas notiek katrā solī:

1. Tiek izveidota sākotnējā datubāzes struktūra (bez filiālēm).
2. Tiek ielikti piemēra dati: 5 lasītāji, 5 grāmatas, 6 eksemplāri un 5 izsniegumi.
3. Tiek pievienotas filiāles. Pirms tam tiek izveidota datu rezerves kopija. Esošie eksemplāri tiek piešķirti Centrālajai bibliotēkai.
4. Tiek izveidots administratora konts.

### 5. Pārbaudi datus

```
php artisan biblioteka:parbaude
```

Visiem testiem (T1–T4) jābūt atzīmētiem ar **OK**. Tas apstiprina, ka, pievienojot filiāles, neviens vecais ieraksts nav pazudis.

### 6. Palaid programmu

```
php artisan serve
```

Atver pārlūkā **http://127.0.0.1:8000**.

Lai programmu apturētu, terminālī nospied `Ctrl + C`.

> **Alternatīva ar Laragon:** nospied **Start All**, un programma būs pieejama arī adresē **http://e-biblioteka.test**. Šajā gadījumā `php artisan serve` nav vajadzīgs.

---

## Pirmā pieteikšanās

Sākumlapa un katalogs ir redzami visiem. Lai izsniegtu grāmatas un rediģētu datus, jāpiesakās: augšējā labajā stūrī spied **Darbinieku ieeja**.

**Testa administrators**, ko izveido `AdminSeeder`:

| E-pasts | Parole |
|---|---|
| `admin@biblioteka.lv` | `biblioteka2026` |

> ⚠️ Šī parole ir paredzēta tikai testēšanai savā datorā. Pirms programmu lieto citi cilvēki, to **noteikti nomaini**:
>
> ```
> php artisan biblioteka:admin admin@biblioteka.lv
> ```
>
> Komanda pajautās jauno paroli (vismaz 8 simboli). Ierakstot paroli, tā netiek rādīta.

Ar šo pašu komandu var izveidot **jaunu darbinieka kontu**:

```
php artisan biblioteka:admin janis@biblioteka.lv "Jānis Bērziņš"
```

Drošības nolūkos pēc 5 nepareiziem mēģinājumiem minūtes laikā pieteikšanās uz brīdi tiek bloķēta.

---

## Kā lietot

### Atrast grāmatu

1. Atver **Katalogu**.
2. Meklēšanas laukā ieraksti nosaukumu vai autoru, piemēram, `Blaumanis`, un spied **Meklēt**.
3. Pie katras grāmatas redzami tās eksemplāri:
   - 🟢 **zaļš**: eksemplārs ir pieejams, un redzama filiāle, kurā tas atrodas;
   - 🔴 **sarkans**: eksemplārs ir izsniegts. Darbinieki redz arī lasītāja vārdu.

### Pievienot jaunu grāmatu

1. Piesakies un atver **Katalogu**.
2. Labajā pusē aizpildi formu **Jauna grāmata**: nosaukumu, autoru, gadu, eksemplāru skaitu un filiāli.
3. Spied **Pievienot grāmatu**.

### Izsniegt grāmatu

1. Atver **Izsniegšana**.
2. Labajā pusē izvēlies **eksemplāru** un **lasītāju**.
3. Pārbaudi datumu (pēc noklusējuma šodiena) un spied **Izsniegt**.

> Sarakstā redzami tikai pieejamie eksemplāri. Ja augšā ir izvēlēta **darba filiāle**, redzami tikai tās filiāles eksemplāri.

### Pieņemt grāmatu atpakaļ

1. Atver **Izsniegšana**.
2. Sarakstā atrodi izsniegumu un spied **Pieņemt**.

Atgriešanas datums tiek ierakstīts automātiski.

### Pievienot lasītāju

1. Atver **Lasītāji**.
2. Labajā pusē formā **Jauns lasītājs** ievadi vārdu, uzvārdu un e-pastu (nav obligāts).
3. Spied **Pievienot lasītāju**.

### Pārvietot eksemplāru uz citu filiāli

1. Atver **Eksemplāri un filiāles**.
2. Pie eksemplāra izvēlies jauno filiāli un spied **Pārvietot**.

> Izsniegtu eksemplāru pārvietot nevar. Vispirms tas jāpieņem atpakaļ.

### Darba filiāle

Augšā, blakus savam vārdam, vari izvēlēties **filiāli, kurā šobrīd strādā**. Tad izsniegšanas un eksemplāru sarakstos redzami tikai tās filiāles eksemplāri. Izvēlies **Visas filiāles**, lai atkal redzētu visus.

### Apskatīt vēsturi

Sadaļā **Vēsture un pārbaude** ir redzami visi izsniegumi un pārvietojumi. Lai redzētu viena eksemplāra vēsturi, ievadi tā numuru un spied **Filtrēt**.

---

## Biežākās problēmas

| Problēma | Risinājums |
|---|---|
| `'php' is not recognized...` | Komandu raksti Laragon terminālī, nevis parastajā Windows komandrindā. |
| `could not find driver` | PHP nav ieslēgts `pdo_sqlite` paplašinājums. Laragon izvēlnē: **PHP → Extensions → pdo_sqlite**. |
| `Database file at path ... does not exist` | Nav izveidots datubāzes fails. Skati [4. soli](#4-izveido-datubazi). |
| `No application encryption key has been specified` | Palaid `php artisan key:generate`. |
| `Address already in use` | Ports 8000 ir aizņemts. Palaid `php artisan serve --port=8080` un atver http://127.0.0.1:8080. |
| Nevar pieteikties | Pārbaudi e-pastu un paroli. Ja konts nav izveidots, palaid `php artisan db:seed --class=AdminSeeder`. |
| „Pārāk daudz mēģinājumu” | Pagaidi vienu minūti un mēģini vēlreiz. |
| Lapa izskatās veca pēc izmaiņām | Palaid `php artisan optimize:clear` un pārlādē lapu. |

### Sākt visu no jauna

Šī komanda **izdzēsīs visus datus** un izveidos tos no jauna:

```
php artisan migrate:fresh --path=database/migrations/2026_10_01_000000_create_biblioteka_tables.php
php artisan db:seed --class=SakotnejieDatiSeeder
php artisan migrate
php artisan db:seed --class=AdminSeeder
```

---

## Noderīgas komandas

| Komanda | Ko tā dara |
|---|---|
| `php artisan serve` | Palaiž programmu adresē http://127.0.0.1:8000 |
| `php artisan biblioteka:parbaude` | Pārbauda, vai pēc filiāļu migrācijas nav pazuduši dati |
| `php artisan biblioteka:admin <e-pasts> "<Vārds>"` | Izveido darbinieka kontu vai nomaina tā paroli |
| `php artisan db:seed --class=AdminSeeder` | Izveido testa administratoru |
| `php artisan migrate:rollback --step=1` | Atceļ filiāļu migrāciju |
| `php artisan optimize:clear` | Notīra kešatmiņu |

---

## Tehniskā informācija

### Datubāzes tabulas

| Tabula | Saturs |
|---|---|
| `gramatas` | Grāmatas: nosaukums, autors, izdošanas gads |
| `eksemplari` | Konkrēti grāmatu eksemplāri un filiāle, kurā katrs atrodas |
| `lasitaji` | Lasītāji: vārds, uzvārds, e-pasts |
| `izsniegumi` | Kurš eksemplārs kuram lasītājam izsniegts, izsniegšanas un atgriešanas datums |
| `filiales` | Bibliotēkas filiāles un to adreses |
| `parvietojumi` | Eksemplāru pārvietojumu vēsture starp filiālēm |
| `users` | Darbinieku konti |

### Filiāļu pievienošana (izmaiņa #1)

Filiāles tika pievienotas esošai datubāzei, neizdzēšot nevienu tabulu. To dara migrācija `database/migrations/2026_12_01_000000_add_filiales.php`:

1. Izveido rezerves kopijas `eksemplari_backup` un `izsniegumi_backup`.
2. Izveido tabulu `filiales` un ievieto trīs filiāles.
3. Ar `ALTER TABLE` pievieno kolonnu `eksemplari.filiales_id`.
4. Piešķir visus esošos eksemplārus Centrālajai bibliotēkai un tikai pēc tam padara kolonnu obligātu (`NOT NULL`).
5. Izveido tabulu `parvietojumi` pārvietojumu vēsturei.

Izsniegumu vēsture saglabājas, jo izsniegumi ir piesaistīti eksemplāra numuram, un tas pārvietojot nemainās. Komanda `php artisan biblioteka:parbaude` to pierāda, salīdzinot datus ar rezerves kopijām.

### PostgreSQL vai MySQL lietošana

Programma darbojas arī ar citām datubāzēm. Failā `.env` nomaini savienojuma iestatījumus, piemēram, PostgreSQL gadījumā:

```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=biblioteka
DB_USERNAME=postgres
DB_PASSWORD=tava_parole
```

Pēc tam atkārto [4. soli](#4-izveido-datubazi), izlaižot `database.sqlite` faila izveidi.

### Projekta struktūra

```
app/
  Http/Controllers/
    BibliotekaController.php   visu lapu loģika
    AuthController.php         pieteikšanās un iziešana
  Models/                      Gramata, Eksemplars, Lasitajs, Izsniegums, Filiale, Parvietojums
  Support/MigracijasParbaude.php   datu pārbaudes testi T1–T4
database/
  migrations/                  datubāzes struktūra
  seeders/                     sākuma dati un administrators
resources/views/               lapu izskats (Blade veidnes)
routes/
  web.php                      lapu adreses
  console.php                  komandas biblioteka:admin un biblioteka:parbaude
```

Sīkāka informācija par uzdevuma prasībām ir failā [BIBLIOTEKA.md](BIBLIOTEKA.md).
