<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
});

//Página de inicio de sesión
Route::view('/login', 'auth.login')->name('login');