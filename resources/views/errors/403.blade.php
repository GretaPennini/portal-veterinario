@extends('layouts.app')

@section('titulo', 'Acceso denegado - Portal Veterinario')

@section('contenido')

    <!-- Página de acceso denegado -->
    <section class="container py-5 text-center"
             aria-labelledby="titulo-error">

        <!-- Código del error -->
        <p class="display-2 fw-bold text-body mb-2">
            403
        </p>

        <!-- Título -->
        <h1 id="titulo-error" class="fw-bold mb-4">
            Acceso denegado
        </h1>

        <!-- Bocadillo del perro guardián -->
        <div class="position-relative d-inline-block bg-body border rounded-4 shadow-sm px-4 py-3 mb-3">

            <p class="fw-semibold mb-0">
                No tienes permiso para acceder a esta sección.
            </p>

            <!-- Pico decorativo del bocadillo -->
            <span class="position-absolute bottom-0 start-50 bg-body border-end border-bottom"
                  style="width: 18px; height: 18px; transform: translate(-50%, 50%) rotate(45deg);"
                  aria-hidden="true">
            </span>

        </div>

        <!-- Ilustración decorativa -->
        <div class="mb-4">

            <img src="{{ asset('assets/img/perro-seguridad.svg') }}"
                 class="img-fluid"
                 width="320"
                 alt="">

        </div>

        <!-- Opciones de navegación -->
        <div class="d-flex flex-wrap justify-content-center gap-3">

            @auth

                <a href="{{ route('panel') }}"
                   class="btn btn-primary rounded-pill px-4">

                    <i class="bi bi-arrow-left me-2"
                       aria-hidden="true"></i>

                    Volver a mi panel

                </a>

            @endauth

            <a href="{{ route('inicio') }}"
               class="btn btn-outline-primary rounded-pill px-4">

                <i class="bi bi-house me-2"
                   aria-hidden="true"></i>

                Volver al inicio

            </a>

        </div>

    </section>

@endsection