<?php
require_once 'admin_auth.php';
requireAdminAuth();
require_once 'phpconfig.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $to_email = trim($input['to_email'] ?? '');
    $subject = trim($input['subject'] ?? '');
    $message = trim($input['message'] ?? '');
    
    if (empty($to_email) || empty($subject) || empty($message)) {
        echo json_encode([
            'success' => false,
            'message' => 'All fields are required'
        ]);
        exit;
    }
    
    if (!filter_var($to_email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid email address'
        ]);
        exit;
    }
    
    try {
        // For demo purposes, we'll just log the email
        // In production, you would use PHPMailer or similar
        
        $email_data = [
            'to' => $to_email,
            'subject' => $subject,
            'message' => $message,
            'sent_at' => date('Y-m-d H:i:s')
        ];
        
        // Log email to database
        $stmt = $pdo->prepare("INSERT INTO email_logs (to_email, subject, message, sent_at) VALUES (?, ?, ?, ?)");
        $stmt->execute([$to_email, $subject, $message, $email_data['sent_at']]);
        
        // Simulate email sending (replace with actual email code)
        $headers = "From: admin@bookhub.com\r\n";
        $headers .= "Reply-To: admin@bookhub.com\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        
        // Uncomment below to actually send email
        /*
        $mail_sent = mail($to_email, $subject, $message, $headers);
        
        if ($mail_sent) {
            echo json_encode(['success' => true, 'message' => 'Email sent successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to send email']);
        }
        */
        
        // For demo - always return success
        echo json_encode([
            'success' => true, 
            'message' => 'Email queued for sending (Demo Mode)',
            'email_data' => $email_data
        ]);
        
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