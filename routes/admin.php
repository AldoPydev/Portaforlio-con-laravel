<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\EjercicioController;
use App\Http\Controllers\admin\EstudioController;
use App\Http\Controllers\admin\ProyectoController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\ContactController;


Route::resource('dashboard', DashboardController::class);

// Declaras tu ruta personalizada 
Route::get('ejercicios/index', [EjercicioController::class, 'ejercicio_table'])->name('ejercicios.explorar');
Route::resource('ejercicios', EjercicioController::class)->except(['index', 'show']);

// Declaras tu ruta personalizada 
Route::get('estudios/index', [EstudioController::class, 'estudio_table'])->name('estudios.explorar');
Route::resource('estudios', EstudioController::class)->except(['index', 'show']);

// Declaras tu ruta personalizada 
Route::get('proyectos/index', [ProyectoController::class, 'proyecto_table'])->name('proyectos.explorar');
Route::resource('proyectos', ProyectoController::class)->except(['index', 'show']);

Route::resource('users', UserController::class);

Route::resource('contacto', ContactController::class)->except(['create', 'store']);

