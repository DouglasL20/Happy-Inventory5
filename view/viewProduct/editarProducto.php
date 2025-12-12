<?php
    require_once("../../controller/productController.php");
    $obj = new productController();
    $obj->update($_POST['id'],$_POST['codigo'],$_POST['nombre'],$_POST['categoria'],$_POST['precio'],$_POST['cantidad']);

?>