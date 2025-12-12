<?php
ob_start();
require_once('../../controller/productController.php');
(new productController())->store();
ob_end_flush();
?>