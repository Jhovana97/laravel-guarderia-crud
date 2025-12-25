<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\NinoController;
use App\Http\Controllers\ActividadController;
use App\Http\Controllers\TipoActividadController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas para tutores
Route::resource('tutores', TutorController::class);

// Rutas para niños
Route::resource('ninos', NinoController::class);

// Rutas para actividades
Route::resource('actividades', ActividadController::class);

Route::resource('tipos-actividad', TipoActividadController::class);
