<?php
// admin_get_comments.php - NO AUTHENTICATION
require_once 'phpconfig.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$page_type = $_GET['page_type'] ?? '';
$sort = $_GET['sort'] ?? 'newest';

try {
    $sql = "SELECT c.*, u.username 
            FROM comments c 
            LEFT JOIN users u ON c.user_id = u.id 
            WHERE 1=1";
    
    $params = [];
    
    if (!empty($page_type)) {
        $sql .= " AND c.page_type = ?";
        $params[] = $page_type;
    }
    
    $sql .= " ORDER BY c.created_at " . ($sort === 'oldest' ? 'ASC' : 'DESC');
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $comments = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'comments' => $comments
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>