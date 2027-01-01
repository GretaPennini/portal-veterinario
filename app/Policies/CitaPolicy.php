<?php

namespace App\Policies;

use App\Models\Cita;
use App\Models\Clinica;
use App\Models\Mascota;
use App\Models\Usuario;
use App\Services\AccesoClinica;

class CitaPolicy
{
    public function __construct(
        private AccesoClinica $accesoClinica
    ) {}

    // Comprobar si el usuario es propietario de la mascota
    private function esPropietario(Usuario $usuario, Mascota $mascota): bool
    {
        return $usuario->can('gestionar-mascotas')
            && $usuario->id_usuario === $mascota->id_usuario;
    }

    // Consultar el listado de citas
    public function viewAny(Usuario $usuario): bool
    {
        return $usuario->can('gestionar-citas');
    }

    // Consultar una cita concreta
    public function view(Usuario $usuario, Cita $cita): bool
    {
        if (!$usuario->can('gestionar-citas')) {
            return false;
        }

        // El propietario puede consultar las citas de sus mascotas
        if ($cita->mascota && $this->esPropietario($usuario, $cita->mascota)) {
            return true;
        }

        // El veterinario puede consultar las citas que tiene asignadas
        if ($this->accesoClinica->esVeterinarioDe($usuario, $cita->id_clinica)) {
            return $usuario->veterinario()
                ->where('id_veterinario', $cita->id_veterinario)
                ->where('activo', true)
                ->exists();
        }

        // El personal puede consultar las citas de su clínica
        return $this->accesoClinica->esPersonalDe(
            $usuario,
            $cita->id_clinica
        );
    }

    // Crear una cita
    public function create(
        Usuario $usuario,
        ?Mascota $mascota = null,
        ?Clinica $clinica = null
    ): bool {
        if (!$usuario->can('gestionar-citas')
            || !$mascota
            || !$clinica
            || !$mascota->activo
            || !$clinica->activo) {
            return false;
        }

        // El propietario puede solicitar cita en cualquier clínica activa
        if ($this->esPropietario($usuario, $mascota)) {
            return true;
        }

        // Los profesionales pueden gestionar citas de pacientes autorizados
        return (
            $this->accesoClinica->esVeterinarioDe($usuario, $clinica->id_clinica)
            || $this->accesoClinica->esPersonalDe($usuario, $clinica->id_clinica)
        ) && $this->accesoClinica->tienePermisoVigente(
            $mascota,
            $clinica->id_clinica
        );
    }

    // Gestionar una cita existente que todavía no ha finalizado
    public function update(Usuario $usuario, Cita $cita): bool
    {
        return $this->view($usuario, $cita)
            && in_array($cita->estado, ['Pendiente', 'Confirmada'], true);
    }

    // Las citas se cancelan, no se eliminan físicamente
    public function delete(Usuario $usuario, Cita $cita): bool
    {
        return false;
    }
}