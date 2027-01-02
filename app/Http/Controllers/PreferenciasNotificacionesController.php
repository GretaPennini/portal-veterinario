<?php

namespace App\Http\Controllers;

use App\Services\PreferenciasNotificaciones;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class PreferenciasNotificacionesController extends Controller
{
    //Actualiza las preferencias de notificaciones del usuario.
    public function actualizar(
        Request $request,
        PreferenciasNotificaciones $servicio
    ) {

        //Obtiene el usuario autenticado.
        $usuario = $request->user();

        //Comprueba que tiene permiso para modificar su perfil.
        Gate::authorize('update', $usuario);

        //Obtiene las opciones permitidas.
        $tiposRecordatorios = array_keys(
            config('notificaciones.recordatorios')
        );

        $antelaciones = array_keys(
            config('notificaciones.antelaciones')
        );

        $tiposInmediatas = array_keys(
            config('notificaciones.inmediatas')
        );

        //Valida las preferencias recibidas.
        $datos = $request->validateWithBag('notificaciones', [

            'recordatorios' => [
                'sometimes',
                'array:' . implode(',', $tiposRecordatorios),
            ],

            'recordatorios.*' => [
                'array',
            ],

            'recordatorios.*.*' => [
                'required',
                'integer',
                Rule::in($antelaciones),
            ],

            'inmediatas' => [
                'sometimes',
                'array',
            ],

            'inmediatas.*' => [
                'required',
                'string',
                Rule::in($tiposInmediatas),
            ],

        ]);

        //Guarda únicamente las preferencias del usuario autenticado.
        $servicio->guardar(
            $usuario,
            $datos['recordatorios'] ?? [],
            $datos['inmediatas'] ?? []
        );

        //Regresa al apartado de notificaciones.
        return redirect()
            ->route('perfil', ['seccion' => 'notificaciones'])
            ->with(
                'success',
                'Tus preferencias de notificaciones se han actualizado correctamente.'
            );
    }
}