<?php
require_once 'controllers/AuthController.php';

$authController = new AuthController();
$authController->logoutUser();

header('Location: index.php?logged_out=1');
exit();
?>