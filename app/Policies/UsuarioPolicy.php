<?php

namespace App\Policies;

use App\Models\Usuario;

class UsuarioPolicy
{
    // Consultar el listado administrativo de usuarios
    public function viewAny(Usuario $usuario): bool
    {
        return $usuario->can('gestionar-usuarios-roles');
    }

    // Consultar un perfil propio o una ficha administrativa
    public function view(Usuario $usuario, Usuario $cuenta): bool
    {
        return (
            $usuario->can('gestionar-perfil')
            && $usuario->id_usuario === $cuenta->id_usuario
        ) || $usuario->can('gestionar-usuarios-roles');
    }

    // Crear usuarios desde el panel de administración
    public function create(Usuario $usuario): bool
    {
        return $usuario->can('gestionar-usuarios-roles');
    }

    // Modificar exclusivamente el perfil propio
    public function update(Usuario $usuario, Usuario $cuenta): bool
    {
        return $usuario->can('gestionar-perfil')
            && $usuario->id_usuario === $cuenta->id_usuario;
    }

    // Cambiar la fotografía del perfil propio
    public function cambiarFotografia(
        Usuario $usuario,
        Usuario $cuenta
    ): bool {
        return $this->update($usuario, $cuenta);
    }

    // Cambiar la contraseña de la cuenta propia
    public function cambiarContrasena(
        Usuario $usuario,
        Usuario $cuenta
    ): bool {
        return $this->update($usuario, $cuenta);
    }

    // Gestionar administrativamente otras cuentas
    public function administrar(Usuario $usuario, Usuario $cuenta): bool
    {
        return $usuario->can('gestionar-usuarios-roles')
            && $usuario->id_usuario !== $cuenta->id_usuario;
    }

    // Las cuentas se desactivan en lugar de eliminarse físicamente
    public function delete(Usuario $usuario, Usuario $cuenta): bool
    {
        return false;
    }
}