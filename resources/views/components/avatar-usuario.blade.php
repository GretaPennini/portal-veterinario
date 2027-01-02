@props(['usuario'])

@php

    //Obtener las iniciales del usuario
    $iniciales = \Illuminate\Support\Str::upper(
        \Illuminate\Support\Str::substr(trim($usuario->nombre), 0, 1)
        .
        \Illuminate\Support\Str::substr(trim($usuario->apellidos), 0, 1)
    );

    //Comprobar la existencia de la fotografía
    $tieneFotografia = $usuario->fotografia
        && str_starts_with($usuario->fotografia, 'perfiles/')
        && \Illuminate\Support\Facades\Storage::disk('local')
            ->exists($usuario->fotografia);

@endphp

<!--Avatar reutilizable del usuario autenticado-->
<span {{ $attributes->class(['portal-avatar']) }}
      aria-hidden="true">

    @if ($tieneFotografia)

        <img src="{{ route('perfil.fotografia') }}" alt="">

    @else

        {{ $iniciales }}

    @endif

</span>