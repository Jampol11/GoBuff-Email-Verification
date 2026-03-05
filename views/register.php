<?php
$pageTitle = 'Register - Secure Email Authentication';
$headerTitle = 'Create New Account';
$headerSubtitle = 'Join our secure authentication system';

require_once dirname(__DIR__) . '/controllers/AuthController.php';

$authController = new AuthController();

require_once __DIR__ . '/templates/header.php';
?>

<div class="auth-form">
    <h2>Create New Account</h2>
    <?php if (isset($_GET['registered'])): ?>
        <div class="alert alert-success">Registration successful! Please check your email for verification link.</div>
    <?php endif; ?>
    <?php if (isset($_GET['register_error'])): ?>
        <div class="alert alert-error">
            <?php
            switch ($_GET['register_error']) {
                case 'email_exists':
                    echo 'Email address already registered.';
                    break;
                case 'username_exists':
                    echo 'Username already taken.';
                    break;
                case 'password_mismatch':
                    echo 'Passwords do not match.';
                    break;
                case 'email_send_failed':
                    echo 'Failed to send verification email. Please try again.';
                    break;
                default:
                    echo 'Registration failed. Please try again.';
            }
            ?>
        </div>
    <?php endif; ?>

    <form action="../register.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo $authController->generateCSRFToken(); ?>">

        <div class="form-group">
            <label for="register-username">Username</label>
            <input type="text" id="register-username" name="username" required minlength="3" maxlength="50">
        </div>

        <div class="form-group">
            <label for="register-email">Email Address</label>
            <input type="email" id="register-email" name="email" required>
        </div>

        <div class="form-group">
            <label for="register-password">Password</label>
            <input type="password" id="register-password" name="password" required minlength="8">
            <small class="form-hint">Minimum 8 characters, include uppercase, lowercase, and numbers</small>
        </div>

        <div class="form-group">
            <label for="register-confirm-password">Confirm Password</label>
            <input type="password" id="register-confirm-password" name="confirm_password" required>
        </div>

        <button type="submit" class="btn btn-primary btn-full">Register</button>
    </form>

    <p style="text-align: center; margin-top: 20px;">
        <a href="login.php">Already have an account? Login here</a>
    </p>
</div>

<?php require_once __DIR__ . '/templates/footer.php'; ?>