/*Gestión del menú lateral del Portal Veterinario*/

const menuPrincipal = document.getElementById("menu-principal");

// Cierra el menú al retirar el ratón del panel.
menuPrincipal.addEventListener("pointerleave", (evento) => {

    // Solo se aplica cuando se utiliza un ratón.
    if (evento.pointerType === "mouse") {

        const menu = bootstrap.Offcanvas.getInstance(menuPrincipal);

        if (menu) {
            menu.hide();
        }
    }
});