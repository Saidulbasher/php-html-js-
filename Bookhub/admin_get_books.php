<?php
// admin_get_books.php - NO AUTHENTICATION
require_once 'phpconfig.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    $stmt = $pdo->prepare("SELECT * FROM books ORDER BY type, rank, title");
    $stmt->execute();
    $books = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'books' => $books
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>