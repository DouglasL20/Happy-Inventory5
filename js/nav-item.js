// permite activar el item del menu seleccionado y desactivar los demas

function activar(elemento) {
document.querySelectorAll('.menu-item').forEach(item => item.classList.remove('activo'));
elemento.classList.add('activo');
}
