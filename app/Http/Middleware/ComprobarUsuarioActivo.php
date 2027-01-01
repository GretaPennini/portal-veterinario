<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ComprobarUsuarioActivo
{
    // Impedir el acceso de usuarios con cuentas desactivadas
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && !Auth::user()->activo) {

            // Cerrar la sesión del usuario
            Auth::logout();

            // Invalidar la sesión anterior
            $request->session()->invalidate();

            // Regenerar el token de protección CSRF
            $request->session()->regenerateToken();

            // Redirigir al formulario de inicio de sesión
            return redirect()
                ->route('login')
                ->with('error', 'Tu cuenta no está disponible.');

        }

        // Continuar con la petición
        return $next($request);
    }
}