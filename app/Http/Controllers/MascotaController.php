<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mascota;
use App\Models\Propietario;

class MascotaController extends Controller
{
    public function index(Request $request)
    {
        $query = Mascota::with(['propietario', 'fichasClinicas' => function ($q) {
            $q->orderBy('fecha_consulta', 'desc');
        }]);

        if ($request->filled('buscar')) {
            $query->where('Nombre', 'like', '%' . $request->buscar . '%')
                  ->orWhereHas('propietario', fn($q) => $q->where('Nombre', 'like', '%' . $request->buscar . '%'));
        }

        $mascotas = $query->orderByDesc('updated_at')->get();

        return view('mascotas.index', compact('mascotas'));
    }

    public function show($id)
    {
        $mascota = Mascota::with(['propietario', 'fichasClinicas' => function ($q) {
            $q->orderBy('fecha_consulta', 'desc');
        }])->findOrFail($id);

        return view('mascotas.show', compact('mascota'));
    }

    public function create(Request $request)
    {
        $propietario = null;

        if ($request->filled('dni_propietario')) {
            $propietario = Propietario::where('dni', $request->dni_propietario)->first();

            if (!$propietario) {
                return back()->with('error', 'No se encontró ningún propietario con ese DNI.')->withInput();
            }
        }

        return view('mascotas.create', compact('propietario'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Nombre'          => 'required|string|max:45',
            'Especie'         => 'required|string|max:45',
            'Raza'            => 'required|string|max:45',
            'Sexo'            => 'required|string|max:45',
            'Edad'            => 'required|string|max:45',
            'Peso'            => 'required|string|max:45',
            'TipoPelaje'      => 'required|string|max:45',
            'Procedencia'     => 'required|string|max:45',
            'Propietario_dni' => 'required|integer',
        ]);

        $mascota = Mascota::create([
            'Nombre'           => $request->Nombre,
            'Especie'          => $request->Especie,
            'Raza'             => $request->Raza,
            'Sexo'             => $request->Sexo,
            'Edad'             => $request->Edad,
            'Peso'             => $request->Peso,
            'TipoPelaje'       => $request->TipoPelaje,
            'Procedencia'      => $request->Procedencia,
            'fechaDeNacimiento'=> $request->fechaDeNacimiento,
            'Castrado'         => $request->has('Castrado') ? 1 : 0,
            'Color'            => $request->Color,
            'SeñasParticulares'=> $request->SeñasParticulares,
            'Estado'           => 'Saludable',
            'Propietario_dni'  => $request->Propietario_dni,
        ]);

        return redirect()->route('mascotas.show', $mascota->ID)
                         ->with('success', 'Mascota registrada correctamente.');
    }
}
