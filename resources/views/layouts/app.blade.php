<!DOCTYPE html>
<html lang="es" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo', config('app.name'))</title>

    <!--Gestión del tema visual-->
    <script src="{{ asset('assets/js/tema.js') }}"></script>

    <!--Bootstrap CSS-->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <!--Bootstrap Icons-->
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-icons-1.13.2/bootstrap-icons.min.css') }}">

    <!--CSS propio del Portal Veterinario-->
    <link rel="stylesheet" href="{{ asset('assets/css/portal.css') }}">
</head>

<body class="d-flex flex-column min-vh-100">

    <!--Cabecera-->
    <header class="border-bottom">
        <nav class="navbar py-3" aria-label="Navegación principal">
            <div class="container-fluid px-3 px-md-4">
                <div class="row w-100 mx-0 g-0 align-items-center">

                    <!--Menú y selector de tema a la izquierda-->
                    <div class="col-5 col-md-4 d-flex align-items-center gap-2">

                        <!--Botón del menú lateral-->
                        <button class="navbar-toggler px-1"
                                type="button"
                                data-bs-toggle="offcanvas"
                                data-bs-target="#menu-principal"
                                aria-controls="menu-principal"
                                aria-label="Abrir menú de navegación">

                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <!--Interruptor modo claro/oscuro-->
                        <label class="tema-control">
                            <input type="checkbox"
                                   id="selector-tema"
                                   class="visually-hidden"
                                   role="switch">

                            <span class="tema-interruptor" aria-hidden="true">
                                <i class="bi bi-sun"></i>
                                <i class="bi bi-moon-stars"></i>
                            </span>

                            <span class="visually-hidden">Modo oscuro</span>
                        </label>
                    </div>

                    <!--Logo y nombre en el centro -->
                    <div class="col-2 col-md-4 d-flex justify-content-center">
                        <a href="{{ route('inicio') }}"
                           class="navbar-brand portal-brand d-flex align-items-center gap-2 me-0"
                           aria-label="{{ config('app.name') }}">

                            <span class="portal-logo" aria-hidden="true">
                                <i class="bi bi-paw"></i>
                            </span>

                            <span class="d-none d-md-inline">
                                {{ config('app.name') }}
                            </span>
                        </a>
                    </div>

                    <!--Autenticación y registro a la derecha-->
                    <div class="col-5 col-md-4 d-flex justify-content-end align-items-center gap-2">

                        @auth

                            {{-- Obtener el usuario autenticado --}}
                            @php

                                $usuario = auth()->user();

                            @endphp

                            <!--Notificaciones del usuario autenticado-->
                            <button type="button"
                                    class="btn btn-outline-primary rounded-circle flex-shrink-0 p-2"
                                    aria-label="Notificaciones, próximamente disponibles"
                                    disabled>

                                <i class="bi bi-bell fs-5" aria-hidden="true"></i>
                            </button>

                            <!--Menú del usuario autenticado-->
                            <div class="dropdown">

                                <!--Botón de acceso al menú del usuario-->
                                <button type="button"
                                        class="btn btn-primary rounded-pill dropdown-toggle d-inline-flex align-items-center gap-1"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false"
                                        aria-label="Menú de usuario de {{ $usuario->nombre }}">

                                    <!--Fotografía o iniciales del usuario-->
                                    <x-avatar-usuario :usuario="$usuario" />

                                    <!--Nombre del usuario en escritorio-->
                                    <span class="d-none d-md-inline">

                                        {{ \Illuminate\Support\Str::limit($usuario->nombre, 14) }}

                                    </span>
                                </button>

                                <!--Opciones del usuario-->
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm">

                                    <!--Acceso al panel correspondiente a su rol-->
                                    <li>
                                        <a class="dropdown-item" href="{{ route('panel') }}">
                                            <i class="bi bi-speedometer2 me-2" aria-hidden="true"></i>
                                            Mi panel
                                        </a>
                                    </li>

                                    <!--Acceso al perfil personal-->
                                    <li>
                                        <a class="dropdown-item" href="{{ route('perfil') }}">
                                            <i class="bi bi-person-circle me-2" aria-hidden="true"></i>
                                            Mi perfil
                                        </a>
                                    </li>

                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>

                                    <!--Cierre de sesión-->
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">

                                            @csrf

                                            <button type="submit" class="dropdown-item">
                                                <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>
                                                Cerrar sesión
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>

                        @else

                            <!--Acceso a la pantalla de inicio de sesión-->
                            <a href="{{ route('login') }}"
                               class="btn btn-primary rounded-pill d-inline-flex align-items-center gap-2"
                               aria-label="Iniciar sesión">

                                <i class="bi bi-person-circle fs-5" aria-hidden="true"></i>
                                <span class="d-none d-md-inline">
                                    Iniciar sesión
                                </span>
                            </a>

                        @endauth

                    </div>
                </div>
            </div>

            <!--Menú lateral desplegable-->
            <div class="offcanvas offcanvas-start"
                 tabindex="-1"
                 id="menu-principal"
                 aria-labelledby="titulo-menu">

                <!--Cabecera del menú-->
                <div class="offcanvas-header border-bottom">
                    <h2 class="offcanvas-title fs-5" id="titulo-menu">Menú de navegación</h2>

                    <!--Cierre accesible mediante teclado-->
                    <button type="button"
                            class="btn btn-outline-primary visually-hidden-focusable"
                            data-bs-dismiss="offcanvas">

                        Cerrar menú
                    </button>
                </div>

                <!--Opciones del menú-->
                <div class="offcanvas-body">
                    <ul class="navbar-nav gap-2">

                        <!--Página de inicio-->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('inicio') }}">
                                <i class="bi bi-house me-2" aria-hidden="true"></i>
                                Inicio
                            </a>
                        </li>

                        <!--Servicios del portal-->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('inicio') }}#servicios">
                                <i class="bi bi-heart-pulse me-2" aria-hidden="true"></i>
                                Servicios
                            </a>
                        </li>

                        <!--Opciones para usuarios autenticados-->
                        @auth

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('panel') }}">
                                    <i class="bi bi-speedometer2 me-2" aria-hidden="true"></i>
                                    Mi panel
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('perfil') }}">
                                    <i class="bi bi-person-circle me-2" aria-hidden="true"></i>
                                    Mi perfil
                                </a>
                            </li>

                        @endauth

                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!--Contenido principal-->
    <main id="contenido-principal" class="flex-grow-1" tabindex="-1">

        <!--Mensajes de confirmación en la página de inicio-->
        @if (request()->routeIs('inicio') && session('success'))

            <div class="container pt-3">
                <x-mensaje tipo="success">

                    {{ session('success') }}

                </x-mensaje>
            </div>

        @endif

        @yield('contenido')

    </main>

    <!--Footer-->
    <footer class="portal-footer border-top">
        <div class="container">
            <div class="row align-items-center gy-3">

                <!--Identidad corporativa del portal-->
                <div class="col-md-6 text-center text-md-start">
                    <span class="portal-brand d-inline-flex align-items-center gap-2">
                        <span class="portal-logo" aria-hidden="true">
                            <i class="bi bi-paw"></i>
                        </span>

                        {{ config('app.name') }}

                    </span>
                </div>

                <!--Información de copyright-->
                <div class="col-md-6 text-center text-md-end">
                    <small class="text-body-secondary">
                        &copy; {{ date('Y') }} {{ config('app.name') }}.
                    </small>
                </div>
            </div>
        </div>
    </footer>

    <!--Bootstrap JavaScript-->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

    <!--Gestión del menú lateral-->
    <script src="{{ asset('assets/js/menu.js') }}"></script>

    <!--Scripts específicos de cada página-->
    @stack('scripts')

</body>

</html>