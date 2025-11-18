console.log("🍪 JS Cargado");

const nombre = document.querySelector('#nombre');
const apellidos = document.querySelector('#apellidos');
const mensaje = document.querySelector('#mensaje');

nombre.innerHTML += localStorage.getItem('nombre');
apellidos.innerHTML += localStorage.getItem('apellidos');
mensaje.innerHTML += localStorage.getItem('mensaje');