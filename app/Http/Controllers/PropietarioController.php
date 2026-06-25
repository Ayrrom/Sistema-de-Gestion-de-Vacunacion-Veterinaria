<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Propietario;

class PropietarioController extends Controller
{
    public function index(Request $request)
    {
        $query = Propietario::withCount('mascotas');

        if ($request->filled('buscar')) {
            $query->where('dni', 'like', '%' . $request->buscar . '%')
                  ->orWhere('Nombre', 'like', '%' . $request->buscar . '%');
        }

        $propietarios = $query->get();

        return view('propietarios.index', compact('propietarios'));
    }

    public function show($dni)
    {
        $propietario = Propietario::with(['mascotas.fichasClinicas' => function ($q) {
            $q->orderBy('fecha_consulta', 'desc');
        }])->where('dni', $dni)->firstOrFail();

        return view('propietarios.show', compact('propietario'));
    }

    public function create()
    {
        return view('propietarios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'dni'      => 'required|integer|unique:propietarios,dni',
            'Nombre'   => 'required|string|max:45',
            'Telefono' => 'required|string|max:45',
            'Calle'    => 'required|string|max:45',
            'Altura'   => 'required|string|max:45',
            'Localidad'=> 'required|string|max:45',
        ]);

        Propietario::create([
            'dni'       => $request->dni,
            'Nombre'    => $request->Nombre,
            'Telefono'  => $request->Telefono,
            'Calle'     => $request->Calle,
            'Altura'    => $request->Altura,
            'Localidad' => $request->Localidad,
        ]);

        return redirect()->route('propietarios.index')
                         ->with('success', 'Propietario registrado correctamente.');
    }
}
