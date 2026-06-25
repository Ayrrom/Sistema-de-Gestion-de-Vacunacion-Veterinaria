<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class FichaClinica extends Model
{
    protected $table = 'ficha_clinicas';
    protected $primaryKey = 'Codigo';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'fecha_consulta',
        'MedicoVeterinario',
        'Anamnesis',
        'Hidratacion',
        'Vacuna',
        'EsquemaCompleto',
        'UltimaDesparasitacion',
        'ExamenFisico',
        'ExamenFisiologico',
        'FC',
        'FR',
        'TLLC',
        'Pulso',
        'Temperatura',
        'RelacionAlEntorno',
        'Mascota_ID',
    ];

    public function mascota(): BelongsTo
    {
        return $this->belongsTo(Mascota::class, 'Mascota_ID', 'ID');
    }

    public function estudiantes(): BelongsToMany
    {
        return $this->belongsToMany(
            Estudiante::class,
            'estudiante_ficha_clinica',
            'Ficha_Clinica_Codigo',
            'Estudiante_LU'
        );
    }
}
