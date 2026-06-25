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
        Schema::table('ficha_clinicas', function (Blueprint $table) {
            $table->date('fecha_consulta')->nullable()->after('Codigo');
            $table->string('MedicoVeterinario', 100)->nullable()->after('fecha_consulta');
            $table->boolean('EsquemaCompleto')->nullable()->after('Vacuna');
            $table->date('UltimaDesparasitacion')->nullable()->after('EsquemaCompleto');
        });
    }

    public function down(): void
    {
        Schema::table('ficha_clinicas', function (Blueprint $table) {
            $table->dropColumn(['fecha_consulta', 'MedicoVeterinario', 'EsquemaCompleto', 'UltimaDesparasitacion']);
        });
    }
};
