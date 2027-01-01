@extends('layouts.app')

@section('titulo', 'Iniciar sesión - Portal Veterinario')

@section('contenido')

    <!-- Migas de pan -->
    <x-migas-pan :elementos="[
        ['texto' => 'Iniciar sesión']
    ]" />

    <!-- Formulario de inicio de sesión -->
    <section class="container pt-4 pb-5">

        <div class="row justify-content-center">

            <div class="col-12 col-sm-10 col-md-8 col-lg-5 col-xl-4">

                <div class="card rounded-4 shadow-sm">

                    <div class="card-body p-4 p-md-5">

                        <!-- Cabecera del formulario -->
                        <div class="text-center mb-4">

                            <i class="bi bi-person-circle display-4 text-primary"
                               aria-hidden="true"></i>

                            <h1 class="h3 mt-3 fw-bold">
                                Iniciar sesión
                            </h1>

                        </div>

                        <!-- Mensajes de éxito -->
                        @if (session('success'))

                            <x-mensaje tipo="success">

                                {{ session('success') }}

                            </x-mensaje>

                        @endif

                        <!-- Mensajes de error -->
                        @if (session('error'))

                            <x-mensaje tipo="danger">

                                {{ session('error') }}

                            </x-mensaje>

                        @endif

                        <!-- Formulario de acceso -->
                        <form method="POST" action="{{ url('/login') }}">

                            @csrf

                            <!-- Correo electrónico -->
                            <x-campo-formulario
                                nombre="email"
                                etiqueta="Correo electrónico"
                                tipo="email"
                                icono="envelope"
                                autocomplete="email"
                                required
                            />

                            <!-- Contraseña -->
                            <x-campo-formulario
                                nombre="password"
                                etiqueta="Contraseña"
                                tipo="password"
                                icono="lock"
                                autocomplete="current-password"
                                required>

                                <button type="button"
                                        class="btn btn-outline-secondary"
                                        id="mostrar-password"
                                        aria-label="Mostrar contraseña">

                                    <i class="bi bi-eye"
                                       aria-hidden="true"></i>

                                </button>

                            </x-campo-formulario>

                            <!-- Recordar sesión -->
                            <div class="form-check mb-4">

                                <input type="checkbox"
                                       class="form-check-input"
                                       id="remember"
                                       name="remember"
                                       value="1">

                                <label class="form-check-label"
                                       for="remember">

                                    Recordarme

                                </label>

                            </div>

                            <!-- Botón de acceso -->
                            <x-boton
                                tipo="submit"
                                class="w-100"
                                disabled>

                                Iniciar sesión

                            </x-boton>

                        </form>

                        <!-- Recuperación de contraseña -->
                        <div class="text-center mt-3">

                            <x-boton variante="link" disabled>

                                ¿Has olvidado tu contraseña?

                            </x-boton>

                        </div>

                        <hr>

                        <!-- Registro de nuevos usuarios -->
                        <div class="text-center">

                            <p>¿No tienes cuenta?</p>

                            <x-boton
                                variante="outline-primary"
                                class="w-100"
                                disabled>

                                Crear cuenta

                            </x-boton>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

@endsection


{{-- JavaScript específico del formulario de inicio de sesión --}}
@push('scripts')

    <script src="{{ asset('assets/js/login.js') }}"></script>

@endpush