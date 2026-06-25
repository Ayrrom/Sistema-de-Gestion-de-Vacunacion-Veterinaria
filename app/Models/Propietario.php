<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Propietario extends Model
{
    protected $table = 'propietarios';
    protected $primaryKey = 'dni';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'dni',
        'Nombre',
        'Telefono',
        'Calle',
        'Altura',
        'Localidad',
    ];

    public function mascotas(): HasMany
    {
        return $this->hasMany(Mascota::class, 'Propietario_dni', 'dni');
    }
}
