<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sākotnējā struktūra (tāda pati kā SQL Lab skriptā):
 * lasītāji, grāmatas, eksemplāri un izsniegumi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lasitaji', function (Blueprint $t) {
            $t->id();
            $t->string('vards', 50);
            $t->string('uzvards', 50);
            $t->string('epasts', 100)->nullable();
        });

        Schema::create('gramatas', function (Blueprint $t) {
            $t->id();
            $t->string('nosaukums', 200);
            $t->string('autors', 100);
            $t->integer('gads')->nullable();
        });

        Schema::create('eksemplari', function (Blueprint $t) {
            $t->id();
            $t->foreignId('gramatas_id')->constrained('gramatas');
        });

        Schema::create('izsniegumi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('eksemplara_id')->constrained('eksemplari');
            $t->foreignId('lasitaja_id')->constrained('lasitaji');
            $t->date('izsniegts');
            $t->date('atgriezts')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('izsniegumi');
        Schema::dropIfExists('eksemplari');
        Schema::dropIfExists('gramatas');
        Schema::dropIfExists('lasitaji');
    }
};
