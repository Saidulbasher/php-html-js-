<?php
// admin_login.php - With Both Options
session_start();
require_once 'phpconfig.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $username = $input['username'] ?? '';
    $password = $input['password'] ?? '';
    
    // OPTION 1: Hardcoded login (always works)
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = 'admin';
        $_SESSION['admin_role'] = 'superadmin';
        
        echo json_encode([
            'success' => true,
            'message' => 'Login successful! (Hardcoded)',
            'user' => ['username' => 'admin', 'role' => 'superadmin']
        ]);
        exit;
    }
    
    // OPTION 2: Database login
    try {
        $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ? AND is_active = 1");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        
        if ($admin) {
            // Debug info
            error_log("Database hash: " . $admin['password']);
            error_log("Input password: " . $password);
            
            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_role'] = $admin['role'];
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Login successful! (Database)',
                    'user' => [
                        'id' => $admin['id'],
                        'username' => $admin['username'],
                        'role' => $admin['role']
                    ]
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Database: Password incorrect. Try: admin123'
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'User not found in database'
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage()
        ]);
    }
}
?>