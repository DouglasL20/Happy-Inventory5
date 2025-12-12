const botonVolverArriba = document.getElementById("BotonVolverArriba");
const elementoRaiz = document.documentElement;

function manejarScroll() {
    if (elementoRaiz.scrollTop > 300) {
        botonVolverArriba.style.opacity = 1;
        botonVolverArriba.style.visibility = 'visible';
    } else {
        botonVolverArriba.style.opacity = 0;
        botonVolverArriba.style.visibility = 'hidden';
    }
}

function volverArriba(event) {
    event.preventDefault();
    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
}

function logoutUsuario() {
    // Redirigir directamente a la página de logout
    window.location.href = '../view/viewUsers/logout.php';
}

// Ejecutar logout automáticamente al cargar la página
document.addEventListener("DOMContentLoaded", function() {
    logoutUsuario();
});

document.addEventListener("scroll", manejarScroll);
botonVolverArriba.addEventListener("click", volverArriba);
