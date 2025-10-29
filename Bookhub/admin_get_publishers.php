<?php
// admin_get_publishers.php - NO AUTHENTICATION
require_once 'phpconfig.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    $stmt = $pdo->prepare("SELECT * FROM publishers ORDER BY name");
    $stmt->execute();
    $publishers = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'publishers' => $publishers
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>