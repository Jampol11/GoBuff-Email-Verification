<?php
$pageTitle = 'Dashboard - Secure Email Authentication';
$headerTitle = 'User Dashboard';
$headerSubtitle = 'Welcome to your secure dashboard';

require_once dirname(__DIR__) . '/controllers/AuthController.php';

$authController = new AuthController();

if (!$authController->isLoggedIn()) {
    header('Location: ../index.php');
    exit();
}

$user = $authController->getCurrentUser();

require_once __DIR__ . '/templates/header.php';
?>

<div class="dashboard-content">
    <div class="user-profile">
        <h2>Your Profile</h2>
        <div class="profile-info">
            <div class="profile-item">
                <strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?>
            </div>
            <div class="profile-item">
                <strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?>
            </div>
            <div class="profile-item">
                <strong>Email Status:</strong>
                <?php if ($user['email_verified']): ?>
                    <span class="verified">Verified ✓</span>
                <?php else: ?>
                    <span class="unverified">Not Verified</span>
                <?php endif; ?>
            </div>
            <div class="profile-item">
                <strong>Member Since:</strong> <?php echo date('F j, Y', strtotime($user['created_at'])); ?>
            </div>
            <div class="profile-item">
                <strong>Session Started:</strong> <?php echo date('F j, Y g:i A', $_SESSION['login_time']); ?>
            </div>
        </div>
    </div>

    <div class="dashboard-actions">
        <h3>Quick Actions</h3>
        <div class="action-buttons">
            <a href="profile.php" class="btn btn-primary">Edit Profile</a>
            <a href="change-password.php" class="btn btn-secondary">Change Password</a>
            <a href="../logout.php" class="btn btn-secondary">Logout</a>
        </div>
    </div>

    <div class="security-info">
        <h3>Security Information</h3>
        <div class="security-tips">
            <ul>
                <li>✅ Your password is securely hashed using Argon2ID</li>
                <li>✅ Email verification protects against fake accounts</li>
                <li>✅ Sessions are protected with secure cookies</li>
                <li>✅ CSRF protection prevents cross-site request forgery</li>
                <li>✅ Rate limiting prevents brute force attacks</li>
            </ul>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/templates/footer.php'; ?>