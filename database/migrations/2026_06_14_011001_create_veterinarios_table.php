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
    Schema::create('veterinarios', function (Blueprint $table) {
        $table->integer('dni');
        $table->string('Catedra', 45);
        $table->string('Nombre', 45);
        $table->integer('Estudiante_DNI');
        $table->string('Clave', 45)->nullable();
        $table->primary(['dni', 'Estudiante_DNI']);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('veterinarios');
}
};