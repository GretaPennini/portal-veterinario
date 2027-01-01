@props(['elementos' => []])

<!-- Migas de pan -->
<nav class="container-fluid px-3 px-md-4 pt-3"
     aria-label="Ruta de navegación">

    <ol class="breadcrumb mb-0">

        <!-- Enlace a la página de inicio -->
        <li class="breadcrumb-item">

            <a href="{{ url('/') }}">

                <i class="bi bi-house me-1" aria-hidden="true"></i>

                Inicio

            </a>

        </li>

        <!-- Elementos de la ruta de navegación -->
        @foreach ($elementos as $elemento)

            @if ($loop->last)

                <!-- Página actual -->
                <li class="breadcrumb-item active"
                    aria-current="page">

                    {{ $elemento['texto'] }}

                </li>

            @else

                <!-- Enlace a una página anterior -->
                <li class="breadcrumb-item">

                    <a href="{{ $elemento['url'] }}">

                        {{ $elemento['texto'] }}

                    </a>

                </li>

            @endif

        @endforeach

    </ol>

</nav>