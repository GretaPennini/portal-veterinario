/*Gestión de la visibilidad de las contraseña*/
const controlesPassword = [
    {
        campo: "password",
        boton: "mostrar-password",
        etiqueta: "contraseña"
    },
    {
        campo: "password_confirmation",
        boton: "mostrar-password-confirmacion",
        etiqueta: "confirmación de contraseña"
    }
];


/*Configurar los controles de visibilidad disponibles*/
controlesPassword.forEach(function (control) {
 
    const campoPassword = document.getElementById(control.campo);
    const botonPassword = document.getElementById(control.boton);

    // Comprobar si el campo y su botón existen en la página
    if (!campoPassword || !botonPassword) {
        return;
    }

    const iconoPassword = botonPassword.querySelector("i");

    botonPassword.addEventListener("click", function () {

        if (campoPassword.type === "password") {

            campoPassword.type = "text";

            iconoPassword.classList.replace(
                "bi-eye",
                "bi-eye-slash"
            );

            botonPassword.setAttribute(
                "aria-label",
                "Ocultar " + control.etiqueta
            );

        } else {

            campoPassword.type = "password";

            iconoPassword.classList.replace(
                "bi-eye-slash",
                "bi-eye"
            );

            botonPassword.setAttribute(
                "aria-label",
                "Mostrar " + control.etiqueta
            );

        }

    });

});