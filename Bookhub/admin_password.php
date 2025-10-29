<?php
require_once 'phpconfig.php';

header('Content-Type: text/html; charset=utf-8');

echo "<h1>Admin Password Debug</h1>";

try {
    // Database থেকে admin user নিন
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = 'admin'");
    $stmt->execute();
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<p><strong>Database Password Hash:</strong> " . $admin['password'] . "</p>";
        
        // Test different passwords
        $test_passwords = ['admin123', 'password', '123456', 'admin'];
        
        foreach ($test_passwords as $test_pw) {
            $result = password_verify($test_pw, $admin['password']);
            echo "<p>Testing '$test_pw': " . ($result ? "✅ <strong>MATCHES!</strong>" : "❌ No match") . "</p>";
        }
        
        // Show what the hash should be for admin123
        $correct_hash = password_hash('admin123', PASSWORD_DEFAULT);
        echo "<p><strong>Correct hash for 'admin123':</strong> " . $correct_hash . "</p>";
        
    } else {
        echo "<p>Admin user not found in database</p>";
    }
    
} catch (Exception $e) {
    echo "<p>Error: " . $e->getMessage() . "</p>";
}

// Password reset form
echo '<h2>Reset Admin Password</h2>
<form method="post">
    New Password: <input type="text" name="new_password" value="admin123">
    <input type="submit" name="reset_password" value="Reset Password">
</form>';

if (isset($_POST['reset_password'])) {
    $new_password = $_POST['new_password'];
    $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
    
    try {
        $stmt = $pdo->prepare("UPDATE admin_users SET password = ? WHERE username = 'admin'");
        $stmt->execute([$new_hash]);
        
        echo "<p style='color: green;'>✅ Password reset to: <strong>$new_password</strong></p>";
        echo "<p>New hash: $new_hash</p>";
        
        // Verify
        $stmt = $pdo->prepare("SELECT password FROM admin_users WHERE username = 'admin'");
        $stmt->execute();
        $user = $stmt->fetch();
        
        if (password_verify($new_password, $user['password'])) {
            echo "<p style='color: green;'>✅ Verification SUCCESS!</p>";
        } else {
            echo "<p style='color: red;'>❌ Verification FAILED!</p>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    }
}
?>