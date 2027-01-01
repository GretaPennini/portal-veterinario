<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ComprobarRol
{
    // Comprobar que el usuario tiene un rol autorizado
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {

        // Obtener el usuario autenticado
        $usuario = $request->user();

        // Impedir el acceso de usuarios no autenticados
        if (!$usuario) {

            return redirect()->guest(route('login'));
        }

        // Obtener el nombre del rol del usuario
        $rolUsuario = $usuario->rol?->nombre;

        // Comprobar el estado de la cuenta y los roles permitidos
        if (!$usuario->activo || !in_array($rolUsuario, $roles, true)) {

            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        // Permitir el acceso
        return $next($request);
    }
}