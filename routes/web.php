<?php

use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\admin\EjercicioController;
use App\Http\Controllers\admin\EstudioController;
use App\Http\Controllers\admin\ProyectoController;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('welcome.home');
})->name('home');

//========= Autenticación de rutas (login, register, logout)
Auth::routes(['register' => false]);

//========= Proteges las rutas de registro para usuarios no logueados
Route::middleware('auth')->group(function () {
    Route::get('register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);
});



Route::resource('ejercicios', EjercicioController::class)->only(['index', 'show']);

Route::resource('estudios', EstudioController::class)->only(['index', 'show']);

Route::resource('proyectos', ProyectoController::class)->only(['index', 'show']);

//Route::resource('contacto', ContactController::class)->only(['create', 'store'])->middleware(middleware:'honeypot');
// Declaras tu ruta procesar formulario de contactos


Route::get('contacto', [ContactController::class, 'create'])->name('contacto.create');
Route::post('contacto', [ContactController::class, 'store'])->name('contacto.store')->middleware(middleware:'honeypot');