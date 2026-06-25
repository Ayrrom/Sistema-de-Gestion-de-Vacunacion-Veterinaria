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
    Schema::create('estudiantes', function (Blueprint $table) {
        $table->integer('DNI');
        $table->string('Nombre', 45);
        $table->integer('Veterinario_dni');
        $table->integer('Veterinario_Estudiante_LU');
        $table->string('Clave', 45)->nullable();
        $table->primary(['DNI', 'Veterinario_dni', 'Veterinario_Estudiante_LU']);
        // FK compuesta hacia veterinarios(dni, Estudiante_DNI)
        $table->index(['Veterinario_dni', 'Veterinario_Estudiante_LU']);
        $table->timestamps();
    });

    DB::statement('
        ALTER TABLE estudiantes
        ADD CONSTRAINT fk_estudiante_veterinario
        FOREIGN KEY (Veterinario_dni, Veterinario_Estudiante_LU)
        REFERENCES veterinarios(dni, Estudiante_DNI)
    ');
}

public function down(): void
{
    Schema::dropIfExists('estudiantes');
}

};
