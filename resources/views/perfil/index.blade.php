@extends('layouts.app')

@section('titulo', 'Mi perfil - Portal Veterinario')

@section('contenido')

    @php

        //Determinar el apartado seleccionado
        $seccion = request()->query('seccion', 'datos');

        if (!in_array($seccion, ['datos', 'fotografia', 'seguridad', 'apariencia', 'notificaciones'], true)) {
            $seccion = 'datos';
        }

        //Mantener abierto el apartado correspondiente si existen errores
        if ($errors->datos->any()) {
            $seccion = 'datos';
        } elseif ($errors->fotografia->any()) {
            $seccion = 'fotografia';
        } elseif ($errors->contrasena->any()) {
            $seccion = 'seguridad';
        }

        if ($errors->notificaciones->any()) {
            $seccion = 'notificaciones';
        }

        $editando = request()->boolean('editar') || $errors->datos->any();

        //Apartados de navegación
        $apartados = [
            'datos' => [
                'texto' => 'Mis datos',
                'icono' => 'person'
            ],
            'fotografia' => [
                'texto' => 'Fotografía',
                'icono' => 'image'
            ],
            'apariencia' => [
                'texto' => 'Apariencia',
                'icono' => 'palette'
            ],
            'notificaciones' => [
                'texto' => 'Notificaciones',
                'icono' => 'bell',
            ],
            'seguridad' => [
                'texto' => 'Seguridad',
                'icono' => 'shield-lock'
            ],
        ];

        //Campos del perfil personal
        $campos = [
            'nombre' => [
                'etiqueta' => 'Nombre',
                'tipo' => 'text',
                'max' => 50,
                'autocomplete' => 'given-name',
                'obligatorio' => true
            ],
            'apellidos' => [
                'etiqueta' => 'Apellidos',
                'tipo' => 'text',
                'max' => 100,
                'autocomplete' => 'family-name',
                'obligatorio' => true
            ],
            'email' => [
                'etiqueta' => 'Correo electrónico',
                'tipo' => 'email',
                'max' => 150,
                'autocomplete' => 'email',
                'obligatorio' => true
            ],
            'telefono' => [
                'etiqueta' => 'Teléfono',
                'tipo' => 'tel',
                'max' => 20,
                'autocomplete' => 'tel',
                'obligatorio' => false
            ],
            'direccion' => [
                'etiqueta' => 'Dirección',
                'tipo' => 'text',
                'max' => 200,
                'autocomplete' => 'street-address',
                'obligatorio' => false
            ],
        ];

    @endphp

    <!--Migas de pan-->
    <x-migas-pan :elementos="[
        ['texto' => 'Mi perfil']
    ]" />

    <section class="container perfil-contenedor py-4" data-portal-usuario="{{ auth()->id() }}"
             aria-label="Mi perfil">

        <!--Mensajes de confirmación-->
        @if (session('success'))

            <x-mensaje tipo="success">
                {{ session('success') }}
            </x-mensaje>

        @endif

        <!--Cabecera personalizada del perfil-->
        <div class="perfil-cabecera mb-4">

            <!--Logotipo corporativo como marca de agua-->
            <span class="portal-logo perfil-marca-agua"
                  aria-hidden="true">

                <i class="bi bi-paw"></i>
            </span>

            <div class="d-flex align-items-center gap-3">

                <!--Fotografía o iniciales del usuario-->
                <div class="position-relative flex-shrink-0">

                    <x-avatar-usuario :usuario="$usuario" class="perfil-avatar" />

                    <!--Acceso al apartado de fotografía-->
                    <a href="{{ route('perfil', ['seccion' => 'fotografia']) }}"
                       class="btn btn-primary rounded-circle perfil-camara p-0"
                       aria-label="Cambiar fotografía de perfil">

                        <i class="bi bi-camera" aria-hidden="true"></i>
                    </a>
                </div>

                <!--Identificación del usuario-->
                <div class="perfil-nombre">
                    <h1 class="h3 fw-bold text-body mb-1">

                        {{ $usuario->nombre }}
                        {{ $usuario->apellidos }}

                    </h1>

                    <p class="text-body-secondary mb-0">

                        {{ $usuario->rol?->nombre === 'Dueño'
                            ? 'Propietario de mascotas'
                            : $usuario->rol?->nombre }}

                    </p>
                </div>
            </div>
        </div>

        <!--Navegación entre los apartados del perfil-->
        <nav class="perfil-nav mb-4" aria-label="Apartados del perfil">
            <ul class="nav row g-2 mx-0">

                @foreach ($apartados as $clave => $apartado)

                    <li class="nav-item col-6 col-md px-1">

                        <a href="{{ route('perfil', ['seccion' => $clave]) }}"

                           @class([
                               'nav-link text-center',
                               'active' => $seccion === $clave
                           ])

                           @if ($seccion === $clave)
                               aria-current="page"
                           @endif>

                            <i class="bi bi-{{ $apartado['icono'] }} d-block fs-5 mb-1" aria-hidden="true"></i>

                            {{ $apartado['texto'] }}

                        </a>
                    </li>

                @endforeach

            </ul>
        </nav>

        <!--Contenido del apartado seleccionado-->
        <div class="perfil-contenido p-3 p-md-4">

            <!--Apartado de datos personales-->
            @if ($seccion === 'datos')

                <h2 class="h4 mb-4">Información personal</h2>

                @if ($editando)

                    <!--Formulario de actualización de datos-->
                    <form method="POST" action="{{ route('perfil.datos') }}">

                        @csrf
                        @method('PATCH')

                        <div class="row g-3">

                            @foreach ($campos as $nombre => $campo)

                                <div @class([
                                    'col-12',
                                    'col-md-6' => $nombre !== 'direccion'
                                ])>

                                    <label for="datos-{{ $nombre }}"
                                           class="form-label">

                                        {{ $campo['etiqueta'] }}

                                    </label>

                                    <input type="{{ $campo['tipo'] }}"
                                           id="datos-{{ $nombre }}"
                                           name="{{ $nombre }}"
                                           value="{{ old($nombre, $usuario->{$nombre}) }}"
                                           maxlength="{{ $campo['max'] }}"
                                           autocomplete="{{ $campo['autocomplete'] }}"

                                           @class([
                                               'form-control',
                                               'is-invalid' => $errors->datos->has($nombre)
                                           ])

                                           @if ($campo['obligatorio'])
                                               required
                                           @endif

                                           @error($nombre, 'datos')
                                               aria-invalid="true"
                                               aria-describedby="error-datos-{{ $nombre }}"
                                           @enderror>

                                    @error($nombre, 'datos')

                                        <div class="invalid-feedback" id="error-datos-{{ $nombre }}">

                                            {{ $message }}

                                        </div>

                                    @enderror

                                </div>

                            @endforeach

                            <!--Verificación de identidad al cambiar el correo-->
                            <div class="col-12">

                                <label for="datos-contrasena" class="form-label">
                                    Contraseña actual
                                    (solo si cambias el correo)
                                </label>

                                <div class="input-group has-validation">

                                    <input type="password"
                                           id="datos-contrasena"
                                           name="current_password"
                                           autocomplete="current-password"

                                           @class([
                                               'form-control',
                                               'is-invalid' => $errors->datos->has('current_password')
                                           ])

                                           @error('current_password', 'datos')
                                               aria-invalid="true"
                                               aria-describedby="error-datos-contrasena"
                                           @enderror>

                                    <button type="button"
                                            class="btn btn-outline-primary"
                                            data-mostrar-password="datos-contrasena"
                                            aria-label="Mostrar contraseña"
                                            aria-controls="datos-contrasena">

                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </button>

                                    @error('current_password', 'datos')

                                        <div class="invalid-feedback" id="error-datos-contrasena">

                                            {{ $message }}

                                        </div>

                                    @enderror

                                </div>
                            </div>
                        </div>

                        <!--Acciones del formulario-->
                        <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">

                            <a class="btn btn-outline-primary rounded-pill" href="{{ route('perfil') }}">
                                Cancelar
                            </a>

                            <button type="submit" class="btn btn-primary rounded-pill">
                                Guardar cambios
                            </button>
                        </div>
                    </form>

                @else

                    <!--Visualización de los datos en modo lectura-->
                    <dl class="row g-3 mb-4">

                        @foreach ($campos as $nombre => $campo)

                            <div @class([
                                'col-12',
                                'col-md-6' => $nombre !== 'direccion'
                            ])>

                                <dt class="fw-semibold mb-1">

                                    {{ $campo['etiqueta'] }}

                                </dt>

                                <dd class="perfil-dato mb-0">

                                    {{ $usuario->{$nombre} ?: 'Sin indicar' }}

                                </dd>
                            </div>

                        @endforeach

                    </dl>

                    <!--Habilitar la edición del perfil-->
                    <div class="text-end">

                        <a class="btn btn-primary rounded-pill"
                           href="{{ route('perfil', [
                               'seccion' => 'datos',
                               'editar' => 1
                           ]) }}">

                            <i class="bi bi-pencil me-1" aria-hidden="true"></i>
                            Editar mis datos
                        </a>
                    </div>

                @endif

            <!--Apartado de fotografía-->
            @elseif ($seccion === 'fotografia')

                <h2 class="h4 mb-4">Fotografía de perfil</h2>

                <!--Fotografía actual y vista previa-->
                <div class="text-center mb-4">
                    <div id="avatar-foto-actual">

                        <x-avatar-usuario :usuario="$usuario" class="perfil-avatar perfil-previsualizacion" />

                    </div>

                    <img id="previsualizacion-fotografia"
                         class="perfil-previsualizacion"
                         alt="Vista previa de la fotografía seleccionada"
                         hidden>
                </div>

                <!--Formulario de actualización de fotografía-->
                <form method="POST"
                      action="{{ route('perfil.fotografia.actualizar') }}"
                      enctype="multipart/form-data">

                    @csrf

                    <label for="fotografia" class="form-label">
                        Seleccionar fotografía
                    </label>

                    <input type="file"
                           id="fotografia"
                           name="fotografia"
                           accept="image/jpeg,image/png,image/webp"
                           required

                           @class([
                               'form-control',
                               'is-invalid' => $errors->fotografia->has('fotografia')
                           ])

                           aria-describedby="ayuda-fotografia{{ $errors->fotografia->has('fotografia') ? ' error-fotografia' : '' }}"

                           @error('fotografia', 'fotografia')
                               aria-invalid="true"
                           @enderror>

                    <div class="form-text" id="ayuda-fotografia">
                        JPG, PNG o WEBP.
                        Máximo 2 MB y 2048 × 2048 píxeles.
                    </div>

                    @error('fotografia', 'fotografia')

                        <div class="invalid-feedback" id="error-fotografia">

                            {{ $message }}

                        </div>

                    @enderror

                    <!--Estado de la fotografía seleccionada-->
                    <p id="estado-fotografia" class="mt-2 mb-0" role="status"></p>

                    <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
                        <button class="btn btn-outline-primary rounded-pill" type="reset">
                            Cancelar selección
                        </button>

                        <button class="btn btn-primary rounded-pill" type="submit">
                            Guardar fotografía
                        </button>
                    </div>
                </form>

                <!--Eliminar la fotografía actual-->
                @if ($usuario->fotografia)

                    <form method="POST" action="{{ route('perfil.fotografia.eliminar') }}" class="border-top pt-3 mt-4">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-outline-danger rounded-pill">

                            <i class="bi bi-trash me-1" aria-hidden="true"></i>
                            Eliminar fotografía
                        </button>
                    </form>

                @endif

            @elseif ($seccion === 'apariencia')

                @include('perfil.apariencia')

            @elseif ($seccion === 'notificaciones')

                @include('perfil.notificaciones')

            <!--Apartado de seguridad-->
            @else

                <h2 class="h4 mb-4">Seguridad de la cuenta</h2>

                <!--Formulario de cambio de contraseña-->
                <form method="POST" action="{{ route('perfil.contrasena') }}">

                    @csrf
                    @method('PATCH')

                    @foreach ([
                        'current_password' => 'Contraseña actual',
                        'password' => 'Nueva contraseña',
                        'password_confirmation' => 'Confirmar nueva contraseña'
                    ] as $nombre => $etiqueta)

                        <div class="mb-3">

                            <label for="seguridad-{{ $nombre }}" class="form-label">

                                {{ $etiqueta }}

                            </label>

                            <div class="input-group has-validation">

                                <input type="password"
                                       id="seguridad-{{ $nombre }}"
                                       name="{{ $nombre }}"
                                       required

                                       autocomplete="{{ $nombre === 'current_password'
                                           ? 'current-password'
                                           : 'new-password' }}"

                                       @if ($nombre !== 'current_password')
                                           minlength="8"
                                       @endif

                                       @class([
                                           'form-control',
                                           'is-invalid' => $errors->contrasena->has($nombre)
                                       ])

                                       @error($nombre, 'contrasena')
                                           aria-invalid="true"
                                           aria-describedby="error-seguridad-{{ $nombre }}"
                                       @enderror>

                                <button type="button"
                                        class="btn btn-outline-primary"
                                        data-mostrar-password="seguridad-{{ $nombre }}"
                                        aria-controls="seguridad-{{ $nombre }}"
                                        aria-label="Mostrar {{ mb_strtolower($etiqueta) }}">

                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>

                                @error($nombre, 'contrasena')

                                    <div class="invalid-feedback" id="error-seguridad-{{ $nombre }}">

                                        {{ $message }}

                                    </div>

                                @enderror

                            </div>
                        </div>

                    @endforeach

                    <p class="form-text">
                        La nueva contraseña debe contener al menos 8 caracteres.
                    </p>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary rounded-pill">
                            Cambiar contraseña
                        </button>
                    </div>
                </form>

            @endif

        </div>
    </section>

@endsection

@push('scripts')

    <script src="{{ asset('assets/js/perfil.js') }}"></script>

@endpush