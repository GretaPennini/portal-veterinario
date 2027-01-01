<?php

return [

    // Administración de la plataforma
    'gestionar-usuarios-roles' => [
        'Administrador',
    ],

    'gestionar-clinicas-personal' => [
        'Administrador',
    ],

    'consultar-registro-accesos' => [
        'Administrador',
    ],

    // Gestión de mascotas
    'gestionar-mascotas' => [
        'Dueño',
    ],

    // Permisos de acceso entre clínicas
    'gestionar-permisos-clinicas' => [
        'Dueño',
    ],

    'solicitar-acceso-clinico' => [
        'Veterinario',
    ],

    // Citas veterinarias
    'gestionar-citas' => [
        'Dueño',
        'Veterinario',
        'Personal de clínica',
    ],

    // Información clínica
    'consultar-historial-clinico' => [
        'Dueño',
        'Veterinario',
    ],

    'actualizar-historial-clinico' => [
        'Veterinario',
    ],

    'registrar-vacunas-tratamientos' => [
        'Veterinario',
    ],

    // Información administrativa del paciente
    'gestionar-datos-administrativos' => [
        'Personal de clínica',
    ],

    // Tienda online
    'gestionar-categorias' => [
        'Administrador',
    ],

    'gestionar-tienda' => [
        'Administrador',
        'Personal de clínica',
    ],

    'consultar-catalogo' => [
        'Administrador',
        'Dueño',
        'Veterinario',
        'Personal de clínica',
    ],

    'realizar-pedidos' => [
        'Dueño',
    ],

    'consultar-pedidos-propios' => [
        'Dueño',
    ],

    // Notificaciones
    'consultar-notificaciones' => [
        'Administrador',
        'Dueño',
        'Veterinario',
        'Personal de clínica',
    ],

    // Perfil personal
    'gestionar-perfil' => [
        'Administrador',
        'Dueño',
        'Veterinario',
        'Personal de clínica',
    ],

];