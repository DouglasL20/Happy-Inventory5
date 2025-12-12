<?php
require_once('../../controller/carritoController.php');
(new carritoController())->agregar($_POST['producto_id'], $_POST['cantidad']);
?>