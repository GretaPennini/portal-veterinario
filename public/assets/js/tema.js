/* Gestión del tema visual del Portal Veterinario */

(() => {

    const temaSistema = window.matchMedia("(prefers-color-scheme: dark)");

    // Recupera la preferencia del usuario.
    function obtenerTema() {
        try {
            const temaGuardado = localStorage.getItem("portal-tema");

            if (["light", "dark"].includes(temaGuardado)) {
                return temaGuardado;
            }
        } catch {
            // Si no hay almacenamiento, utiliza el tema del sistema.
        }

        return "auto";
    }

    // Guarda la preferencia del usuario.
    function guardarTema(tema) {
        try {
            localStorage.setItem("portal-tema", tema);
        } catch {
            // Permite cambiar el tema aunque no se pueda guardar.
        }
    }

    // Aplica el tema visual y actualiza el interruptor.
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

    // Aplica la preferencia al cargar la página.
    let temaActual = obtenerTema();

    aplicarTema();

    // Detecta cambios en las preferencias del sistema.
    temaSistema.addEventListener("change", () => {

        if (temaActual === "auto") {
            aplicarTema();
        }
    });

    // Gestiona el interruptor cuando se carga el documento.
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