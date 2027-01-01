<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PanelController extends Controller
{
    // Redirigir al usuario al panel correspondiente a su rol
    public function index(Request $request): RedirectResponse
    {
        $rol = $request->user()->rol?->nombre;

        return match ($rol) {

            'Administrador' => redirect()->route('panel.administrador'),

            'Veterinario' => redirect()->route('panel.veterinario'),

            'Personal de clínica' => redirect()->route('panel.personal'),

            'Dueño' => redirect()->route('panel.propietario'),

            default => abort(403, 'No tienes un rol autorizado.'),

        };
    }
}