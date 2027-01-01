<?php

namespace App\Policies;

use App\Models\Clinica;
use App\Models\Mascota;
use App\Models\PermisoClinica;
use App\Models\Usuario;
use App\Services\AccesoClinica;

class PermisoClinicaPolicy
{
    public function __construct(
        private AccesoClinica $accesoClinica
    ) {}

    // Comprobar si el usuario puede decidir sobre los permisos de la mascota
    private function esPropietario(Usuario $usuario, Mascota $mascota): bool
    {
        return $usuario->can('gestionar-permisos-clinicas')
            && $usuario->id_usuario === $mascota->id_usuario;
    }

    // Consultar el listado de permisos
    public function viewAny(Usuario $usuario): bool
    {
        return $usuario->can('gestionar-permisos-clinicas')
            || (
                $usuario->can('solicitar-acceso-clinico')
                && $this->accesoClinica->clinicaVeterinario($usuario) !== null
            );
    }

    // Consultar un permiso concreto
    public function view(Usuario $usuario, PermisoClinica $permiso): bool
    {
        if ($permiso->mascota
            && $this->esPropietario($usuario, $permiso->mascota)) {
            return true;
        }

        return $usuario->can('solicitar-acceso-clinico')
            && $this->accesoClinica->esVeterinarioDe(
                $usuario,
                $permiso->id_clinica
            );
    }

    // Crear una autorización o solicitar acceso
    public function create(
        Usuario $usuario,
        ?Mascota $mascota = null,
        ?Clinica $clinica = null
    ): bool {
        if (!$mascota
            || !$clinica
            || !$mascota->activo
            || !$clinica->activo) {
            return false;
        }

        // El propietario puede conceder permisos sobre sus mascotas
        if ($this->esPropietario($usuario, $mascota)) {
            return true;
        }

        // El veterinario puede solicitar acceso para su propia clínica
        return $usuario->can('solicitar-acceso-clinico')
            && $this->accesoClinica->esVeterinarioDe(
                $usuario,
                $clinica->id_clinica
            );
    }

    // Autorizar el acceso al historial clínico
    public function autorizar(Usuario $usuario, PermisoClinica $permiso): bool
    {
        return $permiso->mascota
            && $permiso->mascota->activo
            && $permiso->clinica
            && $permiso->clinica->activo
            && $this->esPropietario($usuario, $permiso->mascota)
            && $permiso->estado === 'Pendiente';
    }

    // Revocar una autorización
    public function revocar(Usuario $usuario, PermisoClinica $permiso): bool
    {
        return $permiso->mascota
            && $this->esPropietario($usuario, $permiso->mascota)
            && $permiso->estado === 'Autorizado';
    }

    // Rechazar una solicitud de acceso
    public function rechazar(Usuario $usuario, PermisoClinica $permiso): bool
    {
        return $permiso->mascota
            && $this->esPropietario($usuario, $permiso->mascota)
            && $permiso->estado === 'Pendiente';
    }

    // Impedir modificaciones genéricas de los permisos
    public function update(Usuario $usuario, PermisoClinica $permiso): bool
    {
        return false;
    }

    // Conservar los permisos para mantener su trazabilidad
    public function delete(Usuario $usuario, PermisoClinica $permiso): bool
    {
        return false;
    }
}