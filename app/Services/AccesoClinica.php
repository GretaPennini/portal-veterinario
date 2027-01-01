<?php

namespace App\Services;

use App\Models\Mascota;
use App\Models\Usuario;

class AccesoClinica
{
    // Obtener la clínica activa a la que pertenece un veterinario.
    public function clinicaVeterinario(Usuario $usuario): ?int
    {
        if (!$usuario->activo || $usuario->rol?->nombre !== 'Veterinario') {
            return null;
        }

        $idClinica = $usuario->veterinario()
                            ->where('activo', true)
                            ->whereHas('clinica', function ($consulta) {
                                $consulta->where('activo', true);
                            })
                            ->value('id_clinica');

        return $idClinica !== null ? (int) $idClinica : null;
    }

    // Comprobar si un veterinario pertenece a una clínica concreta.
    public function esVeterinarioDe(
        Usuario $usuario,
        int $idClinica
    ): bool {
        return $this->clinicaVeterinario($usuario) === $idClinica;
    }

    // Comprobar si un usuario forma parte del personal activo de una clínica.
    public function esPersonalDe(
        Usuario $usuario,
        int $idClinica
    ): bool {
        if (!$usuario->activo || $usuario->rol?->nombre !== 'Personal de clínica') {
            return false;
        }

        return $usuario->personalClinica()
                       ->where('id_clinica', $idClinica)
                       ->where('activo', true)
                       ->whereHas('clinica', function ($consulta) {
                           $consulta->where('activo', true);
                       })
                       ->exists();
    }

    // Comprobar si una clínica dispone de autorización vigente
    // para acceder a la información clínica de una mascota.
    public function tienePermisoVigente(
        Mascota $mascota,
        int $idClinica
    ): bool {
        $fechaActual = now();

        return $mascota->permisos()
                       ->where('id_clinica', $idClinica)
                       ->where('estado', 'Autorizado')
                       ->whereNotNull('fecha_autorizacion')
                       ->where('fecha_autorizacion', '<=', $fechaActual)
                       ->whereNull('fecha_revocacion')
                       ->where(function ($consulta) use ($fechaActual) {

                           $consulta->whereNull('fecha_caducidad')
                                    ->orWhere('fecha_caducidad', '>', $fechaActual);

                       })
                       ->whereHas('clinica', function ($consulta) {
                           $consulta->where('activo', true);
                       })
                       ->exists();
    }

    // Comprobar si un veterinario puede acceder a una mascota.
    public function veterinarioPuedeAcceder(
        Usuario $usuario,
        Mascota $mascota
    ): bool {
        $idClinica = $this->clinicaVeterinario($usuario);

        if ($idClinica === null) {
            return false;
        }

        return $this->tienePermisoVigente(
            $mascota,
            $idClinica
        );
    }
}