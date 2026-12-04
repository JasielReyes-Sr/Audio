<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PagoController;

Route::get('/', [LandingController::class, 'index'])->name('landing');
<<<<<<< HEAD
Route::resource('equipos', EquipoController::class)->only(['index']);
Route::resource('equipos', EquipoController::class)->only(['index', 'create', 'store']);
Route::resource('equipos', EquipoController::class)->only(['index', 'create', 'store', 'edit', 'update']);
Route::resource('equipos', EquipoController::class)->except('show');
=======
Route::get('/nuestros-servicios', [LandingController::class, 'servicios'])->name('landing.servicios');
Route::get('/nuestros-paquetes', [LandingController::class, 'paquetes'])->name('landing.paquetes');

Auth::routes(['register' => true, 'reset' => false, 'verify' => false, 'confirm' => false]);

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('pagos', PagoController::class)->except('show');
});
>>>>>>> main
