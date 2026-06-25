<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Mascota extends Model
{
    protected $table = 'mascotas';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'fechaDeNacimiento',
        'Nombre',
        'Especie',
        'Estado',
        'Edad',
        'Raza',
        'Peso',
        'Procedencia',
        'Sexo',
        'TipoPelaje',
        'Castrado',
        'Color',
        'SeñasParticulares',
        'Propietario_dni',
    ];

    public function propietario(): BelongsTo
    {
        return $this->belongsTo(Propietario::class, 'Propietario_dni', 'dni');
    }

    public function fichasClinicas(): HasMany
    {
        return $this->hasMany(FichaClinica::class, 'Mascota_ID', 'ID');
    }

    public function veterinarios(): BelongsToMany
    {
        return $this->belongsToMany(
            Veterinario::class,
            'veterinario_mascota',
            'Mascota_ID',
            'Veterinario_dni'
        );
    }
}
