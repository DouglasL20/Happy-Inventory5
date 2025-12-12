<?php
    require_once("../../controller/userController.php");
    $obj = new userController();
    $obj->update($_POST['id'],$_POST['nombre'],$_POST['correo'],$_POST['rol_id']);

?>