<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Veterinario extends Authenticatable
{
    protected $table = 'veterinarios';
    protected $primaryKey = 'dni';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'dni',
        'Catedra',
        'Nombre',
        'Estudiante_DNI',
        'Clave',
    ];

    protected $hidden = ['Clave'];

    public function getAuthIdentifierName(): string { return 'dni'; }
    public function getAuthPasswordName(): string { return 'Clave'; }
    public function getRememberToken(): ?string { return null; }
    public function setRememberToken($value): void {}
    public function getRememberTokenName(): string { return ''; }

    public function estudiantes(): HasMany
    {
        return $this->hasMany(Estudiante::class, 'Veterinario_dni', 'dni');
    }

    public function mascotas(): BelongsToMany
    {
        return $this->belongsToMany(
            Mascota::class,
            'veterinario_mascota',
            'Veterinario_dni',
            'Mascota_ID'
        );
    }
}
