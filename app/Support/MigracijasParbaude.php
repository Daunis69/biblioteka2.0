<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Pierādījums, ka pēc filiāļu migrācijas vecie ieraksti ir saglabājušies.
 * Izmanto gan lapā "Vēsture", gan komandā `php artisan biblioteka:parbaude`.
 */
class MigracijasParbaude
{
    /** @return array<int, array{nosaukums: string, gaidits: string, rezultats: string, ok: bool}> */
    public static function rezultati(): array
    {
        if (! Schema::hasTable('eksemplari_backup')) {
            return [];
        }

        $eksPirms = DB::table('eksemplari_backup')->count();
        $eksPec = DB::table('eksemplari')->count();
        $izsPirms = DB::table('izsniegumi_backup')->count();
        $izsPec = DB::table('izsniegumi')->count();

        // Vecie eksemplāri, kuru vairs nav vai kuriem mainījusies grāmata
        $pazudusiEks = DB::table('eksemplari_backup as b')
            ->leftJoin('eksemplari as e', function ($j) {
                $j->on('e.id', '=', 'b.id')->on('e.gramatas_id', '=', 'b.gramatas_id');
            })
            ->whereNull('e.id')->count();

        // Vecie izsniegumi, kuru vairs nav vai kuri ir mainīti
        $mainitiIzs = DB::table('izsniegumi_backup as b')
            ->leftJoin('izsniegumi as i', function ($j) {
                $j->on('i.id', '=', 'b.id')
                    ->on('i.eksemplara_id', '=', 'b.eksemplara_id')
                    ->on('i.lasitaja_id', '=', 'b.lasitaja_id')
                    ->on('i.izsniegts', '=', 'b.izsniegts');
            })
            ->whereNull('i.id')->count();

        $bezFiliales = DB::table('eksemplari')->whereNull('filiales_id')->count();

        return [
            ['nosaukums' => 'T1 Eksemplāru skaits (pirms / tagad)', 'gaidits' => 'tagad ≥ pirms',
                'rezultats' => "$eksPirms / $eksPec", 'ok' => $eksPec >= $eksPirms],
            ['nosaukums' => 'T1 Izsniegumu skaits (pirms / tagad)', 'gaidits' => 'tagad ≥ pirms',
                'rezultats' => "$izsPirms / $izsPec", 'ok' => $izsPec >= $izsPirms],
            ['nosaukums' => 'T2 Pazuduši vai mainīti vecie eksemplāri', 'gaidits' => '0',
                'rezultats' => (string) $pazudusiEks, 'ok' => $pazudusiEks === 0],
            ['nosaukums' => 'T3 Pazuduši vai mainīti vecie izsniegumi', 'gaidits' => '0',
                'rezultats' => (string) $mainitiIzs, 'ok' => $mainitiIzs === 0],
            ['nosaukums' => 'T4 Eksemplāri bez filiāles', 'gaidits' => '0',
                'rezultats' => (string) $bezFiliales, 'ok' => $bezFiliales === 0],
        ];
    }
}
