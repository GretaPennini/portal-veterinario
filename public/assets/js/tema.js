/*Gestión del tema visual del Portal Veterinario*/

(() => {

    const temaSistema = window.matchMedia("(prefers-color-scheme: dark)");

    // Recuperar la preferencia del usuario
    function obtenerTema() {

        try {

            const temaGuardado = localStorage.getItem("portal-tema");

            if (["light", "dark"].includes(temaGuardado)) {
                return temaGuardado;
            }

        } catch {
            // Si no hay almacenamiento, utilizar el tema del sistema
        }

        return "auto";

    }

    // Guardar la preferencia del usuario
    function guardarTema(tema) {

        try {

            localStorage.setItem("portal-tema", tema);

        } catch {
            // Permitir cambiar el tema aunque no se pueda guardar
        }

    }

    // Aplicar el modo visual y actualizar el interruptor
    function aplicarTema() {

        const tema = temaActual === "auto"
            ? (temaSistema.matches ? "dark" : "light")
            : temaActual;

        document.documentElement.setAttribute("data-bs-theme", tema);

        const interruptor = document.getElementById("selector-tema");

        if (interruptor) {
            interruptor.checked = tema === "dark";
        }

    }

    // Aplicar la preferencia al cargar la página
    let temaActual = obtenerTema();

    aplicarTema();

    // Detectar cambios en las preferencias del sistema
    temaSistema.addEventListener("change", () => {

        if (temaActual === "auto") {
            aplicarTema();
        }

    });

    // Gestionar el interruptor del modo visual
    document.addEventListener("DOMContentLoaded", () => {

        const interruptor = document.getElementById("selector-tema");

        aplicarTema();

        if (interruptor) {

            interruptor.addEventListener("change", () => {

                temaActual = interruptor.checked ? "dark" : "light";

                guardarTema(temaActual);
                aplicarTema();

            });

        }

    });

})();


/*Personalización de la apariencia del área privada*/

(() => {

    // Temas de colores disponibles
    const aparienciasPermitidas = [
        "corporativo",
        "oceano",
        "lavanda",
        "coral"
    ];

    document.addEventListener("DOMContentLoaded", () => {

        // Localizar el área privada del usuario
        const areaPrivada = document.querySelector("[data-portal-usuario]");

        if (!areaPrivada) {
            return;
        }

        // Almacenar una preferencia independiente para cada usuario
        const idUsuario = areaPrivada.dataset.portalUsuario;
        const claveAlmacenamiento = "portal-apariencia-" + idUsuario;

        const opciones = document.querySelectorAll(
            'input[name="apariencia"]'
        );

        const botonRestaurar = document.getElementById(
            "restaurar-apariencia"
        );

        const estadoApariencia = document.getElementById(
            "estado-apariencia"
        );

        // Recuperar la apariencia guardada
        function obtenerApariencia() {

            try {

                const apariencia = localStorage.getItem(
                    claveAlmacenamiento
                );

                if (aparienciasPermitidas.includes(apariencia)) {
                    return apariencia;
                }

            } catch {
                // Utilizar la apariencia corporativa
            }

            return "corporativo";

        }

        // Guardar la apariencia seleccionada
        function guardarApariencia(apariencia) {

            try {

                localStorage.setItem(
                    claveAlmacenamiento,
                    apariencia
                );

                return true;

            } catch {

                return false;

            }

        }

        // Aplicar la apariencia únicamente al área privada
        function aplicarApariencia(apariencia) {

            if (!aparienciasPermitidas.includes(apariencia)) {
                apariencia = "corporativo";
            }

            areaPrivada.setAttribute(
                "data-portal-apariencia",
                apariencia
            );

            opciones.forEach(opcion => {

                opcion.checked = opcion.value === apariencia;

            });

        }

        // Aplicar la apariencia guardada al acceder al área privada
        aplicarApariencia(obtenerApariencia());

        // Gestionar la selección de una nueva apariencia
        opciones.forEach(opcion => {

            opcion.addEventListener("change", () => {

                if (opcion.checked) {

                    aplicarApariencia(opcion.value);

                    const guardada = guardarApariencia(opcion.value);

                    if (estadoApariencia) {

                        estadoApariencia.textContent = guardada
                            ? "Apariencia actualizada correctamente."
                            : "Apariencia aplicada, pero no se ha podido guardar.";

                    }

                }

            });

        });

        // Recuperar los colores corporativos
        if (botonRestaurar) {

            botonRestaurar.addEventListener("click", () => {

                aplicarApariencia("corporativo");

                const guardada = guardarApariencia("corporativo");

                if (estadoApariencia) {

                    estadoApariencia.textContent = guardada
                        ? "Apariencia corporativa restaurada."
                        : "Apariencia restaurada, pero no se ha podido guardar.";

                }

            });

        }

    });

})();