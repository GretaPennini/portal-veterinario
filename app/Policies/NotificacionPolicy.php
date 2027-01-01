<?php

namespace App\Policies;

use App\Models\Notificacion;
use App\Models\Usuario;

class NotificacionPolicy
{
    // Consultar el listado de notificaciones
    public function viewAny(Usuario $usuario): bool
    {
        return $usuario->can('consultar-notificaciones');
    }

    // Consultar exclusivamente las notificaciones propias
    public function view(Usuario $usuario, Notificacion $notificacion): bool
    {
        return $usuario->can('consultar-notificaciones')
            && $usuario->id_usuario === $notificacion->id_usuario;
    }

    // Las notificaciones se generan desde el sistema
    public function create(Usuario $usuario): bool
    {
        return false;
    }

    // Marcar una notificación propia como leída
    public function marcarComoLeida(
        Usuario $usuario,
        Notificacion $notificacion
    ): bool {
        return $this->view($usuario, $notificacion);
    }

    // Impedir modificaciones genéricas de las notificaciones
    public function update(Usuario $usuario, Notificacion $notificacion): bool
    {
        return false;
    }

    // Impedir la eliminación directa de las notificaciones
    public function delete(Usuario $usuario, Notificacion $notificacion): bool
    {
        return false;
    }
}