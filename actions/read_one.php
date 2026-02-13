<?php
header('Content-Type: application/json');
require_once '../db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'ID parameter is required'
    ]);
    exit;
}

$id = filter_var($_GET['id'], FILTER_VALIDATE_INT);

if ($id === false) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Invalid ID format'
    ]);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, name, location, event_date, description FROM events WHERE id = ?");
    $stmt->execute([$id]);
    $event = $stmt->fetch();
    
    if ($event) {
        echo json_encode([
            'success' => true,
            'data' => $event
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'error' => 'not found'
        ]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Failed to retrieve event'
    ]);
}
?>
