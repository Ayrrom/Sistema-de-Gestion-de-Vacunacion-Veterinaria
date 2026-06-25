<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('ficha_clinicas', function (Blueprint $table) {
        $table->increments('Codigo');
        $table->string('Anamnesis', 500)->nullable();
        $table->string('Hidratacion', 45)->nullable();
        $table->string('Vacuna', 45)->nullable();
        $table->string('ExamenFisico', 45)->nullable();
        $table->string('ExamenFisiologico', 45)->nullable();
        $table->string('FC', 45)->nullable();
        $table->string('FR', 45)->nullable();
        $table->string('TLLC', 45)->nullable();
        $table->string('Pulso', 45)->nullable();
        $table->string('Temperatura', 45)->nullable();
        $table->string('RelacionAlEntorno', 45)->nullable();
        $table->unsignedInteger('Mascota_ID');
        $table->foreign('Mascota_ID')->references('ID')->on('mascotas');
        $table->timestamps();
    });

    DB::statement('ALTER TABLE ficha_clinicas DROP PRIMARY KEY, ADD PRIMARY KEY (Codigo, Mascota_ID)');
}

public function down(): void
{
    Schema::dropIfExists('ficha_clinicas');
}

};
