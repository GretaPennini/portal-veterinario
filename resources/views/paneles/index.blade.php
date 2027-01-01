@extends('layouts.app')

@section('titulo', $tituloPanel . ' - Portal Veterinario')

@section('contenido')

    <!-- Migas de pan -->
    <x-migas-pan :elementos="[
        ['texto' => $tituloPanel]
    ]" />

    <!-- Contenido del panel -->
    <section class="container py-4">

        <h1 class="h2 fw-bold mb-3">

            {{ $tituloPanel }}

        </h1>

        <p class="lead">

            Bienvenido/a, {{ auth()->user()->nombre }}.

        </p>

    </section>

@endsection