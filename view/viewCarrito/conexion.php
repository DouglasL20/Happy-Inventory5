<?php
$conexion = new mysqli("localhost", "root", "", "inventario_db");

if ($conexion->connect_error) {
    die("La conexión falló: " . $conexion->connect_error);
}
$conexion->set_charset("utf8mb4"); 
?>