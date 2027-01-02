<!--Configuración de la apariencia personal-->
<h2 class="h4 mb-3">Apariencia</h2>

<p class="text-body-secondary mb-4">
    Elige la combinación de colores de tu área personal.
    Puedes utilizar cualquiera de ellas con el modo claro
    o el modo oscuro.
</p>

@php

    $apariencias = [
        'corporativo' => 'Corporativo',
        'oceano' => 'Océano',
        'lavanda' => 'Lavanda',
        'coral' => 'Coral',
    ];

@endphp

<!--Selección de la apariencia-->
<fieldset>
    <legend class="h5 mb-3">Temas disponibles</legend>

    <div class="row g-3">

        @foreach ($apariencias as $valor => $nombre)

            <div class="col-6 col-lg-3">

                <label class="apariencia-opcion" data-muestra-apariencia="{{ $valor }}">

                    <!--Muestra de los colores-->
                    <span class="apariencia-muestra d-block mb-3" aria-hidden="true"></span>

                    <!--Selección del tema-->
                    <span class="d-flex align-items-center gap-2">
                        <input type="radio"
                               class="form-check-input mt-0"
                               name="apariencia"
                               value="{{ $valor }}"
                               @checked($valor === 'corporativo')>

                        <span class="fw-semibold">

                            {{ $nombre }}

                        </span>
                    </span>
                </label>
            </div>

        @endforeach

    </div>
</fieldset>

<!--Estado de la configuración-->
<p id="estado-apariencia" class="text-body-secondary mt-3" role="status"></p>

<!--Restauración de los colores corporativos-->
<div class="border-top pt-3 mt-4">
    <p class="form-text">
        Tu preferencia se conservará en este navegador.
    </p>

    <button type="button"
            id="restaurar-apariencia"
            class="btn btn-outline-primary rounded-pill">

        <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i>
        Restaurar apariencia original
    </button>
</div>