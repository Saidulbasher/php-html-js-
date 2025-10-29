<?php
// admin_get_stats.php
require_once 'phpconfig.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    // Get total books
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM books");
    $stmt->execute();
    $books = $stmt->fetch()['count'];
    
    // Get total messages
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM contact_messages");
    $stmt->execute();
    $messages = $stmt->fetch()['count'];
    
    // Get total comments
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM comments");
    $stmt->execute();
    $comments = $stmt->fetch()['count'];
    
    // Get total publishers
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM publishers");
    $stmt->execute();
    $publishers = $stmt->fetch()['count'];
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'total_books' => $books,
            'total_messages' => $messages,
            'total_comments' => $comments,
            'total_publishers' => $publishers
        ]
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>