<?php
    require_once("../../controller/productController.php");
    $obj = new productController();
    $product = $obj->show($_GET['id']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/RegistrarProducto.css">

    <title>Document</title>
</head>
<body>
    <h1>Actualizar producto</h1>
    <form action="editarProducto.php" method="POST">
        <input type="hidden" placeholder="ID del producto" name="id" required value="<?= $product[0]?>">
        <input type="text" placeholder="Codigo del producto" name="codigo" required value="<?= $product[1]?>">
        <input type="text" placeholder="Nombre del producto" name="nombre" required value="<?= $product[2]?>">
        <input type="number" placeholder="Precio" name="precio" required value="<?= $product[4]?>">
        <input type="number" placeholder="Cantidad" name="cantidad" required value="<?= $product[5]?>">
        <select name="categoria" id="categoria"   require>
            <option value="1">Escritura</option>
            <option value="2">Papel</option>
            <option value="3">Archivo</option>
            <option value="4">Artistica</option>
            <option value="5">Consumibles</option>
        
        </select>

        <button type="submit">Actualizar</button>
    </form>

    
</body>
</html>