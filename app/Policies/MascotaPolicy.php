<?php

namespace App\Policies;

use App\Models\Mascota;
use App\Models\Usuario;
use App\Services\AccesoClinica;

class MascotaPolicy
{
    public function __construct(
        private AccesoClinica $accesoClinica
    ) {
    }

    // Comprobar si el usuario puede acceder a un listado de mascotas.
    public function viewAny(Usuario $usuario): bool
    {
        return $usuario->can('gestionar-mascotas')
            || (
                $usuario->can('consultar-historial-clinico')
                && $this->accesoClinica->clinicaVeterinario($usuario) !== null
            );
    }

    // Comprobar si el usuario puede consultar una mascota concreta.
    public function view(
        Usuario $usuario,
        Mascota $mascota
    ): bool {
        // El propietario puede consultar sus propias mascotas.
        if ($usuario->can('gestionar-mascotas')) {

            return (int) $usuario->id_usuario === (int) $mascota->id_usuario;

        }

        // El veterinario necesita una autorización vigente.
        return $usuario->can('consultar-historial-clinico')
            && $this->accesoClinica->veterinarioPuedeAcceder(
                $usuario,
                $mascota
            );
    }

    // Solo los propietarios pueden registrar sus mascotas.
    public function create(Usuario $usuario): bool
    {
        return $usuario->can('gestionar-mascotas');
    }

    // El propietario solo puede modificar sus propias mascotas.
    public function update(
        Usuario $usuario,
        Mascota $mascota
    ): bool {
        return $usuario->can('gestionar-mascotas')
            && (int) $usuario->id_usuario === (int) $mascota->id_usuario;
    }

    // El propietario solo puede dar de baja sus propias mascotas.
    public function delete(
        Usuario $usuario,
        Mascota $mascota
    ): bool {
        return $usuario->can('gestionar-mascotas')
            && (int) $usuario->id_usuario === (int) $mascota->id_usuario;
    }
}