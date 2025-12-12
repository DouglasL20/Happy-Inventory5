<?php
ob_start();
require_once('../../controller/carritoController.php');
(new carritoController())->delete($_POST['producto_id']);
ob_end_flush();