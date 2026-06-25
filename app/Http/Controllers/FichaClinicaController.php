<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FichaClinica;
use App\Models\Mascota;
use Illuminate\Support\Facades\Auth;

class FichaClinicaController extends Controller
{
    public function index($mascotaId)
    {
        $mascota = Mascota::findOrFail($mascotaId);
        $fichas  = FichaClinica::where('Mascota_ID', $mascotaId)
                               ->orderBy('fecha_consulta', 'desc')
                               ->get();

        return view('fichas.index', compact('mascota', 'fichas'));
    }

    public function create($mascotaId)
    {
        $mascota = Mascota::with('propietario')->findOrFail($mascotaId);
        return view('fichas.create', compact('mascota'));
    }

    public function store(Request $request, $mascotaId)
    {
        $request->validate([
            'fecha_consulta' => 'required|date',
            'Temperatura'    => 'nullable|string|max:45',
            'Pulso'          => 'nullable|string|max:45',
            'FC'             => 'nullable|string|max:45',
            'FR'             => 'nullable|string|max:45',
        ]);

        FichaClinica::create([
            'fecha_consulta'      => $request->fecha_consulta,
            'MedicoVeterinario'   => Auth::user()->Nombre,
            'Anamnesis'           => $request->Anamnesis,
            'Hidratacion'         => $request->Hidratacion,
            'Vacuna'              => $request->Vacuna,
            'EsquemaCompleto'     => $request->EsquemaCompleto === 'si' ? 1 : 0,
            'UltimaDesparasitacion'=> $request->UltimaDesparasitacion,
            'ExamenFisico'        => $request->ExamenFisico,
            'ExamenFisiologico'   => $request->ExamenFisiologico,
            'FC'                  => $request->FC,
            'FR'                  => $request->FR,
            'TLLC'                => $request->TLLC,
            'Pulso'               => $request->Pulso,
            'Temperatura'         => $request->Temperatura,
            'RelacionAlEntorno'   => $request->RelacionAlEntorno,
            'Mascota_ID'          => $mascotaId,
        ]);

        $mascota = Mascota::findOrFail($mascotaId);
        if ($request->filled('Estado')) {
            $mascota->update(['Estado' => $request->Estado]);
        }

        return redirect()->route('fichas.index', $mascotaId)
                         ->with('success', 'Ficha clínica registrada correctamente.');
    }
}
