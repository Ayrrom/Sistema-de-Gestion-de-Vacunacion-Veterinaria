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
    Schema::create('estudiante_ficha_clinica', function (Blueprint $table) {
        $table->integer('Estudiante_LU');
        $table->unsignedInteger('Ficha_Clinica_Codigo');
        $table->primary(['Estudiante_LU', 'Ficha_Clinica_Codigo']);
        $table->foreign('Estudiante_LU')->references('DNI')->on('estudiantes');
        $table->foreign('Ficha_Clinica_Codigo')->references('Codigo')->on('ficha_clinicas');
    });
}

public function down(): void
{
    Schema::dropIfExists('estudiante_ficha_clinica');
}

};
