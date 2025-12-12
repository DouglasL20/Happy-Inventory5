<?php
// api/get_spa_texts.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/DatabaseSPA.php';

$db = (new DatabaseSPA())->connect();
if (!$db) {
    http_response_code(500);
    echo json_encode(['error' => 'No DB connection']);
    exit();
}

try {
    $stmt = $db->prepare('SELECT texts FROM spa_texts WHERE key_name = ? LIMIT 1');
    $stmt->execute(['default']);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        echo $row['texts']; // already JSON
    } else {
        echo json_encode(new stdClass());
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
