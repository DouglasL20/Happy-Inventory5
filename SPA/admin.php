<?php
// SPA/admin.php - interfaz de administración protegida para editar y previsualizar la SPA
if (session_status() === PHP_SESSION_NONE) session_start();

// Requiere rol admin (1)
if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 1) {
    // Redirigir al inicio de sesión si no está autenticado como admin
    header('Location: /Happy Inventory3/view/viewUsers/InicioSeccion.php');
    exit();
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>SPA Admin - Editor y Preview</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#0f1720;color:#fff}
    .wrap{display:flex;gap:16px;padding:16px}
    .panel{background:#07101a;border:1px solid rgba(255,255,255,0.04);padding:12px;border-radius:8px;flex:1;min-width:300px}
    .panel.preview{flex:2;min-width:600px}
    label{display:block;font-size:0.85rem;margin-bottom:6px;color:#9fb7c9}
    input[type=text],textarea{width:100%;padding:8px;border-radius:6px;border:1px solid #12343f;background:#071a20;color:#fff}
    .row{display:flex;gap:8px}
    .btn{display:inline-block;background:#16a34a;padding:8px 12px;border-radius:6px;color:#fff;cursor:pointer;border:none}
    .muted{color:#8aa6b4;font-size:0.9rem}
    iframe{width:100%;height:80vh;border:1px solid #12343f;border-radius:6px}
    .small{font-size:0.85rem}
  </style>
</head>
<body>
  <div style="padding:12px 16px">
    <h2 style="margin:0 0 12px">SPA - Editor y Preview (Admin)</h2>
    <p class="muted">Interfaz administrativa protegida. Guarda cambios para actualizar la vista pública o usa "Enviar a preview" para ver cambios inmediatos en el iframe.</p>
  </div>

  <div class="wrap">
    <div class="panel">
      <h3 style="margin-top:0">Editor rápido</h3>

      <div class="form-group">
        <label for="spa_title">Título principal (spa.title)</label>
        <input id="spa_title" type="text" data-key="spa.title">
      </div>

      <div class="form-group">
        <label for="spa_hero_title">Hero title (spa.hero_title)</label>
        <input id="spa_hero_title" type="text" data-key="spa.hero_title">
      </div>

      <div class="form-group">
        <label for="spa_hero_span">Hero highlight (spa.hero_span)</label>
        <input id="spa_hero_span" type="text" data-key="spa.hero_span">
      </div>

      <div class="form-group">
        <label for="spa_button_demo">Botón demo (spa.button_demo)</label>
        <input id="spa_button_demo" type="text" data-key="spa.button_demo">
      </div>

      <h4 class="small">Características (1..4)</h4>
      <div class="form-group">
        <label for="spa_f1_t">F1 título</label>
        <input id="spa_f1_t" type="text" data-key="spa.feature_1.title">
      </div>
      <div class="form-group">
        <label for="spa_f1_d">F1 desc</label>
        <input id="spa_f1_d" type="text" data-key="spa.feature_1.desc">
      </div>

      <div style="margin-top:8px;display:flex;gap:8px;align-items:center">
        <button id="btn-preview" class="btn">Enviar a preview</button>
        <button id="btn-save" class="btn" style="background:#0ea5e9">Guardar en DB</button>
        <span id="status" class="muted">Cargando...</span>
      </div>

      <hr style="border-color:#12343f;margin:12px 0">
      <p class="muted small">También puedes editar estos campos desde la sección Ajustes dentro del panel principal.</p>
    </div>

    <div class="panel preview">
      <h3 style="margin-top:0">Preview</h3>
      <iframe id="preview-frame" src="singlepage.html"></iframe>
    </div>
  </div>

  <script src="admin.js"></script>
</body>
</html>
