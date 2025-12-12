<?php
// computadoras.php
// Ubicado en la raíz del proyecto

// Asegúrate que la ruta a tu controlador sea correcta
require_once __DIR__ . '/controller/ComputadorasController.php'; 

// Iniciar sesión (si es necesario)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. Instanciar el controlador
$controller = new ComputadorasController();

// 2. Ejecutar la lógica de la petición (POST, GET, cargar vista)
$controller->manejarPeticion();

?>