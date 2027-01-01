<?php

use App\Http\Controllers\AutenticacionController;
use App\Http\Controllers\PanelController;
use Illuminate\Support\Facades\Route;

// Página de inicio del portal
Route::view('/', 'inicio')->name('inicio');

// Rutas para usuarios no autenticados
Route::middleware('guest')->group(function () {

    // Formulario de inicio de sesión
    Route::get('/login', [AutenticacionController::class, 'mostrarLogin'])
        ->name('login');

    // Procesar el inicio de sesión
    Route::post('/login', [AutenticacionController::class, 'login'])
        ->name('login.procesar');

    // Formulario de registro
    Route::get('/registro', [AutenticacionController::class, 'mostrarRegistro'])
        ->name('registro');

    // Procesar el registro de propietarios
    Route::post('/registro', [AutenticacionController::class, 'registro'])
        ->middleware('throttle:10,1')
        ->name('registro.procesar');

});

// Rutas para usuarios autenticados
Route::middleware('auth')->group(function () {

    // Redirección al panel correspondiente al rol
    Route::get('/panel', [PanelController::class, 'index'])
        ->name('panel');

    // Panel de administración
    Route::view('/panel/administracion', 'paneles.index', [
        'tituloPanel' => 'Panel de administración',
    ])
        ->middleware('rol:Administrador')
        ->name('panel.administrador');

    // Panel veterinario
    Route::view('/panel/veterinario', 'paneles.index', [
        'tituloPanel' => 'Panel veterinario',
    ])
        ->middleware('rol:Veterinario')
        ->name('panel.veterinario');

    // Panel del personal de clínica
    Route::view('/panel/personal-clinica', 'paneles.index', [
        'tituloPanel' => 'Panel del personal de clínica',
    ])
        ->middleware('rol:Personal de clínica')
        ->name('panel.personal');

    // Panel del propietario de mascotas
    Route::view('/panel/propietario', 'paneles.index', [
        'tituloPanel' => 'Panel del propietario',
    ])
        ->middleware('rol:Dueño')
        ->name('panel.propietario');

    // Cerrar la sesión del usuario
    Route::post('/logout', [AutenticacionController::class, 'logout'])
        ->name('logout');

});