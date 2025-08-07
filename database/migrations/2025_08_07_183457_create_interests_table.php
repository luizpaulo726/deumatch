<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('interests', function (Blueprint $table) {    $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        \Illuminate\Support\Facades\DB::table('interests')->insert([
            ['name' => 'Cinema'],
            ['name' => 'Academia'],
            ['name' => 'Viagens'],
            ['name' => 'Leitura'],
            ['name' => 'Música'],
            ['name' => 'Dançar'],
            ['name' => 'Esportes'],
            ['name' => 'Séries'],
            ['name' => 'Tecnologia'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interests');
    }
};
