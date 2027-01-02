@inject('servicioPreferencias', 'App\Services\PreferenciasNotificaciones')

@php
    $preferencias = $servicioPreferencias->obtener(auth()->user());
@endphp

<!--Preferencias de notificaciones-->
<h2 class="h4 mb-3">Preferencias de notificaciones</h2>

<p class="mb-4">
    Personaliza los avisos que deseas recibir en el portal
    y selecciona con cuánta antelación quieres recibir tus recordatorios.
</p>

<!--Errores de validación-->
@if ($errors->notificaciones->any())

    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">

            @foreach ($errors->notificaciones->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>
    </div>

@endif

<form method="POST" action="{{ route('perfil.notificaciones') }}">

    @csrf
    @method('PATCH')

    <!--Recordatorios programados-->
    <div class="mb-4">
        <h3 class="h5 mb-3">
            <i class="bi bi-calendar-check me-2" aria-hidden="true"></i>
            Recordatorios programados
        </h3>

        <p class="text-body-secondary">
            Puedes seleccionar varias opciones para cada tipo de recordatorio
            o desmarcarlas todas si no deseas recibirlo.
        </p>

        <div class="table-responsive">
            <table class="table align-middle tabla-notificaciones">
                <thead>
                    <tr>
                        <th scope="col">Recordatorio</th>

                        @foreach (config('notificaciones.antelaciones') as $horas => $texto)

                            <th scope="col" class="text-center text-nowrap">

                                {{ $texto }}

                            </th>

                        @endforeach

                    </tr>
                </thead>

                <tbody>

                    @foreach (config('notificaciones.recordatorios') as $tipo => $nombre)

                        <tr>
                            <th scope="row" class="fw-normal">

                                {{ $nombre }}

                            </th>

                            @foreach (config('notificaciones.antelaciones') as $horas => $texto)

                                <td class="text-center">

                                    <input
                                        type="checkbox"
                                        class="form-check-input"
                                        name="recordatorios[{{ $tipo }}][]"
                                        value="{{ $horas }}"
                                        aria-label="{{ $nombre }}: {{ $texto }} de antelación"
                                        @checked($preferencias['recordatorios'][$tipo][$horas])
                                    >

                                </td>

                            @endforeach

                        </tr>

                    @endforeach

                </tbody>
            </table>
        </div>
    </div>

    <hr class="my-4">

    <!--Notificaciones inmediatas-->
    <div class="mb-4">

        <h3 class="h5 mb-3">
            <i class="bi bi-bell me-2" aria-hidden="true"></i>
            Notificaciones inmediatas
        </h3>

        <p class="text-body-secondary mb-4">
            Recibe avisos cuando se produzcan novedades relacionadas
            con tus mascotas, citas, pedidos o permisos.
        </p>

        <div class="row g-3">

            @foreach (config('notificaciones.inmediatas') as $tipo => $nombre)

                <div class="col-12 col-lg-6">
                    <div class="opcion-notificacion border rounded-3 p-3 h-100">
                        <div class="form-check form-switch mb-0">

                            <input
                                type="checkbox"
                                class="form-check-input"
                                role="switch"
                                id="notificacion-{{ $tipo }}"
                                name="inmediatas[]"
                                value="{{ $tipo }}"
                                @checked($preferencias['inmediatas'][$tipo])
                            >

                            <label
                                class="form-check-label"
                                for="notificacion-{{ $tipo }}"
                            >

                                {{ $nombre }}

                            </label>

                        </div>
                    </div>
                </div>

            @endforeach

        </div>
    </div>

    <!--Información sobre las notificaciones-->
    <div class="d-flex align-items-start gap-2 text-body-secondary small mb-4">
        <i class="bi bi-info-circle" aria-hidden="true"></i>
        <p class="mb-0">
            Los avisos se mostrarán en el centro de notificaciones
            del portal. Las comunicaciones esenciales de seguridad
            de la cuenta no dependen de estas preferencias.
        </p>
    </div>

    <!--Guardar preferencias-->
    <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-primary rounded-pill px-4">
            <i class="bi bi-check-lg me-2" aria-hidden="true"></i>
            Guardar preferencias
        </button>
    </div>
</form>