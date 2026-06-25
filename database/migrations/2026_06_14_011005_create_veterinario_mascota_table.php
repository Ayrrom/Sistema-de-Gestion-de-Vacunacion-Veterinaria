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
    Schema::create('veterinario_mascota', function (Blueprint $table) {
        $table->integer('Veterinario_dni');
        $table->unsignedInteger('Mascota_ID');
        $table->primary(['Veterinario_dni', 'Mascota_ID']);
        $table->foreign('Veterinario_dni')->references('dni')->on('veterinarios');
        $table->foreign('Mascota_ID')->references('ID')->on('mascotas');
    });
}

public function down(): void
{
    Schema::dropIfExists('veterinario_mascota');
}

};
