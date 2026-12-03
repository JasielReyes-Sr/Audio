<?php

use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::resource('equipos', EquipoController::class)->only(['index']);
Route::resource('equipos', EquipoController::class)->only(['index', 'create', 'store']);
Route::resource('equipos', EquipoController::class)->only(['index', 'create', 'store', 'edit', 'update']);
Route::resource('equipos', EquipoController::class)->except('show');