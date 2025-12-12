<?php
// api/save_spa_texts.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/DatabaseSPA.php';

// Simple auth check: require admin session
session_start();
if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 1) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input || !is_array($input)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON']);
    exit();
}

$db = (new DatabaseSPA())->connect();
if (!$db) {
    http_response_code(500);
    echo json_encode(['error' => 'No DB connection']);
    exit();
}

try {
    // Guardar snapshot (version) antes de reemplazar
    $jsonText = json_encode($input, JSON_UNESCAPED_UNICODE);
    $savedBy = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : (isset($_SESSION['user']) ? $_SESSION['user'] : 'admin');

    // Buscar registro actual
    $stmt = $db->prepare("SELECT id, texts FROM spa_texts WHERE key_name = 'default' LIMIT 1");
    $stmt->execute();
    $current = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($current) {
        // Insertar snapshot con el texto actual
        $insertVer = $db->prepare("INSERT INTO spa_texts_versions (spa_texts_id, texts, saved_by) VALUES (?, ?, ?)");
        $insertVer->execute([$current['id'], $current['texts'], $savedBy]);
    }

    // Upsert el nuevo JSON
    $stmt = $db->prepare("INSERT INTO spa_texts (key_name, texts) VALUES ('default', ?) ON DUPLICATE KEY UPDATE texts = VALUES(texts)");
    $stmt->execute([$jsonText]);

    // Si no existía registro anterior, insertar una versión inicial (post-insert)
    if (!$current) {
        // obtener id recién insertado
        $newIdStmt = $db->prepare("SELECT id FROM spa_texts WHERE key_name = 'default' LIMIT 1");
        $newIdStmt->execute();
        $newRow = $newIdStmt->fetch(PDO::FETCH_ASSOC);
        if ($newRow) {
            $insertVer = $db->prepare("INSERT INTO spa_texts_versions (spa_texts_id, texts, saved_by) VALUES (?, ?, ?)");
            $insertVer->execute([$newRow['id'], $jsonText, $savedBy]);
        }
    }

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
