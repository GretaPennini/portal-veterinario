<?php

namespace App\Providers;

use App\Models\Usuario;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    // Registrar los servicios de la aplicación.
    public function register(): void
    {
        //
    }

    // Inicializar los servicios de la aplicación.
    public function boot(): void
    {
        // Registrar los permisos generales definidos para cada rol.
        foreach (config('permisos', []) as $permiso => $roles) {

            Gate::define($permiso, function (Usuario $usuario) use ($roles): bool {

                // Impedir el acceso de usuarios desactivados.
                if (!$usuario->activo) {
                    return false;
                }

                // Comprobar si el rol dispone del permiso solicitado.
                return in_array(
                    $usuario->rol?->nombre,
                    $roles,
                    true
                );

            });

        }
    }
}