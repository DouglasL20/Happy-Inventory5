<?php
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar que el usuario está logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: view/viewUsers/InicioSeccion.php");
    exit();
}

require_once 'controller/AjustesController.php';

// Router simple para ajustes
$action = $_GET['action'] ?? 'index';

$controller = new AjustesController();

// Ejecutar la acción correspondiente
switch($action) {
    case 'actualizarPerfil':
        $controller->actualizarPerfil();
        break;
    case 'cambiarPassword':
        $controller->cambiarPassword();
        break;
    case 'index':
    default:
        $controller->index();
        break;
}
?>
=======
<?php
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar que el usuario está logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: view/viewUsers/InicioSeccion.php");
    exit();
}

require_once 'controller/AjustesController.php';

// Router simple para ajustes
$action = $_GET['action'] ?? 'index';

$controller = new AjustesController();

// Ejecutar la acción correspondiente
switch($action) {
    case 'actualizarPerfil':
        $controller->actualizarPerfil();
        break;
    case 'cambiarPassword':
        $controller->cambiarPassword();
        break;
    case 'index':
    default:
        $controller->index();
        break;
}
?>
