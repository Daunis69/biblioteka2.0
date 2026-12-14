<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tie paši sākotnējie dati, kas bija SQL Lab skriptā (pirms filiālēm).
 */
class SakotnejieDatiSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('gramatas')->exists()) {
            $this->command?->warn('Dati jau ir, neko nepievienoju.');

            return;
        }

        DB::table('lasitaji')->insert([
            ['vards' => 'Anna', 'uzvards' => 'Siliņa', 'epasts' => 'anna@inbox.lv'],
            ['vards' => 'Pēteris', 'uzvards' => 'Vītols', 'epasts' => 'peteris@gmail.com'],
            ['vards' => 'Laura', 'uzvards' => 'Ozoliņa', 'epasts' => 'laura@inbox.lv'],
            ['vards' => 'Kārlis', 'uzvards' => 'Eglītis', 'epasts' => 'karlis@gmail.com'],
            ['vards' => 'Elīna', 'uzvards' => 'Priede', 'epasts' => 'elina@inbox.lv'],
        ]);

        DB::table('gramatas')->insert([
            ['nosaukums' => 'Mērnieku laiki', 'autors' => 'Kaudzītes', 'gads' => 1879],
            ['nosaukums' => 'Lāčplēsis', 'autors' => 'Andrejs Pumpurs', 'gads' => 1888],
            ['nosaukums' => 'Baltā grāmata', 'autors' => 'Jānis Jaunsudrabiņš', 'gads' => 1914],
            ['nosaukums' => 'Dvēseļu putenis', 'autors' => 'Aleksandrs Grīns', 'gads' => 1932],
            ['nosaukums' => 'Sprīdītis', 'autors' => 'Anna Brigadere', 'gads' => 1903],
        ]);

        // Ja filiāļu migrācija jau ir palaista, eksemplāri nonāk Centrālajā bibliotēkā
        $arFiliali = Schema::hasColumn('eksemplari', 'filiales_id');
        $filiale = $arFiliali ? DB::table('filiales')->orderBy('id')->value('id') : null;

        foreach ([1, 1, 2, 3, 4, 5] as $gramata) {
            $rinda = ['gramatas_id' => $gramata];
            if ($arFiliali) {
                $rinda['filiales_id'] = $filiale;
            }
            $id = DB::table('eksemplari')->insertGetId($rinda);
            if ($arFiliali) {
                DB::table('parvietojumi')->insert([
                    'eksemplara_id' => $id, 'no_filiales_id' => null,
                    'uz_filiali_id' => $filiale, 'datums' => now()->toDateString(),
                ]);
            }
        }

        DB::table('izsniegumi')->insert([
            ['eksemplara_id' => 1, 'lasitaja_id' => 1, 'izsniegts' => '2026-10-01', 'atgriezts' => '2026-10-20'],
            ['eksemplara_id' => 3, 'lasitaja_id' => 2, 'izsniegts' => '2026-10-15', 'atgriezts' => '2026-11-10'],
            ['eksemplara_id' => 1, 'lasitaja_id' => 3, 'izsniegts' => '2026-11-02', 'atgriezts' => null],
            ['eksemplara_id' => 4, 'lasitaja_id' => 4, 'izsniegts' => '2026-11-15', 'atgriezts' => null],
            ['eksemplara_id' => 5, 'lasitaja_id' => 5, 'izsniegts' => '2026-11-20', 'atgriezts' => null],
        ]);
    }
}
