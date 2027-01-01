<?php

use App\Http\Middleware\ComprobarRol;
use App\Http\Middleware\ComprobarUsuarioActivo;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))

    // Configuración de las rutas de la aplicación
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    // Configuración de los middleware
    ->withMiddleware(function (Middleware $middleware): void {

        // Comprobar que los usuarios autenticados mantienen su cuenta activa
        $middleware->web(append: [
            ComprobarUsuarioActivo::class,
        ]);

        // Alias del middleware de control de roles
        $middleware->alias([
            'rol' => ComprobarRol::class,
        ]);

        // Redirigir al login cuando sea necesario autenticarse
        $middleware->redirectGuestsTo(
            fn (Request $request) => route('login')
        );

        // Redirigir al inicio a los usuarios que ya estén autenticados
        $middleware->redirectUsersTo(
            fn (Request $request) => route('inicio')
        );

    })

    // Configuración de las respuestas de error
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

    })->create();