<?php
session_start();

$mensaje = $_SESSION['mensaje'] ?? null;
$tipo = $_SESSION['tipo_mensaje'] ?? null;

unset($_SESSION['mensaje']);
unset($_SESSION['tipo_mensaje']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/RegistrarProducto.css">
    <link rel="stylesheet" href="/Happy Inventory3/css/responsive.css">
    <script src="../../js/theme.js" defer></script>

    <title>Document</title>
</head>
<body>
    <h1>Registrar producto</h1>
    

    <form action="insertarProducto.php" method="POST">
        <input type="text" placeholder="Codigo del producto" name="codigo" required>
        <input type="text" placeholder="Nombre del producto" name="nombre" required>
        <input type="number" placeholder="Precio" name="precio" step="0.01" required>
        <input type="number" placeholder="Cantidad" name="cantidad"  required>
         <select name="categoria" id="categoria"  require>
            <option value="1">Escritura</option>
            <option value="2">Papel</option>
            <option value="3">Archivo</option>
            <option value="4">Artistica</option>
            <option value="5">Consumibles</option>
        
        </select>
        <button type="submit">Registrar</button>
    </form>
<?php if ($mensaje): ?>
        <section class="mensaje-<?php echo htmlspecialchars($tipo); ?>" 
             style="padding: 10px; border: 1px solid; margin-bottom: 15px; background-color: 
             <?php echo $tipo == 'exito' ? '#d4edda' : '#f8d7da'; ?>
             ; color: 
             <?php echo $tipo == 'exito' ? '#155724' : '#721c24'; ?>
             ; border-color: 
             <?php echo $tipo == 'exito' ? '#c3e6cb' : '#f5c6cb'; ?>;">
            <p><?php echo $mensaje; ?></p>
    </section>
    <?php endif; ?>
    
</body>
</html>