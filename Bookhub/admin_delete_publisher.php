<?php
// admin_delete_publisher.php - NO AUTHENTICATION
require_once 'phpconfig.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if (isset($_GET['id'])) {
    $publisherId = intval($_GET['id']);
    
    try {
        $stmt = $pdo->prepare("DELETE FROM publishers WHERE id = ?");
        $stmt->execute([$publisherId]);
        
        echo json_encode(['success' => true, 'message' => 'Publisher deleted successfully']);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'No publisher ID provided'
    ]);
}
?>