<?php
require_once 'phpconfig.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $id = intval($input['id'] ?? 0);
    $type = trim($input['type'] ?? '');
    
    if (!$id || !in_array($type, ['top10', 'online', 'printed'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid data']);
        exit;
    }
    
    try {
        // If changing from top10 to other type, remove rank
        $currentStmt = $pdo->prepare("SELECT type FROM books WHERE id = ?");
        $currentStmt->execute([$id]);
        $current = $currentStmt->fetch();
        
        $rank = null;
        if ($current && $current['type'] === 'top10' && $type !== 'top10') {
            $rank = null; // Remove rank when leaving top10
        }
        
        $stmt = $pdo->prepare("UPDATE books SET type = ?, rank = ? WHERE id = ?");
        $result = $stmt->execute([$type, $rank, $id]);
        
        echo json_encode(['success' => true, 'message' => 'Book type updated']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
}
?>