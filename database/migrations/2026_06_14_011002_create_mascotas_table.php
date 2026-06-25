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
    Schema::create('mascotas', function (Blueprint $table) {
        $table->increments('ID');
        $table->string('fechaDeNacimiento', 45)->nullable();
        $table->string('Nombre', 45);
        $table->string('Edad', 45);
        $table->string('Raza', 45);
        $table->string('Peso', 45);
        $table->string('Procedencia', 45);
        $table->string('Sexo', 45);
        $table->string('TipoPelaje', 45);
        $table->integer('Propietario_dni');
        $table->foreign('Propietario_dni')->references('dni')->on('propietarios');
        $table->timestamps();
    });

    DB::statement('ALTER TABLE mascotas DROP PRIMARY KEY, ADD PRIMARY KEY (ID, Propietario_dni)');
    // Índice único en ID solo, necesario para que las FK externas puedan referenciar esta columna
    DB::statement('ALTER TABLE mascotas ADD UNIQUE KEY unique_mascota_id (ID)');
}

public function down(): void
{
    Schema::dropIfExists('mascotas');
}

};
