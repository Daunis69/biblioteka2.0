<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * IZMAIŅA #1: Bibliotēku filiāļu tīkls.
 *
 * Eksemplārs pieder konkrētai filiālei un var pārvietoties,
 * nezaudējot izsniegšanas vēsturi. Struktūra tiek mainīta ar ALTER TABLE,
 * esošie dati tiek migrēti, nekas netiek dzēsts.
 */
return new class extends Migration
{
    public function up(): void
    {
        // 0. Rezerves kopija pirms jebkādām izmaiņām
        DB::statement('CREATE TABLE eksemplari_backup AS SELECT * FROM eksemplari');
        DB::statement('CREATE TABLE izsniegumi_backup AS SELECT * FROM izsniegumi');

        // 1. Filiāles
        Schema::create('filiales', function (Blueprint $t) {
            $t->id();
            $t->string('nosaukums', 200);
            $t->string('atrasanas_vieta', 200);
        });

        $centralaId = DB::table('filiales')->insertGetId([
            'nosaukums' => 'Centrālā bibliotēka',
            'atrasanas_vieta' => 'Brīvības iela 1',
        ]);
        DB::table('filiales')->insert([
            ['nosaukums' => 'Ziemeļu filiāle', 'atrasanas_vieta' => 'Ziemeļu iela 15'],
            ['nosaukums' => 'Dienvidu filiāle', 'atrasanas_vieta' => 'Dienvidu iela 8'],
        ]);

        // 2. ALTER TABLE: eksemplāram pievieno filiāli (vispirms drīkst būt NULL)
        Schema::table('eksemplari', function (Blueprint $t) {
            $t->foreignId('filiales_id')->nullable()->constrained('filiales');
        });

        // 3. Datu migrācija: visi esošie eksemplāri -> Centrālā bibliotēka
        DB::table('eksemplari')->whereNull('filiales_id')->update(['filiales_id' => $centralaId]);

        // 4. Tikai pēc migrācijas kolonna kļūst obligāta
        Schema::table('eksemplari', function (Blueprint $t) {
            $t->foreignId('filiales_id')->nullable(false)->change();
        });

        // 5. Pārvietojumu vēsture
        Schema::create('parvietojumi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('eksemplara_id')->constrained('eksemplari');
            $t->foreignId('no_filiales_id')->nullable()->constrained('filiales'); // NULL = sākotnējā novietošana
            $t->foreignId('uz_filiali_id')->constrained('filiales');
            $t->date('datums');
        });

        // Katra esošā eksemplāra sākotnējā atrašanās vieta
        DB::table('parvietojumi')->insertUsing(
            ['eksemplara_id', 'no_filiales_id', 'uz_filiali_id', 'datums'],
            DB::table('eksemplari')->selectRaw('id, NULL, filiales_id, ?', [now()->toDateString()])
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('parvietojumi');
        Schema::table('eksemplari', function (Blueprint $t) {
            $t->dropConstrainedForeignId('filiales_id');
        });
        Schema::dropIfExists('filiales');
        Schema::dropIfExists('eksemplari_backup');
        Schema::dropIfExists('izsniegumi_backup');
    }
};
