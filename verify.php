<?php
require_once 'controllers/AuthController.php';

$authController = new AuthController();

// Check if token is provided
if (!isset($_GET['token']) || empty($_GET['token'])) {
    header('Location: index.php?error=invalid_token');
    exit();
}

$token = $authController->sanitizeInput($_GET['token']);

// Handle email verification
$result = $authController->verifyEmail($token);

if ($result['success']) {
    header('Location: index.php?verified=1');
    exit();
} else {
    header('Location: index.php?error=' . $result['error']);
    exit();
}
?>