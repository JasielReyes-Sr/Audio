<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\PagoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/nuestros-servicios', [LandingController::class, 'servicios'])->name('landing.servicios');
Route::get('/nuestros-paquetes', [LandingController::class, 'paquetes'])->name('landing.paquetes');
Route::resource('pagos', PagoController::class)->except('show');