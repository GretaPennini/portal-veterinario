<?php

namespace App\Services;

use App\Models\Usuario;
use Illuminate\Support\Facades\DB;

class PreferenciasNotificaciones
{
    //Recupera las preferencias del usuario.
    public function obtener(Usuario $usuario): array
    {
        $guardadas = $usuario->preferenciasNotificaciones()
            ->get()
            ->keyBy(
                fn ($preferencia) =>
                    $preferencia->tipo . ':' . $preferencia->antelacion_horas
            );

        $preferencias = [
            'recordatorios' => [],
            'inmediatas' => [],
        ];

        //Recupera las preferencias de los recordatorios programados.
        foreach (config('notificaciones.recordatorios') as $tipo => $nombre) {

            foreach (config('notificaciones.antelaciones') as $horas => $texto) {

                $guardada = $guardadas->get($tipo . ':' . $horas);

                $preferencias['recordatorios'][$tipo][$horas] =
                    $guardada?->activo ?? in_array(
                        $horas,
                        config('notificaciones.antelaciones_predeterminadas'),
                        true
                    );
            }
        }

        //Recupera las preferencias de las notificaciones inmediatas.
        foreach (config('notificaciones.inmediatas') as $tipo => $nombre) {

            $guardada = $guardadas->get($tipo . ':0');

            $preferencias['inmediatas'][$tipo] =
                $guardada?->activo ??
                config('notificaciones.inmediatas_activadas');
        }

        return $preferencias;
    }

    //Guarda las preferencias seleccionadas por el usuario.
    public function guardar(
        Usuario $usuario,
        array $recordatorios,
        array $inmediatas
    ): void {

        DB::transaction(function () use (
            $usuario,
            $recordatorios,
            $inmediatas
        ) {

            //Guarda los recordatorios programados.
            foreach (config('notificaciones.recordatorios') as $tipo => $nombre) {

                $seleccionadas = array_map(
                    'intval',
                    $recordatorios[$tipo] ?? []
                );

                foreach (config('notificaciones.antelaciones') as $horas => $texto) {

                    $usuario->preferenciasNotificaciones()->updateOrCreate(
                        [
                            'tipo' => $tipo,
                            'antelacion_horas' => $horas,
                        ],
                        [
                            'activo' => in_array(
                                $horas,
                                $seleccionadas,
                                true
                            ),
                        ]
                    );
                }
            }

            //Guarda las notificaciones inmediatas.
            foreach (config('notificaciones.inmediatas') as $tipo => $nombre) {

                $usuario->preferenciasNotificaciones()->updateOrCreate(
                    [
                        'tipo' => $tipo,
                        'antelacion_horas' => 0,
                    ],
                    [
                        'activo' => in_array(
                            $tipo,
                            $inmediatas,
                            true
                        ),
                    ]
                );
            }
        });
    }
}