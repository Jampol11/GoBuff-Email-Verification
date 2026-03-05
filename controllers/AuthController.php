<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../config/db.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
        $this->startSecureSession();
    }

    // Start secure session
    private function startSecureSession() {
        if (session_status() === PHP_SESSION_NONE) {
            // Set secure session parameters
            ini_set('session.cookie_httponly', 1);
            ini_set('session.cookie_secure', 0); // Set to 1 for HTTPS
            ini_set('session.use_only_cookies', 1);
            ini_set('session.cookie_samesite', 'Strict');

            session_start();

            // Regenerate session ID to prevent session fixation
            if (!isset($_SESSION['initiated'])) {
                session_regenerate_id(true);
                $_SESSION['initiated'] = true;
            }
        }
    }

    // Generate CSRF token
    public function generateCSRFToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // Verify CSRF token
    public function verifyCSRFToken($token) {
        if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            return false;
        }
        return true;
    }

    // Sanitize input
    public function sanitizeInput($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    // Validate email
    public function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    // Generate verification token
    public function generateVerificationToken() {
        return bin2hex(random_bytes(32));
    }

    // Check if user is logged in
    public function isLoggedIn() {
        return isset($_SESSION['user_id']) && isset($_SESSION['username']);
    }

    // Get current user info
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        return $this->userModel->findById($_SESSION['user_id']);
    }

    // Logout user
    public function logoutUser() {
        // Clear session data
        $_SESSION = array();

        // Destroy session cookie
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }

        // Destroy session
        session_destroy();
    }

    // Rate limiting function
    public function checkRateLimit($identifier, $max_attempts = 5, $time_window = 900) {
        $conn = getDBConnection();

        // Clean old entries
        $conn->query("DELETE FROM rate_limits WHERE created_at < DATE_SUB(NOW(), INTERVAL {$time_window} SECOND)");

        // Check current attempts
        $stmt = $conn->prepare("SELECT COUNT(*) as attempts FROM rate_limits WHERE identifier = ? AND created_at > DATE_SUB(NOW(), INTERVAL {$time_window} SECOND)");
        $stmt->bind_param("s", $identifier);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row['attempts'] >= $max_attempts) {
            return false; // Rate limit exceeded
        }

        // Log this attempt
        $stmt = $conn->prepare("INSERT INTO rate_limits (identifier, created_at) VALUES (?, NOW())");
        $stmt->bind_param("s", $identifier);
        $stmt->execute();

        return true; // OK to proceed
    }

    // Handle user registration
    public function register($username, $email, $password, $confirmPassword) {
        // Validate inputs
        $errors = [];

        if (empty($username) || strlen($username) < 3 || strlen($username) > 50) {
            $errors[] = 'Username must be between 3 and 50 characters.';
        }

        if (!$this->validateEmail($email)) {
            $errors[] = 'Please enter a valid email address.';
        }

        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }

        if (!preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must contain at least one uppercase letter, one lowercase letter, and one number.';
        }

        if ($password !== $confirmPassword) {
            return ['success' => false, 'error' => 'password_mismatch'];
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        // Check if email already exists
        if ($this->userModel->emailExists($email)) {
            return ['success' => false, 'error' => 'email_exists'];
        }

        // Check if username already exists
        if ($this->userModel->usernameExists($username)) {
            return ['success' => false, 'error' => 'username_exists'];
        }

        // Generate verification token
        $verificationToken = $this->generateVerificationToken();

        // Create user
        if ($this->userModel->create($username, $email, $password, $verificationToken)) {
            return ['success' => true, 'token' => $verificationToken];
        } else {
            return ['success' => false, 'error' => 'registration_failed'];
        }
    }

    // Handle user login
    public function login($email, $password) {
        // Validate email
        if (!$this->validateEmail($email)) {
            return ['success' => false, 'error' => 'invalid_credentials'];
        }

        // Get user by email
        $user = $this->userModel->findByEmail($email);

        if (!$user) {
            return ['success' => false, 'error' => 'invalid_credentials'];
        }

        // Check if email is verified
        if (!$user['email_verified']) {
            return ['success' => false, 'error' => 'email_not_verified'];
        }

        // Verify password
        if (!$this->userModel->verifyPassword($password, $user['password'])) {
            return ['success' => false, 'error' => 'invalid_credentials'];
        }

        // Login successful
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['login_time'] = time();

        // Regenerate session ID for security
        session_regenerate_id(true);

        return ['success' => true, 'user' => $user];
    }

    // Handle email verification
    public function verifyEmail($token) {
        $user = $this->userModel->findByVerificationToken($token);

        if (!$user) {
            return ['success' => false, 'error' => 'invalid_token'];
        }

        if ($this->userModel->verifyEmail($user['id'])) {
            // Auto-login the user
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['login_time'] = time();
            session_regenerate_id(true);

            return ['success' => true, 'user' => $user];
        } else {
            return ['success' => false, 'error' => 'verification_failed'];
        }
    }
}
?>