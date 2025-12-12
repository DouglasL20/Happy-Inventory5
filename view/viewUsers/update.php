<?php
    require_once("../../controller/userController.php");
    $obj = new userController();
    $user = $obj->show($_GET['id']);


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/GestionUsers.css">
    <link rel="stylesheet" href="/Happy Inventory3/css/responsive.css">

    <title>Document</title>
</head>
<body>
    <h1>Editar Usuario</h1>
    <form action="edit.php" method="POST">
        <input type="hidden" name="id" value="<?= $user[0]?>">
        <input type="text" placeholder="Nombre" name="nombre" required value="<?= $user[1]?>">
        <input type="email" placeholder="Correo Electrónico" name="correo" required value="<?= $user[2]?>">
        <select name="rol_id" id="rol_id"  require>
            <option value="1">Admin</option>
            <option value="2">Empleado</option>
        </select>
        
        
        <button type="submit">modificar</button>
    </form>
</body>
</html>