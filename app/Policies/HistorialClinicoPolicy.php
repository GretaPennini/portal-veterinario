<?php

namespace App\Policies;

use App\Models\HistorialClinico;
use App\Models\Mascota;
use App\Models\Usuario;
use App\Services\AccesoClinica;

class HistorialClinicoPolicy
{
    public function __construct(
        private AccesoClinica $accesoClinica
    ) {
    }

    // Comprobar si el usuario puede acceder al módulo de historial clínico.
    public function viewAny(Usuario $usuario): bool
    {
        if (!$usuario->can('consultar-historial-clinico')) {
            return false;
        }

        return $usuario->can('gestionar-mascotas')
            || $this->accesoClinica->clinicaVeterinario($usuario) !== null;
    }

    // Comprobar si el usuario puede consultar un registro clínico.
    public function view(
        Usuario $usuario,
        HistorialClinico $historial
    ): bool {
        return $usuario->can('consultar-historial-clinico')
            && $historial->mascota !== null
            && $usuario->can('view', $historial->mascota);
    }

    // Comprobar si el veterinario puede crear un registro clínico
    // para una mascota determinada.
    public function create(
        Usuario $usuario,
        ?Mascota $mascota = null
    ): bool {
        return $mascota !== null
            && $usuario->can('actualizar-historial-clinico')
            && $this->accesoClinica->veterinarioPuedeAcceder(
                $usuario,
                $mascota
            );
    }

    // Comprobar si el veterinario puede modificar un registro propio.
    public function update(
        Usuario $usuario,
        HistorialClinico $historial
    ): bool {
        if (!$usuario->can('actualizar-historial-clinico')) {
            return false;
        }

        if (!$this->accesoClinica->esVeterinarioDe(
            $usuario,
            (int) $historial->id_clinica
        )) {
            return false;
        }

        return $historial->mascota !== null
            && $usuario->veterinario()
                       ->where('id_veterinario', $historial->id_veterinario)
                       ->where('activo', true)
                       ->exists()
            && $this->accesoClinica->veterinarioPuedeAcceder(
                $usuario,
                $historial->mascota
            );
    }

    // Comprobar si el veterinario puede registrar información sanitaria.
    public function registrarActuaciones(
        Usuario $usuario,
        HistorialClinico $historial
    ): bool {
        return $usuario->can('registrar-vacunas-tratamientos')
            && $this->update($usuario, $historial);
    }

    // Impedir la eliminación directa de registros clínicos.
    public function delete(
        Usuario $usuario,
        HistorialClinico $historial
    ): bool {
        return false;
    }
}