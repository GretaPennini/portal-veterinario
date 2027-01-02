/*Gestión de la visibilidad de las contraseñas*/

document.querySelectorAll("[data-mostrar-password]").forEach(function (boton) {

    const campo = document.getElementById(boton.dataset.mostrarPassword);
    const icono = boton.querySelector("i");
    const etiqueta = boton.getAttribute("aria-label");

    if (!campo || !icono) {
        return;
    }

    boton.addEventListener("click", function () {

        const mostrar = campo.type === "password";

        campo.type = mostrar ? "text" : "password";

        icono.classList.toggle("bi-eye", !mostrar);
        icono.classList.toggle("bi-eye-slash", mostrar);

        boton.setAttribute(
            "aria-label",
            mostrar ? etiqueta.replace("Mostrar", "Ocultar") : etiqueta
        );

    });

});


/*Gestión de la previsualización de la fotografía*/

const campoFotografia = document.getElementById("fotografia");
const vistaPrevia = document.getElementById("previsualizacion-fotografia");
const avatarActual = document.getElementById("avatar-foto-actual");
const estadoFotografia = document.getElementById("estado-fotografia");

if (campoFotografia && vistaPrevia && avatarActual && estadoFotografia) {

    let urlTemporal = null;

    // Recuperar la fotografía anterior o las iniciales
    function restaurarVista() {

        if (urlTemporal) {
            URL.revokeObjectURL(urlTemporal);
        }

        urlTemporal = null;

        vistaPrevia.removeAttribute("src");
        vistaPrevia.hidden = true;

        avatarActual.hidden = false;

        estadoFotografia.textContent = "";

        campoFotografia.setCustomValidity("");

    }

    // Mostrar una vista previa del archivo seleccionado
    campoFotografia.addEventListener("change", function () {

        restaurarVista();

        const archivo = campoFotografia.files[0];

        if (!archivo) {
            return;
        }

        const formatosPermitidos = [
            "image/jpeg",
            "image/png",
            "image/webp"
        ];

        const tamanoMaximo = 2 * 1024 * 1024;

        // Comprobar formato y tamaño
        if (!formatosPermitidos.includes(archivo.type)
            || archivo.size > tamanoMaximo) {

            const mensaje =
                "Selecciona una imagen JPG, PNG o WEBP de hasta 2 MB.";

            campoFotografia.setCustomValidity(mensaje);
            estadoFotografia.textContent = mensaje;

            return;

        }

        // Crear una URL temporal para la imagen seleccionada
        urlTemporal = URL.createObjectURL(archivo);

        const seleccion = urlTemporal;

        vistaPrevia.onload = function () {

            if (seleccion !== urlTemporal) {
                return;
            }

            // Comprobar las dimensiones máximas
            if (vistaPrevia.naturalWidth > 2048
                || vistaPrevia.naturalHeight > 2048) {

                restaurarVista();

                const mensaje =
                    "La imagen no puede superar los 2048 × 2048 píxeles.";

                campoFotografia.setCustomValidity(mensaje);
                estadoFotografia.textContent = mensaje;

                return;

            }

            vistaPrevia.hidden = false;
            avatarActual.hidden = true;

            estadoFotografia.textContent =
                "Vista previa. Guarda la fotografía para aplicar el cambio.";

        };

        // Gestionar los archivos de imagen no válidos
        vistaPrevia.onerror = function () {

            if (seleccion !== urlTemporal) {
                return;
            }

            restaurarVista();

            campoFotografia.setCustomValidity(
                "No se puede leer esta imagen."
            );

            estadoFotografia.textContent =
                "No se puede leer esta imagen.";

        };

        vistaPrevia.src = urlTemporal;

    });

    // Cancelar la selección actual
    campoFotografia.form.addEventListener("reset", restaurarVista);

    // Liberar la URL temporal al abandonar la página
    window.addEventListener("pagehide", function () {

        if (urlTemporal) {
            URL.revokeObjectURL(urlTemporal);
        }

    });

}