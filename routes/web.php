<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutenticacionController;

//Página de inicio del portal
Route::view('/', 'inicio')->name('inicio');

//Rutas para usuarios no autenticados
Route::middleware('guest')->group(function () {

    //Mostrar el formulario de inicio de sesión
    Route::get('/login', [AutenticacionController::class, 'mostrarLogin'])
        ->name('login');

    //Procesar el inicio de sesión
    Route::post('/login', [AutenticacionController::class, 'login'])
        ->name('login.procesar');

    //Mostrar el formulario de registro
    Route::get('/registro', [AutenticacionController::class, 'mostrarRegistro'])
        ->name('registro');

    //Procesar el registro de propietarios
    Route::post('/registro', [AutenticacionController::class, 'registro'])
        ->middleware('throttle:10,1')
        ->name('registro.procesar');
});

// Rutas para usuarios autenticados
Route::middleware('auth')->group(function () {

    //Cerrar la sesión del usuario
    Route::post('/logout', [AutenticacionController::class, 'logout'])
        ->name('logout');

});