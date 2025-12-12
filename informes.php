<?php
// informes.php - delega a ReporteController (MVC)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// DEBUG: registrar parámetros entrantes
error_log("=== DEBUG REPORTES ===");
error_log("Action: " . ($_GET['action'] ?? 'NONE'));
error_log("Tipo: " . ($_GET['tipo'] ?? 'NONE'));
error_log("Exportar: " . ($_GET['exportar'] ?? 'NONE'));
error_log("======================");

// Verificar permisos de administrador (comportamiento previo)
if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 1) {
    $_SESSION['mensaje'] = "No tienes permisos para acceder a reportes";
    $_SESSION['tipo_mensaje'] = "error";
    header("Location: index.php");
    exit();
}

// Cargar controlador MVC y delegar acción
require_once __DIR__ . '/controller/ReporteController.php';

$controller = new ReporteController();
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'generarReporte':
    case 'exportar':
        // generarReporte() en el controlador maneja exportación si existe el parámetro
        $controller->generarReporte();
        break;
    case 'index':
    default:
        $controller->index();
        break;
}

?>