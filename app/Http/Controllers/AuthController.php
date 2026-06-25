<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('pacientes.index');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'dni'   => 'required|integer',
            'clave' => 'required|string',
        ]);

        $veterinario = \App\Models\Veterinario::where('dni', $request->dni)->first();

        if (!$veterinario || !Hash::check($request->clave, $veterinario->Clave)) {
            return back()->withErrors(['dni' => 'DNI o contraseña incorrectos.'])->withInput();
        }

        Auth::login($veterinario);
        $request->session()->regenerate();

        return redirect()->route('pacientes.index');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
