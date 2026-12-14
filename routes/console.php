<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('biblioteka:admin {email} {vards=Administrators}', function (string $email, string $vards) {
    $parole = $this->secret('Parole (vismaz 8 simboli)');
    if (strlen((string) $parole) < 8) {
        $this->error('Parolei jābūt vismaz 8 simbolus garai.');

        return 1;
    }
    \App\Models\User::updateOrCreate(['email' => $email], ['name' => $vards, 'password' => $parole]);
    $this->info("Administrators $email ir saglabāts.");
})->purpose('Izveido vai atjauno administratora kontu');

Artisan::command('biblioteka:parbaude', function () {
    $rezultati = \App\Support\MigracijasParbaude::rezultati();
    if (! $rezultati) {
        $this->error('Filiāļu migrācija vēl nav palaista (nav rezerves kopijas).');

        return 1;
    }
    $this->table(['Tests', 'Gaidīts', 'Rezultāts', ''], array_map(
        fn ($r) => [$r['nosaukums'], $r['gaidits'], $r['rezultats'], $r['ok'] ? 'OK' : 'KĻŪDA'],
        $rezultati
    ));
})->purpose('Pārbauda, vai pēc filiāļu migrācijas vecie dati ir saglabājušies');
