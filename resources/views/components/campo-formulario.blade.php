@props([
    'nombre',
    'etiqueta',
    'tipo' => 'text',
    'icono' => null
])

<!-- Campo reutilizable de formulario -->
<div class="mb-3">

    <label for="{{ $nombre }}" class="form-label">

        {{ $etiqueta }}

    </label>

    <div class="input-group has-validation">

        <!-- Icono opcional -->
        @if ($icono)

            <span class="input-group-text">

                <i class="bi bi-{{ $icono }}"
                   aria-hidden="true"></i>

            </span>

        @endif

        <!-- Campo de entrada -->
        <input type="{{ $tipo }}"
               id="{{ $nombre }}"
               name="{{ $nombre }}"

               @if ($tipo !== 'password')
                   value="{{ old($nombre) }}"
               @endif

               @error($nombre)
                   aria-invalid="true"
                   aria-describedby="{{ $nombre }}-error"
               @enderror

               {{ $attributes->class([
                   'form-control',
                   'is-invalid' => $errors->has($nombre)
               ]) }}>

        <!-- Contenido adicional del campo -->
        {{ $slot }}

        <!-- Mensajes de validación -->
        @error($nombre)

            <div class="invalid-feedback"
                 id="{{ $nombre }}-error">

                {{ $message }}

            </div>

        @enderror

    </div>

</div>
