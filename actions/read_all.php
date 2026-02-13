<?php
header('Content-Type: application/json');
require_once '../db.php';

try {
    $stmt = $pdo->query("SELECT id, name, location, event_date, description FROM events ORDER BY event_date ASC");
    $events = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'data' => $events
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Failed to retrieve events'
    ]);
}
?>
