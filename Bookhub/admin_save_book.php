<?php
// admin_save_book.php - NO AUTHENTICATION
require_once 'phpconfig.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if ($data === null) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid JSON data'
        ]);
        exit;
    }
    
    $id = $data['id'] ?? null;
    $title = trim($data['title'] ?? '');
    $author = trim($data['author'] ?? '');
    $year = isset($data['year']) ? intval($data['year']) : 2024;
    $category = trim($data['category'] ?? 'fiction');
    $type = trim($data['type'] ?? 'online');
    $rank = isset($data['rank']) && $data['rank'] !== '' ? intval($data['rank']) : null;
    $description = trim($data['description'] ?? '');
    $cover_url = trim($data['cover_url'] ?? '');
    
    // Basic validation
    if (empty($title) || empty($author)) {
        echo json_encode([
            'success' => false, 
            'message' => 'Title and author are required'
        ]);
        exit;
    }
    
    try {
        if (empty($id)) {
            // Insert new book
            $sql = "INSERT INTO books (title, author, year, category, type, rank, description, cover_url, admin_id) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)";
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([$title, $author, $year, $category, $type, $rank, $description, $cover_url]);
            
            if ($result) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Book added successfully!'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to save book'
                ]);
            }
        } else {
            // Update existing book
            $sql = "UPDATE books SET title = ?, author = ?, year = ?, category = ?, type = ?, rank = ?, description = ?, cover_url = ? 
                    WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([$title, $author, $year, $category, $type, $rank, $description, $cover_url, $id]);
            
            if ($result) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Book updated successfully!'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to update book'
                ]);
            }
        }
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Only POST requests are allowed'
    ]);
}
?>