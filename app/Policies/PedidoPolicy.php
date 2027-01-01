<?php

namespace App\Policies;

use App\Models\Clinica;
use App\Models\Pedido;
use App\Models\Usuario;
use App\Services\AccesoClinica;

class PedidoPolicy
{
    public function __construct(
        private AccesoClinica $accesoClinica
    ) {
    }

    // Comprobar si el usuario puede gestionar los pedidos de una clínica.
    private function puedeGestionarClinica(
        Usuario $usuario,
        int $idClinica
    ): bool {
        return $usuario->can('gestionar-tienda')
            && (
                $usuario->rol?->nombre === 'Administrador'
                || $this->accesoClinica->esPersonalDe(
                    $usuario,
                    $idClinica
                )
            );
    }

    // Comprobar si el usuario puede acceder al módulo de pedidos.
    public function viewAny(Usuario $usuario): bool
    {
        return $usuario->can('consultar-pedidos-propios')
            || $usuario->can('gestionar-tienda');
    }

    // Comprobar si el usuario puede consultar un pedido concreto.
    public function view(
        Usuario $usuario,
        Pedido $pedido
    ): bool {
        // El propietario puede consultar sus propios pedidos.
        if ($usuario->can('consultar-pedidos-propios')) {

            return (int) $usuario->id_usuario === (int) $pedido->id_usuario;

        }

        // El personal solo puede consultar pedidos de sus clínicas.
        return $this->puedeGestionarClinica(
            $usuario,
            (int) $pedido->id_clinica
        );
    }

    // Comprobar si un propietario puede realizar un pedido.
    public function create(
        Usuario $usuario,
        ?Clinica $clinica = null
    ): bool {
        return $usuario->can('realizar-pedidos')
            && $clinica !== null
            && $clinica->activo;
    }

    // Comprobar si el personal puede gestionar un pedido recibido.
    public function update(
        Usuario $usuario,
        Pedido $pedido
    ): bool {
        return $this->puedeGestionarClinica(
            $usuario,
            (int) $pedido->id_clinica
        );
    }

    // Impedir la eliminación directa de pedidos.
    public function delete(
        Usuario $usuario,
        Pedido $pedido
    ): bool {
        return false;
    }
}