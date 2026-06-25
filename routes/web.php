<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\PropietarioController;
use App\Http\Controllers\FichaClinicaController;

Route::get('/', fn() => redirect()->route('login'));

Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/pacientes',        [MascotaController::class, 'index'])->name('pacientes.index');
    Route::get('/mascotas/crear',   [MascotaController::class, 'create'])->name('mascotas.create');
    Route::post('/mascotas',        [MascotaController::class, 'store'])->name('mascotas.store');
    Route::get('/mascotas/{id}',    [MascotaController::class, 'show'])->name('mascotas.show');

    Route::get('/propietarios',         [PropietarioController::class, 'index'])->name('propietarios.index');
    Route::get('/propietarios/crear',   [PropietarioController::class, 'create'])->name('propietarios.create');
    Route::post('/propietarios',        [PropietarioController::class, 'store'])->name('propietarios.store');
    Route::get('/propietarios/{dni}',   [PropietarioController::class, 'show'])->name('propietarios.show');

    Route::get('/mascotas/{id}/historia',      [FichaClinicaController::class, 'index'])->name('fichas.index');
    Route::get('/mascotas/{id}/fichas/crear',  [FichaClinicaController::class, 'create'])->name('fichas.create');
    Route::post('/mascotas/{id}/fichas',       [FichaClinicaController::class, 'store'])->name('fichas.store');
});
