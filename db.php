<?php
// Database connection configuration
// Update these credentials with your actual database details

$host = 'localhost';
$dbname = 'mobileapps_2026B_edem_anagbah';
$username = 'edem.anagbah';  // Update this
$password = 'Ed24emk@2026';  // Update this

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database connection failed'
    ]);
    exit;
}
?>
