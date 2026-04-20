<?php
require_once 'config.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Handle pledge submission
    if (isset($_POST['submit_pledge'])) {
        $name = sanitize_input($_POST['name'] ?? '');
        $email = sanitize_input($_POST['email'] ?? '');
        $pledge_text = sanitize_input($_POST['pledge_text'] ?? '');
        $csrf_token = $_POST['csrf_token'] ?? '';
        $ip_address = $_SERVER['REMOTE_ADDR'];
        
        // Verify CSRF token
        if (!verify_csrf_token($csrf_token)) {
            $response['message'] = "Security validation failed. Please try again.";
        } else {
            $errors = [];
            
            if (empty($name) || strlen($name) < 2) {
                $errors[] = "Valid name is required";
            }
            
            if (empty($email) || !validate_email($email)) {
                $errors[] = "Valid email is required";
            }
            
            if (empty($pledge_text) || strlen($pledge_text) < 10) {
                $errors[] = "Please enter a meaningful pledge (at least 10 characters)";
            }
            
            if (empty($errors)) {
                if (save_pledge($conn, $name, $email, $pledge_text, $ip_address)) {
                    $response['success'] = true;
                    $response['message'] = "Thank you for taking the pledge, " . htmlspecialchars($name) . "! You are now an Ocean Guardian.";
                    
                    // Optional: Send email notification
                    $to = $email;
                    $subject = "You've taken the Ocean Guardian Pledge!";
                    $message = "Dear $name,\n\nThank you for pledging to protect our oceans. Your commitment: $pledge_text\n\nTogether we can make a difference!\n\n- OceanGuard Team";
                    $headers = "From: " . ADMIN_EMAIL;
                    @mail($to, $subject, $message, $headers);
                } else {
                    $response['message'] = "Database error. Please try again later.";
                }
            } else {
                $response['message'] = implode(", ", $errors);
            }
        }
        
        $_SESSION['pledge_response'] = $response;
        header("Location: action.php");
        exit();
    }
    
    // Handle newsletter subscription
    if (isset($_POST['subscribe_newsletter'])) {
        $email = sanitize_input($_POST['newsletter_email'] ?? '');
        
        if (validate_email($email)) {
            if (subscribe_newsletter($conn, $email)) {
                $_SESSION['newsletter_msg'] = "Successfully subscribed to newsletter!";
            } else {
                $_SESSION['newsletter_msg'] = "Email already subscribed or invalid.";
            }
        } else {
            $_SESSION['newsletter_msg'] = "Please enter a valid email address.";
        }
        
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}

header("Location: index.php");
exit();
?>