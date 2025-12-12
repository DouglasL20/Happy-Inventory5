<?php
include 'conexion.php';
if (isset($_SESSION['usuario']) || isset($_SESSION['rol_id'])) {
    $usuario = $_SESSION['usuario'];
    $rol_id = $_SESSION['rol_id'];
      
} else {
    header("Location:view/InicioSeccion.php");
    exit();
}

$sqli = $conexion->query("SELECT
    p.*,          
    c.nombre_categoria AS nombre_categoria 
FROM
    productos AS p
INNER JOIN
    categoria AS c    
ON
    p.categoria = c.id");

$precioDolar=235;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/Happy Inventory3/css/Inventario.css">
    <link rel="stylesheet" href="/Happy Inventory3/css/responsive.css">

    <title>Document</title>
</head>
<body>
    <main>
    <h1>Inventario</h1>
    <nav>
     
    <a id="ex"  href="../../view/viewUsers/informes.php">📄 Reporte</a> 
    <?php if($rol_id ==1){?>
    <a  id="reg"  href="RegistrarProducto.php">➕ Registrar</a>
    <?php } ;?>
    </nav>
  
   
    <table>
        <thead>
             <tr>
                 <th>ID</th>
                 <th>Codigo</th>
                 <th>Nombre del producto</th>
                 <th>Categoria</th>
                 <th>Precio $</th>
                 <th>Precio Bs</th>
                 <th>Cantidad</th>
                 <form action="" method="GET">
                 <th colspan="2"><input type="text" placeholder="Buscar Producto" name="buscar"></th>
                 <th colspan="2"><input type="submit" placeholder="Buscar Producto" value="Buscar" name="enviar" class="enviar"></th>
                 </form>     
             </tr>
             
             
        </thead>  
        
        <tbody>
<!--Buscar productos y actualizar -->
      <?php if(isset($_GET['enviar'])){ ?>
        
            <?php 
            $buscar = $_GET['buscar'];
            $patronBusqueda = "%" . $buscar . "%"; 
            $stmt = $conexion->prepare("SELECT
    p.*,          
    c.nombre_categoria AS nombre_categoria 
FROM
    productos AS p
INNER JOIN
    categoria AS c    
ON
    p.categoria = c.id WHERE nombre LIKE ?");
            $stmt->bind_param("s", $patronBusqueda);
            $stmt->execute();
            $resultado = $stmt->get_result();

            while($row=$resultado->fetch_array()):?>
            <tr>
            <td><?=$row['id']?></td> 
            <td><?=$row['codigo']?></td>   
            <td><?=$row['nombre']?></td>
            <td><?=$row['nombre_categoria']?></td> 
            <td><?=$row['precio']." $"?></td>
            <td><?=$row['precio']*$precioDolar." Bs"?></td>
            <td><?=$row['cantidad']?></td>

            <?php if($rol_id ==1){?><td><a href="updateProducto.php?id=<?=$row['id']?>">Editar</a></td>
            <td><a onclick="return mostrarAlerta(this)" href="deleteProducto.php?id=<?=$row['id']?>">Eliminar</a></td><?php } ;?>
            </tr>
        <?php endwhile; ?>
        
        <?php }else{ ?>

            <!--Mostrar productois del inventario -->
        <?php while($row=mysqli_fetch_array($sqli)):?>
            <tr>
            <td><?=$row['id']?></td>  
            <td><?=$row['codigo']?></td>  
             
            <td><?=$row['nombre']?></td>
            <td><?=$row['nombre_categoria']?></td>  
            <td><?=$row['precio']." $"?></td>
            <td><?=$row['precio']*$precioDolar." Bs"?></td>
            <td><?=$row['cantidad']?></td>

            <?php if($rol_id == 1){?><td><a href="updateProducto.php?id=<?=$row['id']?>">Editar</a></td>
            <td><a onclick="return mostrarAlerta(this)" href="deleteProducto.php?id=<?=$row['id']?>">Eliminar</a></td><?php } ;?>
            </tr>
        <?php endwhile; ?>
        <?php }?>
        
        
        </tbody>
    </table> 
    </main>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     <script src="../../js/alerta.js"></script>
     <hr><hr><hr><hr><hr><hr><hr><hr>
</body>
</html>
</html>