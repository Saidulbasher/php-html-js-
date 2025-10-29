<?php
// comments.php - DEBUG VERSION
require_once 'phpconfig.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// Log the request for debugging
error_log("Comment API called: " . $_SERVER['REQUEST_METHOD']);
error_log("POST data: " . file_get_contents('php://input'));

// POST request - Add new comment
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    error_log("Received input: " . print_r($input, true));
    
    // Get user_id from session if available, otherwise use default
    session_start();
    $user_id = $_SESSION['user_id'] ?? ($input['user_id'] ?? 4);
    $comment = trim($input['comment'] ?? '');
    $rating = isset($input['rating']) ? intval($input['rating']) : null;
    $page_type = $input['page_type'] ?? 'home';
    $book_id = $input['book_id'] ?? null;
    
    error_log("Processed data - User ID: $user_id, Comment: $comment, Page: $page_type, Book ID: $book_id");
    
    // Validation
    if (empty($comment)) {
        error_log("Validation failed: Empty comment");
        echo json_encode([
            'success' => false,
            'message' => 'Comment text is required'
        ]);
        exit;
    }
    
    try {
        // Check database connection
        error_log("Database connection check...");
        
        // First, let's check if the users table has the user we're trying to use
        $check_user_sql = "SELECT id FROM users WHERE id = ?";
        $check_user_stmt = $pdo->prepare($check_user_sql);
        $check_user_stmt->execute([$user_id]);
        $user_exists = $check_user_stmt->fetch();
        
        if (!$user_exists) {
            error_log("User ID $user_id does not exist in users table");
            echo json_encode([
                'success' => false,
                'message' => 'User does not exist'
            ]);
            exit;
        }
        
        error_log("User exists, proceeding with comment insertion...");
        
        // Insert comment
        $sql = "INSERT INTO comments (user_id, book_id, page_type, comment, rating, created_at) 
                VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = $pdo->prepare($sql);
        
        error_log("Executing SQL: $sql with params: $user_id, $book_id, $page_type, $comment, $rating");
        
        $result = $stmt->execute([$user_id, $book_id, $page_type, $comment, $rating]);
        
        if ($result) {
            $comment_id = $pdo->lastInsertId();
            error_log("Comment inserted successfully with ID: $comment_id");
            
            echo json_encode([
                'success' => true,
                'message' => 'Comment posted successfully',
                'comment_id' => $comment_id
            ]);
        } else {
            error_log("Comment insertion failed");
            echo json_encode([
                'success' => false,
                'message' => 'Failed to insert comment into database'
            ]);
        }
        
    } catch (PDOException $e) {
        error_log("Database error in POST: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
    exit;
}

// GET request - Load comments (keep this for completeness)
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $page_type = $_GET['page_type'] ?? 'home';
    $book_id = $_GET['book_id'] ?? null;
    
    try {
        if ($book_id) {
            $sql = "SELECT c.*, u.username FROM comments c LEFT JOIN users u ON c.user_id = u.id WHERE c.book_id = ? ORDER BY c.created_at DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$book_id]);
        } else {
            $sql = "SELECT c.*, u.username FROM comments c LEFT JOIN users u ON c.user_id = u.id WHERE c.page_type = ? ORDER BY c.created_at DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$page_type]);
        }
        
        $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'comments' => $comments
        ]);
        
    } catch (PDOException $e) {
        error_log("Database error in GET: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => 'Failed to load comments'
        ]);
    }
    exit;
}
?>