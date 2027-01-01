/*Gestión de la visibilidad de la contraseña*/

const campoPassword = document.getElementById("password");
const botonPassword = document.getElementById("mostrar-password");
const iconoPassword = botonPassword.querySelector("i");

botonPassword.addEventListener("click", function () {

    if (campoPassword.type === "password") {

        campoPassword.type = "text";

        iconoPassword.classList.replace("bi-eye", "bi-eye-slash");

        botonPassword.setAttribute("aria-label", "Ocultar contraseña");

    } else {

        campoPassword.type = "password";

        iconoPassword.classList.replace("bi-eye-slash", "bi-eye");

        botonPassword.setAttribute("aria-label", "Mostrar contraseña");

    }

});