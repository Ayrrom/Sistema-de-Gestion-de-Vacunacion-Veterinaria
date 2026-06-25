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
        Schema::table('mascotas', function (Blueprint $table) {
            $table->string('Especie', 45)->default('Perro')->after('Nombre');
            $table->string('Estado', 45)->default('Saludable')->after('Especie');
            $table->boolean('Castrado')->default(false)->after('TipoPelaje');
            $table->string('Color', 45)->nullable()->after('Castrado');
            $table->string('SeñasParticulares', 255)->nullable()->after('Color');
        });
    }

    public function down(): void
    {
        Schema::table('mascotas', function (Blueprint $table) {
            $table->dropColumn(['Especie', 'Estado', 'Castrado', 'Color', 'SeñasParticulares']);
        });
    }
};
