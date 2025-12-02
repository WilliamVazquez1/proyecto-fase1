<?php

use Illuminate\Support\Facades\Route;
use App\Models\Rol;
use App\Models\Usuario;
use App\Models\Proyecto;
use App\Models\Presupuesto;
use Illuminate\Support\Facades\Hash;

// Controladores
use App\Http\Controllers\PresupuestoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\SensorSimulacionController;
use App\Http\Controllers\Proyecto3DController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\GaleriaController;

// --- Rutas de Presupuestos ---
Route::resource('presupuestos', PresupuestoController::class);

// --- Home ---
Route::get('/home', function() {
    return view('home');
})->middleware('auth')->name('home');

// --- Rutas de autenticación ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- Rutas de Proyectos (solo autenticados) ---
Route::middleware(['auth'])->group(function () {
    Route::resource('proyectos', ProyectoController::class);
});

// --- Simulación de sensores ---
Route::get('/simulacion', [SensorSimulacionController::class, 'index']);

// --- Proyecto 3D ---
Route::get('/proyecto-3d/{id}', [Proyecto3DController::class, 'show'])->name('presupuesto.3d');

// --- Página pública de proyectos ---
Route::get('/portafolio', [ProyectoController::class, 'public'])->name('proyectos.public');
Route::get('/portafolio/{id}', [ProyectoController::class, 'publicShow'])->name('proyectos.public.show');

// --- Blog ---
Route::get('/blog', [BlogController::class, 'public'])->name('blog.public');

// --- Galería ---
Route::get('/galeria', [GaleriaController::class, 'public'])->name('galeria.public');
