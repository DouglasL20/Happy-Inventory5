
<?php
// Asegúrate de usar la carpeta singular 'controller'
require_once __DIR__ . '/controller/ImpresionesController.php'; 

$controller = new ImpresionesController();
$controller->manejarPeticion();
?>