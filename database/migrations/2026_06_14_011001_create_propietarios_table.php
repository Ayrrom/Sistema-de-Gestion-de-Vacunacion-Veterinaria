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
    Schema::create('propietarios', function (Blueprint $table) {
        $table->integer('dni')->primary();
        $table->string('Nombre', 45);
        $table->string('Telefono', 45);
        $table->string('Calle', 45);
        $table->string('Altura', 45);
        $table->string('Localidad', 45);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('propietarios');
}

};
