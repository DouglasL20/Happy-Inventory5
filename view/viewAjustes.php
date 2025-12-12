<?php
// view/viewUsers/ajustes.php - Versión simplificada

// Verificar que el usuario está logueado
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario'])) {
    header("Location: InicioSeccion.php");
    exit();
}

// Obtener datos del usuario para prellenar formularios
$datos_usuario = $datos_usuario ?? [];
$mensaje = $mensaje ?? null;
$tipo_mensaje = $tipo_mensaje ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajustes - Sistema de Inventario</title>
    <link rel="stylesheet" href="css/Ajustes.css">
    <link rel="stylesheet" href="/Happy Inventory4/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <main class="ajustes-container">
        <header class="ajustes-header">
            <h1> Ajustes del Sistema</h1>
            <section class="user-info">
                <span>Usuario: <strong><?php echo htmlspecialchars($_SESSION['usuario'] ?? ''); ?></strong></span>
                <a href="dashboard.php" class="btn-dashboard">Volver al Dashboard</a>
            </section>
        </header>

        <!-- Mensajes de éxito/error -->
        <?php if (isset($mensaje) && $mensaje): ?>
            <section class="mensaje-<?php echo isset($tipo_mensaje) ? $tipo_mensaje : 'info'; ?>">
                <p><?php echo htmlspecialchars($mensaje); ?></p>
            </section>
        <?php endif; ?>

        <section class="ajustes-grid">
            <!-- Sección 1: Perfil de Usuario (SIMPLIFICADA - sin foto) -->
            <article class="ajuste-card">
                <header class="card-header">
                    <i class="fas fa-user"></i>
                    <h2>Perfil de Usuario</h2>
                </header>
                
                <section class="card-content">
                    <form action="Ajustes.php?action=actualizarPerfil" method="POST">
                        <section class="form-group">
                            <label for="nombre">Nombre de Usuario:</label>
                            <input type="text" id="nombre" name="nombre" 
                                   value="<?php echo isset($datos_usuario['nombre']) ? htmlspecialchars($datos_usuario['nombre']) : htmlspecialchars($_SESSION['usuario'] ?? ''); ?>" 
                                   required>
                        </section>

                        <section class="form-group">
                            <label for="correo">Correo Electrónico:</label>
                            <input type="email" id="correo" name="correo" 
                                   value="<?php echo isset($datos_usuario['correo']) ? htmlspecialchars($datos_usuario['correo']) : ''; ?>" 
                                   required>
                        </section>

                        <footer class="card-footer">
                            <button type="submit" class="btn-guardar">
                                <i class="fas fa-save"></i> Actualizar Perfil
                            </button>
                        </footer>
                    </form>
                </section>
            </article>

            <!-- Sección 2: Seguridad -->
            <article class="ajuste-card">
                <header class="card-header">
                    <i class="fas fa-shield-alt"></i>
                    <h2>Seguridad</h2>
                </header>
                
                <section class="card-content">
                    <form action="Ajustes.php?action=cambiarPassword" method="POST">
                        <section class="form-group">
                            <label for="password_actual">Contraseña Actual:</label>
                            <input type="password" id="password_actual" name="password_actual" required>
                        </section>

                        <section class="form-group">
                            <label for="nueva_password">Nueva Contraseña:</label>
                            <input type="password" id="nueva_password" name="nueva_password" required>
                            <small>Mínimo 6 caracteres</small>
                        </section>

                        <section class="form-group">
                            <label for="confirmar_password">Confirmar Contraseña:</label>
                            <input type="password" id="confirmar_password" name="confirmar_password" required>
                        </section>

                        <footer class="card-footer">
                            <button type="submit" class="btn-cambiar">
                                <i class="fas fa-key"></i> Cambiar Contraseña
                            </button>
                        </footer>
                    </form>
                </section>
            </article>

            <!-- Sección 3: Aplicación SPA -->
            <article class="ajuste-card">
                <header class="card-header">
                    <i class="fas fa-globe"></i>
                    <h2>Aplicación SPA</h2>
                </header>

                <section class="card-content">
                    <p>Accede a la aplicación de página única.</p>
                    <footer class="card-footer">
                        <a href="SPA/singlepage.html" target="_blank" class="btn-guardar">
                            <i class="fas fa-external-link-alt"></i> Abrir SPA
                        </a>
                        <?php if (isset($_SESSION['rol_id']) && $_SESSION['rol_id'] == 1): ?>
                            <a href="/Happy Inventory3/SPA/admin.php" target="_blank" class="btn-guardar" style="margin-left:8px;background:#0ea5e9">
                                <i class="fas fa-tools"></i> Abrir Admin SPA
                            </a>
                        <?php endif; ?>
                    </footer>
                </section>
            </article>
                <!-- Sección 4: Editor de textos de la SPA -->
                <?php if (isset($_SESSION['rol_id']) && $_SESSION['rol_id'] == 1): ?>
                <article class="ajuste-card" id="spa-editor-card">
                    <header class="card-header">
                        <i class="fas fa-edit"></i>
                        <h2>Editor de Textos - SPA</h2>
                    </header>

                    <section class="card-content">
                        <p>Desde aquí puedes editar los textos que se muestran en la SPA pública. Guarda los cambios para que se apliquen inmediatamente.</p>

                        <form id="spa-form">
                            <div class="form-group">
                                <label for="spa_title">Título principal (spa.title)</label>
                                <input type="text" id="spa_title" data-key="spa.title">
                            </div>

                            <div class="form-group">
                                <label for="spa_hero_title">Hero title (spa.hero_title)</label>
                                <input type="text" id="spa_hero_title" data-key="spa.hero_title">
                            </div>

                            <div class="form-group">
                                <label for="spa_hero_span">Hero highlight (spa.hero_span)</label>
                                <input type="text" id="spa_hero_span" data-key="spa.hero_span">
                            </div>

                            <div class="form-group">
                                <label for="spa_intro_h3_1">Intro H3 1 (spa.intro.h3_1)</label>
                                <input type="text" id="spa_intro_h3_1" data-key="spa.intro.h3_1">
                            </div>

                            <div class="form-group">
                                <label for="spa_intro_p_1">Intro P 1 (spa.intro.p_1)</label>
                                <input type="text" id="spa_intro_p_1" data-key="spa.intro.p_1">
                            </div>

                            <div class="form-group">
                                <label for="spa_button_demo">Botón Demo (spa.button_demo)</label>
                                <input type="text" id="spa_button_demo" data-key="spa.button_demo">
                            </div>

                            <h4>Características (títulos y descripciones)</h4>
                            <div class="form-group">
                                <label for="spa_f1_t">Feature 1 título (spa.feature_1.title)</label>
                                <input type="text" id="spa_f1_t" data-key="spa.feature_1.title">
                            </div>
                            <div class="form-group">
                                <label for="spa_f1_d">Feature 1 desc (spa.feature_1.desc)</label>
                                <input type="text" id="spa_f1_d" data-key="spa.feature_1.desc">
                            </div>

                            <div class="form-group">
                                <label for="spa_f2_t">Feature 2 título (spa.feature_2.title)</label>
                                <input type="text" id="spa_f2_t" data-key="spa.feature_2.title">
                            </div>
                            <div class="form-group">
                                <label for="spa_f2_d">Feature 2 desc (spa.feature_2.desc)</label>
                                <input type="text" id="spa_f2_d" data-key="spa.feature_2.desc">
                            </div>

                            <div class="form-group">
                                <label for="spa_f3_t">Feature 3 título (spa.feature_3.title)</label>
                                <input type="text" id="spa_f3_t" data-key="spa.feature_3.title">
                            </div>
                            <div class="form-group">
                                <label for="spa_f3_d">Feature 3 desc (spa.feature_3.desc)</label>
                                <input type="text" id="spa_f3_d" data-key="spa.feature_3.desc">
                            </div>

                            <div class="form-group">
                                <label for="spa_f4_t">Feature 4 título (spa.feature_4.title)</label>
                                <input type="text" id="spa_f4_t" data-key="spa.feature_4.title">
                            </div>
                            <div class="form-group">
                                <label for="spa_f4_d">Feature 4 desc (spa.feature_4.desc)</label>
                                <input type="text" id="spa_f4_d" data-key="spa.feature_4.desc">
                            </div>

                            <h4>Demo / Login / Footer</h4>
                            <div class="form-group">
                                <label for="spa_demo_title">Demo título (spa.demo.title)</label>
                                <input type="text" id="spa_demo_title" data-key="spa.demo.title">
                            </div>
                            <div class="form-group">
                                <label for="spa_demo_desc">Demo desc (spa.demo.desc)</label>
                                <input type="text" id="spa_demo_desc" data-key="spa.demo.desc">
                            </div>
                            <div class="form-group">
                                <label for="spa_demo_btn">Demo botón (spa.demo.button)</label>
                                <input type="text" id="spa_demo_btn" data-key="spa.demo.button">
                            </div>

                            <div class="form-group">
                                <label for="spa_login_title">Login título (spa.login.title)</label>
                                <input type="text" id="spa_login_title" data-key="spa.login.title">
                            </div>
                            <div class="form-group">
                                <label for="spa_login_desc">Login desc (spa.login.desc)</label>
                                <input type="text" id="spa_login_desc" data-key="spa.login.desc">
                            </div>
                            <div class="form-group">
                                <label for="spa_login_btn">Login botón (spa.login.button)</label>
                                <input type="text" id="spa_login_btn" data-key="spa.login.button">
                            </div>

                            <div class="form-group">
                                <label for="spa_footer_title">Footer título (spa.footer.title)</label>
                                <input type="text" id="spa_footer_title" data-key="spa.footer.title">
                            </div>
                            <div class="form-group">
                                <label for="spa_footer_company">Footer empresa (spa.footer.company)</label>
                                <input type="text" id="spa_footer_company" data-key="spa.footer.company">
                            </div>

                            <div class="form-group">
                                <label for="spa_footer_copyright">Footer copyright (spa.footer.copyright)</label>
                                <input type="text" id="spa_footer_copyright" data-key="spa.footer.copyright">
                            </div>

                            <footer class="card-footer">
                                <button type="button" id="btn-save-spa" class="btn-guardar"><i class="fas fa-save"></i> Guardar cambios SPA</button>
                                <span id="spa-save-status" class="muted" style="margin-left:12px"></span>
                            </footer>
                        </form>
                    </section>
                </article>
                <?php endif; ?>
        
        </section>
    </main>

    <script>
    // Mostrar/ocultar contraseñas
    document.querySelectorAll('input[type="password"]').forEach(input => {
        const toggle = document.createElement('span');
        toggle.className = 'toggle-password';
        toggle.innerHTML = '<i class="fas fa-eye"></i>';
        toggle.style.cursor = 'pointer';
        toggle.style.marginLeft = '10px';
        
        toggle.addEventListener('click', function() {
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
        
        input.parentNode.appendChild(toggle);
    });
    </script>

    <script>
    // SPA editor: cargar valores y guardar via API
    document.addEventListener('DOMContentLoaded', function(){
        const spaForm = document.getElementById('spa-form');
        const status = document.getElementById('spa-save-status');
        const btnSave = document.getElementById('btn-save-spa');
        if (!spaForm) return; // no mostrar si no existe

        // Cargar textos actuales
        fetch('/Happy Inventory3/api/get_spa_texts.php')
            .then(r => r.json())
            .then(data => {
                // rellenar inputs con data-key
                spaForm.querySelectorAll('[data-key]').forEach(input => {
                    const key = input.getAttribute('data-key');
                    if (data.hasOwnProperty(key)) input.value = data[key];
                });
            }).catch(err => {
                console.error('Error cargando textos SPA', err);
            });

        btnSave.addEventListener('click', function(){
            status.textContent = 'Guardando...';
            // construir objeto con todos los valores
            const payload = {};
            spaForm.querySelectorAll('[data-key]').forEach(input => {
                payload[input.getAttribute('data-key')] = input.value;
            });

            fetch('/Happy Inventory3/api/save_spa_texts.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            }).then(r => r.json())
              .then(resp => {
                  if (resp && resp.success) {
                      status.textContent = 'Guardado correctamente.';
                      setTimeout(()=> status.textContent = '', 3000);
                  } else {
                      status.textContent = 'Error guardando.';
                      console.error(resp);
                  }
              }).catch(err => {
                  status.textContent = 'Error guardando.';
                  console.error('Error al guardar SPA', err);
              });
        });
    });
    </script>
    <br><br><br><br><br><br><br>
</body>
</html>