<?php
ob_start();
require_once('../../controller/productController.php');
(new productController())->delete();
ob_end_flush();