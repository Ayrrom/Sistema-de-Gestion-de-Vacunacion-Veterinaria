<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VeterinarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Veterinario::create([
            'dni'            => 1,
            'Nombre'         => 'Ayrton Rodriguez',
            'Catedra'        => 'Clínica General',
            'Estudiante_DNI' => 0,
            'Clave'          => \Illuminate\Support\Facades\Hash::make('1'),
        ]);
    }
}
