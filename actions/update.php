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
if (!isset($_POST['id']) || empty($_POST['id'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'ID is required'
    ]);
    exit;
}

$id = filter_var($_POST['id'], FILTER_VALIDATE_INT);

if ($id === false) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Invalid ID format'
    ]);
    exit;
}

try {
    // Check if event exists
    $stmt = $pdo->prepare("SELECT id FROM events WHERE id = ?");
    $stmt->execute([$id]);
    
    if (!$stmt->fetch()) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'error' => 'Event not found'
        ]);
        exit;
    }
    
    // Build update query dynamically based on provided fields
    $updates = [];
    $params = [];
    
    if (isset($_POST['name']) && !empty(trim($_POST['name']))) {
        $updates[] = "name = ?";
        $params[] = trim($_POST['name']);
    }
    
    if (isset($_POST['location']) && !empty(trim($_POST['location']))) {
        $updates[] = "location = ?";
        $params[] = trim($_POST['location']);
    }
    
    if (isset($_POST['event_date']) && !empty(trim($_POST['event_date']))) {
        $updates[] = "event_date = ?";
        $params[] = trim($_POST['event_date']);
    }
    
    if (isset($_POST['description'])) {
        $updates[] = "description = ?";
        $params[] = trim($_POST['description']);
    }
    
    if (empty($updates)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'No fields to update'
        ]);
        exit;
    }
    
    $params[] = $id;
    $sql = "UPDATE events SET " . implode(', ', $updates) . " WHERE id = ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    echo json_encode([
        'success' => true
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Failed to update event'
    ]);
}
?>
