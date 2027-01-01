<?php

namespace App\Policies;

use App\Models\Clinica;
use App\Models\Producto;
use App\Models\Usuario;
use App\Services\AccesoClinica;

class ProductoPolicy
{
    public function __construct(
        private AccesoClinica $accesoClinica
    ) {
    }

    // Comprobar si el usuario puede gestionar la tienda de una clínica.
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

    // Comprobar si puede acceder al catálogo de productos.
    public function viewAny(Usuario $usuario): bool
    {
        return $usuario->can('consultar-catalogo');
    }

    // Comprobar si puede consultar un producto concreto.
    public function view(
        Usuario $usuario,
        Producto $producto
    ): bool {
        // Los gestores pueden consultar los productos que administran.
        if ($this->puedeGestionarClinica(
            $usuario,
            (int) $producto->id_clinica
        )) {
            return true;
        }

        // Los demás usuarios solo pueden consultar productos disponibles.
        return $usuario->can('consultar-catalogo')
            && $producto->activo
            && $producto->clinica?->activo === true;
    }

    // Comprobar si puede crear un producto en una clínica determinada.
    public function create(
        Usuario $usuario,
        ?Clinica $clinica = null
    ): bool {
        return $clinica !== null
            && $clinica->activo
            && $this->puedeGestionarClinica(
                $usuario,
                (int) $clinica->id_clinica
            );
    }

    // Comprobar si puede modificar un producto.
    public function update(
        Usuario $usuario,
        Producto $producto
    ): bool {
        return $this->puedeGestionarClinica(
            $usuario,
            (int) $producto->id_clinica
        );
    }

    // Comprobar si puede dar de baja un producto.
    public function delete(
        Usuario $usuario,
        Producto $producto
    ): bool {
        return $this->update($usuario, $producto);
    }
}