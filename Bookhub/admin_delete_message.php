<?php
// admin_delete_message.php - NO AUTHENTICATION
require_once 'phpconfig.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if (isset($_GET['id'])) {
    $messageId = intval($_GET['id']);
    
    try {
        $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->execute([$messageId]);
        
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'No message ID provided'
    ]);
}
?>