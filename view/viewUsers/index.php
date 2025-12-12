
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
    <h1>Registrar Empleado</h1>
    

    <form action="insertarUsuario.php" method="POST" class="registraUsuario">
        <input type="text" placeholder="Nombre" name="nombre" required>
        <input type="email" placeholder="Correo Electrónico" name="correo" required>
        <input type="password" placeholder="Contraseña" name="contraseña" required>
        <select name="rol_id" id="rol_id"  require>
            <option value="1">Admin</option>
            <option value="2">Empleado</option>
        </select>
        <button type="submit">Registrar</button>
        
        
    </form>

    
    

    <h1>Empleados Registrados</h1>
    
    <table>
        <thead>
         <tr>
            <th>ID</th>
            <th>Nombre del Empleado</th>
            <th>Correo Electrónico</th>
            <th>Rol </th>
        </tr>
        
        <tbody>
<!--verificar rol y mostrar  -->
             <?php
        foreach ($users as $row):?>
        <tr>
            <th><?=$row['id']?></th>
            <th><?=$row['nombre']?></th>
            <th><?=$row['correo']?></th>
             <th><?=$row['nombre_rol']?></th>

            <th><a href="update.php?id=<?=$row['id']?>">Editar</a></th>
            <th><a onclick="return mostrarAlerta(this)" href="delete.php?id=<?=$row['id']?>">Eliminar</a></th>
            </tr>
            <?php endforeach;?>
        </tbody>
       
    </thead>
    </table>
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
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     <script src="../../js/alerta.js"></script>
    <br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
</body>
</html>
