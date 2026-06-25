<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Estudiante extends Model
{
    protected $table = 'estudiantes';
    protected $primaryKey = 'DNI';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'DNI',
        'Nombre',
        'Veterinario_dni',
        'Veterinario_Estudiante_LU',
        'Clave',
    ];

    protected $hidden = ['Clave'];

    public function veterinario(): BelongsTo
    {
        return $this->belongsTo(Veterinario::class, 'Veterinario_dni', 'dni');
    }

    public function fichasClinicas(): BelongsToMany
    {
        return $this->belongsToMany(
            FichaClinica::class,
            'estudiante_ficha_clinica',
            'Estudiante_LU',
            'Ficha_Clinica_Codigo'
        );
    }
}
