@props([
    'tipo' => 'button',
    'variante' => 'primary'
])

<!-- Botón reutilizable -->
<button type="{{ $tipo }}"
        {{ $attributes->class(['btn', 'btn-' . $variante, 'rounded-pill']) }}>

    {{ $slot }}

</button>
