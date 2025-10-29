<?php
// admin_save_publisher.php - NO AUTHENTICATION VERSION
require_once 'phpconfig.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $id = $input['id'] ?? null;
    $name = trim($input['name'] ?? '');
    $established = $input['established'] ? intval($input['established']) : null;
    $headquarters = trim($input['headquarters'] ?? '');
    $description = trim($input['description'] ?? '');
    
    if (empty($name)) {
        echo json_encode([
            'success' => false,
            'message' => 'Publisher name is required'
        ]);
        exit;
    }
    
    try {
        if (empty($id)) {
            // Insert new publisher
            $stmt = $pdo->prepare("INSERT INTO publishers (name, established, headquarters, description, admin_id) VALUES (?, ?, ?, ?, 1)");
            $stmt->execute([$name, $established, $headquarters, $description]);
        } else {
            // Update existing publisher
            $stmt = $pdo->prepare("UPDATE publishers SET name = ?, established = ?, headquarters = ?, description = ? WHERE id = ?");
            $stmt->execute([$name, $established, $headquarters, $description, $id]);
        }
        
        echo json_encode(['success' => true, 'message' => 'Publisher saved successfully']);
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}
?>