<?php
// admin_auth.php - SIMPLE WORKING VERSION

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_name('admin_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireAdminAuth() {
    if (!isAdminLoggedIn()) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Admin authentication required. Please login.',
            'redirect' => 'admin_login.html'
        ]);
        exit;
    }
}

function getAdminId() {
    return $_SESSION['admin_id'] ?? null;
}

function getAdminRole() {
    return $_SESSION['admin_role'] ?? null;
}
?>