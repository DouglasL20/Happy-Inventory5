<?php

//post para guardar  tasa del dolar

$tasa_actual = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if (isset($_POST['tasa_dolar']) && is_numeric($_POST['tasa_dolar'])) {

        $_SESSION['precioDolar'] = (float) $_POST['tasa_dolar'];
        $tasa_actual = $_SESSION['precioDolar'];
        $mensaje = "Tasa del dólar actualizada y guardada: " . number_format($tasa_actual, 2) . " Bs";
        
    } else {
        $mensaje = "Por favor, ingrese un valor numérico válido.";
    }
}

if (isset($_SESSION['precioDolar'])) {
    
     $precioDolar = $_SESSION['precioDolar'];
    $mensaje = isset($mensaje) ? $mensaje : " La tasa actual del dolar es: " . number_format($precioDolar, 2) . " Bs";
   
  
}
else {
    $mensaje = isset($mensaje) ? $mensaje : "No hay una tasa actualizada .";
    $precioDolar =250;
}


include 'conexion.php';

if (isset($_SESSION['usuario']) || isset($_SESSION['rol_id'])) {
    $usuario = $_SESSION['usuario'];
    $rol_id = $_SESSION['rol_id'];
} else {
    header("Location:view/InicioSeccion.php");
    exit();
}


//seleccionar productos de la base de datos y  permitir buscar

$sqli = $conexion->query("SELECT
    p.*,          
    c.nombre_categoria AS nombre_categoria 
FROM
    productos AS p
INNER JOIN
    categoria AS c    
ON
    p.categoria = c.id");


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/Inventario.css">
    <link rel="stylesheet" href="/Happy Inventory3/css/responsive.css">

    <title>Document</title>
</head>
<body>
    <main>
    <h1>Vender Producto</h1>
        <p ><?=$mensaje?></p>
<button id="btnAsignarTasa">Asignar Tasa Dólar</button>

<div id="miModalTasa" class="modal-overlay">
    <div class="modal-contenido">
        <span class="modal-cerrar" id="btnCerrarModal">&times;</span> 

        <h4>Definir Tasa del Dólar</h4>
        <form method="POST" action="" class="tasa">
            <label class="labelTasa" for="tasa_input">Tasa del Dólar (Bs):</label>
            <input class="inputTasa" type="number" id="tasa_input" name="tasa_dolar" step="0.01" min="0" value="<?=$tasa_actual?>" required>
            <button class="buttonTasa" type="submit">Guardar</button>
        </form>
    </div>
</div>
<script src="../../js/mostrartasa.js"></script>

    <table>
        <thead>
             <tr>
                 <th>ID</th>
                 <th>Codigo</th>
                 <th>Nombre del producto</th>
                 <th>Categoria</th>
                 <th>Precio $</th>
                 <th>Precio Bs</th>
                 <th>cantidad en stock</th>
                 <form action="" method="GET">
                 <th colspan="2"><input type="text" placeholder="Buscar Producto" name="buscar"></th>
                 <th colspan="2"><input type="submit" placeholder="Buscar Producto" value="Buscar" name="enviar" class="enviar"></th>
                 </form>     
             </tr>
             
             
        </thead>  
        
        <tbody>
<!--Buscar productos y buscar productos -->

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

            <td>
                <form action="agregarCarrito.php" method="post">
                    <input type="hidden" name='producto_id' value="<?= $row['id'] ?>"> 
                    <input type="number" class="cantidad" name='cantidad' value='1' min='1' style='width: 50px;'>
                    <button type="submit" class="agregar">Agregar</button>
                </form>
            </td>

           
   
            </tr>
        <?php endwhile; ?>
        
        <?php }else{ ?>

            <!--Mostrar productois del inventario y agregar a carrito-->
        <?php while($row=mysqli_fetch_array($sqli)):?>
            <tr>
            <td><?=$row['id']?></td>  
            <td><?=$row['codigo']?></td>  
             
            <td><?=$row['nombre']?></td>
            <td><?=$row['nombre_categoria']?></td>  
            <td><?=$row['precio']." $"?></td>
            <td><?=$row['precio']*$precioDolar." Bs"?></td>
            <td><?=$row['cantidad']?></td>
            <td>
                <form action="agregarCarrito.php" method="post">
                    <input type="hidden" name="producto_id" value="<?= $row['id'] ?>">
                    <input type="number" class="cantidad" name='cantidad' value='1' min='1' style='width: 50px;'>
                    <button type="submit" class="agregar">Agregar</button>
                </form>
            </td>
             <td>
             

            </tr>
        <?php endwhile; ?>
        <?php }?>
        
        
        </tbody>
    </table> 

  <!--Mostrar productois seleccionados al carrito y eliminar o actualizar cantidad-->

    <table class="tabla_carrito">
          <h2>Productos Seleccionados</h2>

    <?php  
    if (empty($_SESSION['carrito'])) {
    echo "<p>El carrito de compras está vacíooo.</p>";
} else {
    $total_a_pagar = 0; ?>

          <thead>
            
             <tr>
                 <th>Producto</th>
                 <th>Precio Unitario</th>
                 <th>Cantidad</th>
                 <th>Subtotal</th>  

                 <th></th>  
             </tr>
          </thead>
          
          <tbody>

  <!--Mostrar detalles de los productos seleccionades para la venta-->

      <?php foreach ($_SESSION['carrito'] as $id => $item) {
        $subtotal = $item['precio'] * $item['cantidad'];
        $total_a_pagar += $subtotal;
        ?>
            <tr>
                <td><?php echo  htmlspecialchars($item['nombre'])?></td>
                <td><?php echo "$".number_format($item['precio'], 2)?></td>
                <td><?php echo  $item['cantidad'] ?></td>
                <td><?php echo "$". number_format($subtotal, 2)?></td>
                <td>
                <form action="Eliminar.php" method="post">
                    <input type="hidden" name="producto_id" value="<?= $id ?>">
                    <button type="submit" class="eliminar">Eliminar</button>
                </form>
                </td>
                <td>
                <form action="actualizarCarrito.php" method="post">
                    <input type="hidden" name="producto_id" value="<?= $id  ?>">
                    <input type="number" class="cantidad" name='nueva_cantidad' value='1' min='1' style='width: 50px;'>
                    <button type="submit" class="actualizar">Actualizar Cantidad</button>
                </form>
            </td>

            </tr>

        <?php } ?>

          </tbody>
    </table>

    <h3><?php echo "Total a Pagar: $" . number_format($total_a_pagar, 2) ?></h3>
    <h3><?php echo "Bs: " . number_format($total_a_pagar, 2) * $precioDolar?></h3>

     <form action="venderCarrito.php" method="post" onsubmit="return confirmarEliminacion(this)">
    <button type="submit" class="vender" <?php echo empty($_SESSION['carrito']) ? 'disabled' : ''; ?>>
        Registrar Venta
    </button>
</form>


     <!--para finalizar la venta y restar produsto del stock-->

    
   
   <?php } ?>
   <?php if (isset($_SESSION['mensaje_carrito'])): ?>
    <article style="

    
        padding: 10px; 
        margin-bottom: 20px; 
        border: 1px solid #ddd; 
        background-color: #25b651ff; 
        color: #ffffffff; 
        border-radius: 5px;"
    >
        <?php 
        // Mostrar el contenido del mensaje
        echo htmlspecialchars($_SESSION['mensaje_carrito']); 
        
        // ELIMINAR el mensaje de la sesión

        unset($_SESSION['mensaje_carrito']); 
        ?>
    </article>
<?php endif; ?>
      </main>
       <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     <script src="../../js/functions.js"></script>

</body>
<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
</html>
</html>
