<?php
require_once('../../controller/carritoController.php');
(new carritoController())->vender($_SESSION['carrito']);
?>