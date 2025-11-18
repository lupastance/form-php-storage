console.log("🟢 JS Cargado");

const botonEnviar = document.querySelector("#boton-enviar");
const inputNombre = document.querySelector("#input-nombre");
const inputApellidos = document.querySelector("#input-apellidos");
const inputMensaje = document.querySelector("#input-mensaje");

botonEnviar.addEventListener('click', () => {
    localStorage.setItem("nombre", inputNombre.value);
    localStorage.setItem("apellidos", inputApellidos.value);
    localStorage.setItem("mensaje", inputMensaje.value);
})
