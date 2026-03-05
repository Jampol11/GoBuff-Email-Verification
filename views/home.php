<?php
$pageTitle = 'Secure Email Authentication System';
$headerTitle = 'Secure Email Authentication System';
$headerSubtitle = 'A secure way to register and login with email verification';

require_once dirname(__DIR__) . '/controllers/AuthController.php';

$authController = new AuthController();

require_once __DIR__ . '/templates/header.php';
?>

<?php if ($authController->isLoggedIn()): ?>
    <?php $user = $authController->getCurrentUser(); ?>
    <div class="welcome-section">
        <h2>Welcome back, <?php echo htmlspecialchars($user['username']); ?>!</h2>
        <div class="user-info">
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Email Verified:</strong> <?php echo $user['email_verified'] ? '<span class="verified">Yes</span>' : '<span class="unverified">No</span>'; ?></p>
            <p><strong>Member Since:</strong> <?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
        </div>
        <div class="actions">
            <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
            <a href="../logout.php" class="btn btn-secondary">Logout</a>
        </div>
    </div>
<?php else: ?>
    <div class="auth-section">
        <div class="auth-tabs">
            <button class="tab-btn active" onclick="showTab('login')">Login</button>
            <button class="tab-btn" onclick="showTab('register')">Register</button>
        </div>

        <!-- Login Form -->
        <div id="login-tab" class="auth-form">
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

            <form action="/php-email-auth/login.php" method="POST">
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
        </div>

        <!-- Registration Form -->
        <div id="register-tab" class="auth-form" style="display: none;">
            <h2>Create New Account</h2>
            <?php if (isset($_GET['registered'])): ?>
                <div class="alert alert-success">Registration successful! Please check your email for verification link.</div>
            <?php endif; ?>
            <?php if (isset($_GET['register_error'])): ?>
                <div class="alert alert-error">
                    <?php
                    // show detailed validation messages saved in session
                    if ($_GET['register_error'] === 'validation' && !empty($_SESSION['register_errors'])) {
                        echo '<ul>';
                        foreach ($_SESSION['register_errors'] as $err) {
                            echo '<li>' . htmlspecialchars($err) . '</li>';
                        }
                        echo '</ul>';
                        unset($_SESSION['register_errors']);
                    } else {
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
                    }
                    ?>
                </div>
            <?php endif; ?>

            <form action="/php-email-auth/register.php" method="POST">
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
        </div>
    </div>
<?php endif; ?>

<?php require_once 'templates/footer.php'; ?>