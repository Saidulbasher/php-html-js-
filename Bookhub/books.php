<?php
require_once 'phpconfig.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $type = $_GET['type'] ?? '';
    $category = $_GET['category'] ?? '';
    $year = $_GET['year'] ?? '';
    
    $sql = "SELECT * FROM books WHERE 1=1";
    $params = [];
    
    if (!empty($type)) {
        $sql .= " AND type = ?";
        $params[] = $type;
    }
    
    if (!empty($category) && $category != 'all') {
        $sql .= " AND category = ?";
        $params[] = $category;
    }
    
    if (!empty($year) && $year != 'all') {
        $sql .= " AND year = ?";
        $params[] = $year;
    }
    
    if ($type == 'top10') {
        $sql .= " ORDER BY rank ASC";
    } else {
        $sql .= " ORDER BY year DESC, title ASC";
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $books = $stmt->fetchAll();
    
    echo json_encode(['success' => true, 'books' => $books]);
}
?>