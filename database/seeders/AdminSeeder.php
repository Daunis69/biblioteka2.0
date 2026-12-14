<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Testa administrators lokālai izstrādei.
 * E-pasts: admin@biblioteka.lv
 * Parole:  ADMIN_PASSWORD no .env, citādi "biblioteka2026"
 *
 * Īstā vidē izveido administratoru ar `php artisan biblioteka:admin`
 * un izvēlies savu paroli.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@biblioteka.lv'],
            ['name' => 'Administrators', 'password' => env('ADMIN_PASSWORD', 'biblioteka2026')],
        );
    }
}
