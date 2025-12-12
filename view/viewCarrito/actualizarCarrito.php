<?php
require_once('../../controller/carritoController.php');
(new carritoController())->update($_POST['producto_id'], $_POST['nueva_cantidad']);
?>