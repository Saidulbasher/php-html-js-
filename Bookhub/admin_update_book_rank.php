<?php
require_once 'phpconfig.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $id = intval($input['id'] ?? 0);
    $rank = intval($input['rank'] ?? 0);
    
    if (!$id || $rank < 1 || $rank > 10) {
        echo json_encode(['success' => false, 'message' => 'Invalid rank (must be 1-10)']);
        exit;
    }
    
    try {
        // Check if book is top10 type
        $checkStmt = $pdo->prepare("SELECT type FROM books WHERE id = ?");
        $checkStmt->execute([$id]);
        $book = $checkStmt->fetch();
        
        if (!$book || $book['type'] !== 'top10') {
            echo json_encode(['success' => false, 'message' => 'Only Top 10 books can have ranks']);
            exit;
        }
        
        // Check if rank is already taken
        $rankStmt = $pdo->prepare("SELECT id FROM books WHERE type = 'top10' AND rank = ? AND id != ?");
        $rankStmt->execute([$rank, $id]);
        $existing = $rankStmt->fetch();
        
        if ($existing) {
            echo json_encode(['success' => false, 'message' => "Rank #$rank is already taken"]);
            exit;
        }
        
        // Update the rank
        $stmt = $pdo->prepare("UPDATE books SET rank = ? WHERE id = ?");
        $result = $stmt->execute([$rank, $id]);
        
        echo json_encode(['success' => true, 'message' => 'Book rank updated']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
}
?>