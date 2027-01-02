<?php

return [

    //Tipos de recordatorios programados
    'recordatorios' => [
        'citas' => 'Citas veterinarias',
        'vacunas' => 'Vacunaciones',
        'desparasitaciones' => 'Desparasitaciones',
        'tratamientos' => 'Revisiones de tratamientos',
    ],

    //Intervalos de antelación expresados en horas
    'antelaciones' => [
        360 => '15 días',
        168 => '7 días',
        72 => '72 horas',
        48 => '48 horas',
        24 => '24 horas',
    ],

    //Recordatorios activados por defecto
    'antelaciones_predeterminadas' => [
        168,
        24,
    ],

    //Tipos de avisos inmediatos
    'inmediatas' => [
        'pedidos' => 'Cambios de estado de pedidos',
        'permisos_clinicas' => 'Solicitudes y cambios de permisos clínicos',
        'comunicaciones_veterinario' => 'Comunicaciones del veterinario',
        'cambios_citas' => 'Confirmaciones y cambios de citas',
    ],

    //Activar inicialmente los avisos inmediatos
    'inmediatas_activadas' => true,
];