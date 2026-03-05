<?php
require_once 'controllers/AuthController.php';

$authController = new AuthController();

// Check if user is already logged in
if ($authController->isLoggedIn()) {
    header('Location: views/dashboard.php');
    exit();
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!$authController->verifyCSRFToken($_POST['csrf_token'])) {
        header('Location: index.php?error=csrf');
        exit();
    }

    // Rate limiting
    $clientIP = $_SERVER['REMOTE_ADDR'];
    if (!$authController->checkRateLimit($clientIP, 5, 900)) { // 5 attempts per 15 minutes
        header('Location: index.php?error=rate_limit');
        exit();
    }

    // Sanitize inputs
    $email = $authController->sanitizeInput($_POST['email']);
    $password = $_POST['password'];

    // Handle login
    $result = $authController->login($email, $password);

    if ($result['success']) {
        header('Location: views/dashboard.php');
        exit();
    } else {
        header('Location: index.php?error=' . $result['error']);
        exit();
    }
} else {
    // Not a POST request
    header('Location: index.php');
    exit();
}
?>