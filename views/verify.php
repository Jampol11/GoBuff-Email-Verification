<?php
$pageTitle = 'Email Verification - Secure Email Authentication';
$headerTitle = 'Email Verification';
$headerSubtitle = 'Verifying your email address';

require_once dirname(__DIR__) . '/controllers/AuthController.php';

$authController = new AuthController();

require_once __DIR__ . '/templates/header.php';
?>

<div class="auth-form">
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">
            <?php
            switch ($_GET['error']) {
                case 'invalid_token':
                    echo 'Invalid or expired verification token.';
                    break;
                case 'verification_failed':
                    echo 'Email verification failed. Please try again.';
                    break;
                default:
                    echo 'An error occurred during verification.';
            }
            ?>
        </div>
        <p style="text-align: center; margin-top: 20px;">
            <a href="register.php">Register for a new account</a> | <a href="login.php">Login</a>
        </p>
    <?php elseif (isset($_GET['verified'])): ?>
        <div class="alert alert-success">
            <h3>Email Verified Successfully! ✓</h3>
            <p>Your email has been verified and you are now logged in.</p>
        </div>
        <div class="actions" style="text-align: center; margin-top: 20px;">
            <a href="../views/dashboard.php" class="btn btn-primary">Go to Dashboard</a>
        </div>
    <?php else: ?>
        <h2>Verifying Your Email...</h2>
        <p>Please wait while we verify your email address.</p>
        <div style="text-align: center; margin-top: 20px;">
            <div class="spinner"></div>
        </div>
    <?php endif; ?>
</div>

<style>
    .spinner {
        border: 4px solid #f3f3f3;
        border-top: 4px solid #4CAF50;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        animation: spin 1s linear infinite;
        margin: 0 auto;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<?php require_once __DIR__ . '/templates/footer.php'; ?>