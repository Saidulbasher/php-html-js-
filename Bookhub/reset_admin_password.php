<?php
require_once 'phpconfig.php';

// Reset admin password to 'admin123'
$new_password = 'admin123';
$new_hash = password_hash($new_password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("UPDATE admin_users SET password = ? WHERE username = 'admin'");
    $stmt->execute([$new_hash]);
    
    echo "Password reset to: admin123<br>";
    echo "New hash: " . $new_hash . "<br>";
    
    // Verify
    $stmt = $pdo->prepare("SELECT password FROM admin_users WHERE username = 'admin'");
    $stmt->execute();
    $user = $stmt->fetch();
    
    if (password_verify('admin123', $user['password'])) {
        echo "✅ Password verification SUCCESS!";
    } else {
        echo "❌ Password verification FAILED!";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>