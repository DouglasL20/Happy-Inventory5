
       <?php
session_start();
if (isset($_SESSION['usuario']) || isset($_SESSION['rol_id'])) {
    $usuario = $_SESSION['usuario'];
    $rol_id = $_SESSION['rol_id'];
} else {
    header("Location:view/viewUsers/InicioSeccion.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <base target="_top">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/EstiloIndex.css">
    <link rel="stylesheet" href="css/theme.css">
    <script src="js/theme.js" defer></script>
    <title>Sistema de Inventario </title>
    
    <link rel="stylesheet" href="css/Impresiones.css"> 
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>

</head>
<body>
    <header id="content-header">
        <section class="cabecera"> 
            <img src="img/admin.webp" alt="Imagen de perfil del administrador" class="profile-picture">
            <p class="nombre-usuario"><?php echo $usuario ?></p>
        </section>

        <section class="dropdown-menu">
            <section class="dropdown-wrapper">
                <header class="user-info">
                    <h2 class="nombre-usuario"><?php echo $usuario ?></h2>
                    <h2 class="nombre-usuario"><?php echo $rol_id ?></h2>
                </header>
                <hr>
                <nav class="menu-options">
                    <a href="view/viewUsers/logout.php" class="opcion-link">
                        <figure>
                            <img src="img/cerrar.png" alt="Icono de salir">
                            <figcaption>salir</figcaption>
                        </figure>
                    </a>
                </nav>
            </section>
        </section>

        <script>
            const menu = document.querySelector('.profile-picture');
            const dropdownMenu = document.querySelector('.dropdown-menu');

            menu.addEventListener('click', () => {
                dropdownMenu.classList.toggle('show');
            });
        </script>
        
        <section class="menu-toggle">☰ Menú</section>

        <main class="app-container">
            
            <nav class="sidebar" id="sidebar">
                <header class="sidebar-header">
                    <aside class="aside" id="aside">
                        <div class="head">
                            <div class="profile">
                                <h2 class="profile-name">Sistema Gestion</h2>
                                <span class="menu"> </span>
                            </div>
                        </div>
                    </aside>
                </header>
                
                <ul class="nav-menu">
                    
                    <li class="nav-item">
                        <a href="dashboard.php" target="content-frame" class="menu-item" onclick="activar(this)"> 
                            <span class="nav-icon">🏠</span>
                            Dashboard
                        </a>
                    </li>
                    
                    <?php if($rol_id ==1){?>
                    <li class="nav-item">
                        <a href="view/viewUsers/gestion_usuarios.php" target="content-frame" class="menu-item" onclick="activar(this)">👥</span>
                            Gestionar Empleados</a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="view/viewProduct/RegistrarProducto.php" target="content-frame" class="menu-item" onclick="activar(this)"> 
                            <span class="nav-icon">➕</span>
                            Registrar nuevo producto
                        </a>
                    </li>
                    <?php } ;?>
                    
                    <li class="nav-item">
                        <a href="view/viewProduct/gestionProducto.php" target="content-frame" class="menu-item" onclick="activar(this)"> 
                            <span class="nav-icon">📦</span>
                            Inventario
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="view/viewCarrito/gestionCarrito.php" target="content-frame" class="menu-item" onclick="activar(this)"> 
                            <span class="nav-icon">💲</span>
                            Vender producto
                        </a>
                    </li>
                    
                    <?php if($rol_id ==1){?>
                    <li class="nav-item">
                        <a href="view/viewUsers/informes.php" target="content-frame" class="menu-item" onclick="activar(this)"> 
                            <span class="nav-icon">📄</span>
                            Informes
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="impresiones.php" target="content-frame" class="menu-item" onclick="activar(this)"> 
                            <span class="nav-icon">📊</span>
                            Análisis de Impresiones
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="computadoras.php" target="content-frame" class="menu-item" onclick="activar(this)"> 
                            <span class="nav-icon">💻</span>
                            Análisis de Impresiones
                        </a>
                    </li>
                    <?php } ;?>
                    
                    <li class="nav-item">
                        <a href="Ajustes.php" target="content-frame" class="menu-item" onclick="activar(this)"> 
                            <span class="nav-icon">⚙️</span>
                            Ajustes
                        </a>
                    </li>
                <br><br><br><br><br><br><br><br>
                </ul>
            </nav>

            <section class="main-content">
                <iframe id="content-frame" name="content-frame" src="dashboard.php" frameborder="0"></iframe>
            </section>
        </main>
        
        <script src="js/nav-item.js"></script>
    </header>
</body>
</html>