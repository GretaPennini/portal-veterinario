@extends('layouts.app')

@section('titulo', 'Crear cuenta - Portal Veterinario')

@section('contenido')

    <!-- Migas de pan -->
    <x-migas-pan :elementos="[
        ['texto' => 'Crear cuenta']
    ]" />

    <!-- Formulario de registro -->
    <section class="container pt-4 pb-5">

        <div class="row justify-content-center">

            <div class="col-12 col-sm-11 col-md-8 col-lg-6 col-xl-5">

                <div class="card rounded-4 shadow-sm">

                    <div class="card-body p-4 p-md-5">

                        <!-- Cabecera del formulario -->
                        <div class="text-center mb-4">

                            <i class="bi bi-person-plus display-4 text-primary"
                               aria-hidden="true"></i>

                            <h1 class="h3 mt-3 fw-bold">
                                Crear cuenta
                            </h1>

                        </div>

                        <!-- Mensajes de error -->
                        @if (session('error'))

                            <x-mensaje tipo="danger">

                                {{ session('error') }}

                            </x-mensaje>

                        @endif

                        <!-- Formulario de registro de propietarios -->
                        <form method="POST" action="{{ route('registro.procesar') }}">

                            @csrf

                            <!-- Nombre -->
                            <x-campo-formulario
                                nombre="nombre"
                                etiqueta="Nombre"
                                icono="person"
                                autocomplete="given-name"
                                maxlength="50"
                                required
                            />

                            <!-- Apellidos -->
                            <x-campo-formulario
                                nombre="apellidos"
                                etiqueta="Apellidos"
                                icono="person"
                                autocomplete="family-name"
                                maxlength="100"
                                required
                            />

                            <!-- Correo electrónico -->
                            <x-campo-formulario
                                nombre="email"
                                etiqueta="Correo electrónico"
                                tipo="email"
                                icono="envelope"
                                autocomplete="email"
                                maxlength="150"
                                required
                            />

                            <!-- Teléfono -->
                            <x-campo-formulario
                                nombre="telefono"
                                etiqueta="Teléfono (opcional)"
                                tipo="tel"
                                icono="telephone"
                                autocomplete="tel"
                                maxlength="20"
                            />

                            <!-- Contraseña -->
                            <x-campo-formulario
                                nombre="password"
                                etiqueta="Contraseña"
                                tipo="password"
                                icono="lock"
                                autocomplete="new-password"
                                minlength="8"
                                maxlength="72"
                                required>

                                <button type="button"
                                        class="btn btn-outline-secondary"
                                        id="mostrar-password"
                                        aria-controls="password"
                                        aria-label="Mostrar contraseña">

                                    <i class="bi bi-eye"
                                       aria-hidden="true"></i>

                                </button>

                            </x-campo-formulario>

                            <!-- Requisitos de la contraseña -->
                            <p class="form-text">
                                La contraseña debe tener al menos 8 caracteres.
                            </p>

                            <!-- Confirmación de contraseña -->
                            <x-campo-formulario
                                nombre="password_confirmation"
                                etiqueta="Confirmar contraseña"
                                tipo="password"
                                icono="lock"
                                autocomplete="new-password"
                                minlength="8"
                                maxlength="72"
                                required>

                                <button type="button"
                                        class="btn btn-outline-secondary"
                                        id="mostrar-password-confirmacion"
                                        aria-controls="password_confirmation"
                                        aria-label="Mostrar confirmación de contraseña">

                                    <i class="bi bi-eye"
                                       aria-hidden="true"></i>

                                </button>

                            </x-campo-formulario>

                            <!-- Botón de registro -->
                            <x-boton
                                tipo="submit"
                                class="w-100 mt-3">

                                Crear cuenta

                            </x-boton>

                        </form>

                        <hr>

                        <!-- Acceso para usuarios registrados -->
                        <div class="text-center">

                            <p>¿Ya tienes cuenta?</p>

                            <a href="{{ route('login') }}"
                               class="btn btn-outline-primary rounded-pill w-100">

                                Iniciar sesión

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

@endsection


{{-- JavaScript para la visibilidad de las contraseñas --}}
@push('scripts')

    <script src="{{ asset('assets/js/login.js') }}"></script>

@endpush