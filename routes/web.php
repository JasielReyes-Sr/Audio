<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\PagoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::resource('pagos', PagoController::class)->except('show');