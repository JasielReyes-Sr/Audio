<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\EquipoController;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Auth::routes(['register' => true, 'reset' => false, 'verify' => false, 'confirm' => false]);

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


    Route::resource('equipos', EquipoController::class);
});