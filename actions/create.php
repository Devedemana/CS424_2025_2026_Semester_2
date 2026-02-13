<?php
header('Content-Type: application/json');
require_once '../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Method not allowed'
    ]);
    exit;
}

// Validate required fields
$required_fields = ['name', 'location', 'event_date'];
$missing_fields = [];

foreach ($required_fields as $field) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        $missing_fields[] = $field;
    }
}

if (!empty($missing_fields)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Missing required fields: ' . implode(', ', $missing_fields)
    ]);
    exit;
}

$name = trim($_POST['name']);
$location = trim($_POST['location']);
$event_date = trim($_POST['event_date']);
$description = isset($_POST['description']) ? trim($_POST['description']) : '';

try {
    $stmt = $pdo->prepare("INSERT INTO events (name, location, event_date, description) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $location, $event_date, $description]);
    
    $lastId = $pdo->lastInsertId();
    
    http_response_code(201);
    echo json_encode([
        'success' => true,
        'data' => [
            'id' => (int)$lastId
        ]
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Failed to create event'
    ]);
}
?>
