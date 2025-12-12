
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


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
    <title>Happy Inventory - Iniciar Sesión</title>
    <link rel="stylesheet" href="../../css/InicioSeccion.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/Happy Inventory3/css/responsive.css">
</head>
<body>

    <div class="login-container">
        
        <section class="login-art">
            <h1 class="system-title">INVENTARIO :</h1>
            <h2 class="system-subtitle">GESTIÓN INTELIGENTE</h2>
            <p class="system-tagline">Optimiza tu stock, maximiza tu eficiencia</p>
            
            <article class="inventory-graphic">
                <i class="fas fa-boxes fa-4x"></i>
                <i class="fas fa-barcode fa-3x"></i>
            </article>
        </section>

        <section class="login-form">
            <article class="form-header">
                <i class="fas fa-warehouse fa-3x"></i>
                <h3>INICIAR SESIÓN</h3>
            </article>
            
            <form action="verificarUsuario.php" method="POST">
                <article class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" placeholder="Nombre de usuario" name="nombre" required>
                </article>
                
                <article class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" placeholder="Contraseña" name="contraseña" required>
                </article>
                
                <button type="submit" class="btn-ingresar">INGRESAR</button>
                
                
                <?php if ($mensaje): ?>
        <section class="mensaje-<?php echo htmlspecialchars($tipo); ?>" 
             style="padding: 5px; border: 1px solid;  margin-bottom: 15px; margin-top: 15px; background-color: 
             <?php echo $tipo == 'exito' ? '#d4edda' : '#f8d7da'; ?>
             ; color: 
             <?php echo $tipo == 'exito' ? '#155724' : '#721c24'; ?>
             ; border-color: 
             <?php echo $tipo == 'exito' ? '#c3e6cb' : '#f5c6cb'; ?>;">
            <p><?php echo $mensaje; ?></p>
    </section>
    <?php endif; ?>
            </form>
        </section>

    </div>

    <script>
        // Deshabilitar el botón de atrás del navegador
        history.pushState(null, null, location.href);
        window.onpopstate = function () {
            history.go(1);
        };
    </script>

</body>
</html>
