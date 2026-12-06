<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\PaqueteController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\PagoController;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/nuestros-servicios', [LandingController::class, 'servicios'])->name('landing.servicios');
Route::get('/nuestros-paquetes', [LandingController::class, 'paquetes'])->name('landing.paquetes');

Auth::routes(['register' => true, 'reset' => false, 'verify' => false, 'confirm' => false]);

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('equipos', EquipoController::class);
    Route::resource('clientes', ClienteController::class);
    Route::resource('servicios', ServicioController::class);
    Route::resource('paquetes', PaqueteController::class)->except('show');
    Route::patch('proyectos/{proyecto}/estado', [ProyectoController::class, 'cambiarEstado'])->name('proyectos.estado');
    Route::resource('proyectos', ProyectoController::class);
    Route::resource('pagos', PagoController::class)->except('show');
});