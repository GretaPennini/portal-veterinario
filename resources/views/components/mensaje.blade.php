@props([
    'tipo' => 'success'
])

<!-- Mensaje informativo reutilizable -->
<div class="alert alert-{{ $tipo }}"
     role="{{ in_array($tipo, ['danger', 'warning']) ? 'alert' : 'status' }}">

    {{ $slot }}

</div>
