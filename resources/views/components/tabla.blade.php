@props([
    'titulo' => 'Tabla de datos'
])

<!-- Tabla adaptable reutilizable -->
<div class="table-responsive"
     tabindex="0"
     role="region"
     aria-label="{{ $titulo }}">

    <table {{ $attributes->class(['table', 'table-striped', 'table-hover', 'align-middle']) }}>

        <caption class="visually-hidden">

            {{ $titulo }}

        </caption>

        {{ $slot }}

    </table>

</div>
