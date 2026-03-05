<?php
require_once 'controllers/AuthController.php';
require_once 'config/email.php';

$authController = new AuthController();

// Check if user is already logged in
if ($authController->isLoggedIn()) {
    header('Location: index.php');
    exit();
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!$authController->verifyCSRFToken($_POST['csrf_token'])) {
        header('Location: index.php?register_error=csrf');
        exit();
    }

    // Sanitize inputs
    $username = $authController->sanitizeInput($_POST['username']);
    $email = $authController->sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    // Handle registration
    $result = $authController->register($username, $email, $password, $confirmPassword);

    if ($result['success']) {
        // Send verification email
        $emailService = new EmailService();
        if ($emailService->sendVerificationEmail($email, $username, $result['token'])) {
            header('Location: index.php?registered=1');
            exit();
        } else {
            header('Location: index.php?register_error=email_send_failed');
            exit();
        }
    } else {
        // if controller returned a list of validation errors, stash them in session
        if (isset($result['errors']) && is_array($result['errors'])) {
            $_SESSION['register_errors'] = $result['errors'];
            header('Location: index.php?register_error=validation');
        } elseif (isset($result['error'])) {
            header('Location: index.php?register_error=' . $result['error']);
        } else {
            header('Location: index.php?register_error=validation');
        }
        exit();
    }
} else {
    // Not a POST request
    header('Location: index.php');
    exit();
}
?>