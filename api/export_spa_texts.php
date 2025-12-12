<?php
// api/export_spa_texts.php
// Exporta el texto actual y todas las versiones a un archivo .txt descargable

require_once __DIR__ . '/../config/DatabaseSPA.php';

// Permitir sólo admins para exportar (opcionalmente podrías permitir lectura pública)
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 1) {
    http_response_code(403);
    echo "No autorizado";
    exit();
}

$db = (new DatabaseSPA())->connect();
if (!$db) {
    http_response_code(500);
    echo "Error de conexión a la base de datos";
    exit();
}

try {
    // Obtener registro principal
    $stmt = $db->prepare("SELECT id, key_name, texts, updated_at FROM spa_texts WHERE key_name = 'default' LIMIT 1");
    $stmt->execute();
    $main = $stmt->fetch(PDO::FETCH_ASSOC);

    // Obtener versiones
    $versions = [];
    if ($main) {
        $vstmt = $db->prepare("SELECT id, texts, saved_by, saved_at FROM spa_texts_versions WHERE spa_texts_id = ? ORDER BY saved_at DESC");
        $vstmt->execute([$main['id']]);
        $versions = $vstmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Construir contenido de texto
    $lines = [];
    $lines[] = "EXPORT SPA TEXTS - " . date('Y-m-d H:i:s');
    $lines[] = "";
    if ($main) {
        $lines[] = "== Current (spa_texts, key_name={$main['key_name']}, updated_at={$main['updated_at']}) ==";
        $pretty = json_encode(json_decode($main['texts']), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $lines[] = $pretty;
    } else {
        $lines[] = "No current record found.";
    }

    $lines[] = "";
    $lines[] = "== Snapshots (versions) ==";
    if (!empty($versions)) {
        foreach ($versions as $ver) {
            $lines[] = "-- snapshot id: {$ver['id']} saved_by: {$ver['saved_by']} at: {$ver['saved_at']} --";
            $pretty = json_encode(json_decode($ver['texts']), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            $lines[] = $pretty;
            $lines[] = "";
        }
    } else {
        $lines[] = "No snapshots found.";
    }

    $content = implode("\n", $lines);

    // Enviar como descarga .txt
    $filename = 'spa_texts_export_' . date('Y-m-d_H-i-s') . '.txt';
    header('Content-Type: text/plain; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    echo $content;
    exit();

} catch (PDOException $e) {
    http_response_code(500);
    echo "Error: " . $e->getMessage();
}
