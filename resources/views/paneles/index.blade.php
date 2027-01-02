@extends('layouts.app')

@section('titulo', $tituloPanel . ' - Portal Veterinario')

@section('contenido')

    @php

        // Obtener la fecha actual
        $fechaActual = now('Europe/Madrid')->locale('es');

    @endphp

    <!--Migas de pan-->
    <x-migas-pan :elementos="[
        ['texto' => $tituloPanel]
    ]" />

    <!--Contenido del panel-->
    <section class="container-fluid px-3 px-md-4 py-4" data-portal-usuario="{{ auth()->id() }}">

        <!--Cabecera del panel y fecha actual-->
        <div class="panel-cabecera d-flex flex-column flex-md-row
                    justify-content-between align-items-md-center
                    gap-2 mb-4">

            <!--Título del panel-->
            <h1 class="h2 fw-bold mb-0">
                {{ $tituloPanel }}
            </h1>

            <!--Fecha actual-->
            <div class="d-flex align-items-center gap-2 text-body-secondary">
                <i class="bi bi-calendar3 fs-5" aria-hidden="true"></i>

                <time datetime="{{ $fechaActual->toDateString() }}">

                    {{ \Illuminate\Support\Str::ucfirst(
                        $fechaActual->translatedFormat('l, j \d\e F \d\e Y')
                    ) }}

                </time>
            </div>
        </div>

        <!--Bienvenida al usuario-->
        <p class="lead">
            Bienvenido/a, {{ auth()->user()->nombre }}.
        </p>
    </section>

@endsection