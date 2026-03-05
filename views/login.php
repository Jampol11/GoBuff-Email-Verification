<?php
$pageTitle = 'Login - Secure Email Authentication';
$headerTitle = 'Login to Your Account';
$headerSubtitle = 'Access your secure dashboard';

require_once dirname(__DIR__) . '/controllers/AuthController.php';

$authController = new AuthController();

require_once __DIR__ . '/templates/header.php';
?>

<div class="auth-form">
    <h2>Login to Your Account</h2>
    <?php if (isset($_GET['verified'])): ?>
        <div class="alert alert-success">Email verified successfully! You can now login.</div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">
            <?php
            switch ($_GET['error']) {
                case 'invalid_credentials':
                    echo 'Invalid email or password.';
                    break;
                case 'email_not_verified':
                    echo 'Please verify your email before logging in.';
                    break;
                case 'rate_limit':
                    echo 'Too many login attempts. Please try again later.';
                    break;
                default:
                    echo 'An error occurred. Please try again.';
            }
            ?>
        </div>
    <?php endif; ?>

    <form action="../login.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo $authController->generateCSRFToken(); ?>">

        <div class="form-group">
            <label for="login-email">Email Address</label>
            <input type="email" id="login-email" name="email" required>
        </div>

        <div class="form-group">
            <label for="login-password">Password</label>
            <input type="password" id="login-password" name="password" required>
        </div>

        <button type="submit" class="btn btn-primary btn-full">Login</button>
    </form>

    <p style="text-align: center; margin-top: 20px;">
        <a href="register.php">Don't have an account? Register here</a>
    </p>
</div>

<?php require_once __DIR__ . '/templates/footer.php'; ?>