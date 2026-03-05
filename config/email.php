<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

class EmailService {
    private $mail;

    public function __construct() {
        $this->mail = new PHPMailer(true);
        $this->configureSMTP();
    }

    private function configureSMTP() {
        try {
            // Server settings
            $this->mail->isSMTP();
            // debug level 2 for detailed SMTP conversation
            $this->mail->SMTPDebug = 2;
            // send debug output to the PHP error log instead of echoing it (prevents headers-already-sent warnings)
            $this->mail->Debugoutput = 'error_log';

            $this->mail->Host = 'smtp.gmail.com'; // Replace with your SMTP server
            $this->mail->SMTPAuth = true;
            // load SMTP credentials from environment variables to avoid hard‑coding
            // e.g. set SMTP_USER and SMTP_PASS in your environment or a .env file
            $this->mail->Username = getenv('SMTP_USER') ?: 'your-email@example.com';
            $this->mail->Password = getenv('SMTP_PASS') ?: 'your-app-password'; // placeholder, **do not commit real password**
            $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mail->Port = 587;
        } catch (Exception $e) {
            error_log("SMTP configuration failed: " . $e->getMessage());
        }
    }

    public function sendVerificationEmail($email, $username, $token) {
        try {
            // Recipients
            $this->mail->setFrom('yourgmailkayakonggichangeparasecure@gmail.com', 'Secure Auth System'); // Replace with your email
            $this->mail->addAddress($email, $username);
            $this->mail->clearReplyTos();

            // Content
            $this->mail->isHTML(true);
            $this->mail->Subject = 'Verify Your Email Address';

            $verificationLink = "http://" . $_SERVER['HTTP_HOST'] . "/php-email-auth/verify.php?token=" . $token;

            $this->mail->Body = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background-color: #4CAF50; color: white; padding: 20px; text-align: center; }
                    .content { padding: 20px; background-color: #f9f9f9; }
                    .button { display: inline-block; padding: 10px 20px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 5px; }
                    .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>Welcome to Secure Auth System</h1>
                    </div>
                    <div class='content'>
                        <h2>Hello, {$username}!</h2>
                        <p>Thank you for registering. Please click the button below to verify your email address:</p>
                        <p style='text-align: center;'>
                            <a href='{$verificationLink}' class='button'>Verify Email Address</a>
                        </p>
                        <p>If the button doesn't work, you can also copy and paste this link into your browser:</p>
                        <p><a href='{$verificationLink}'>{$verificationLink}</a></p>
                        <p>This link will expire in 24 hours.</p>
                    </div>
                    <div class='footer'>
                        <p>If you didn't create an account, please ignore this email.</p>
                    </div>
                </div>
            </body>
            </html>";

            $this->mail->AltBody = "Hello {$username},\n\nThank you for registering. Please verify your email by clicking this link: {$verificationLink}\n\nThis link will expire in 24 hours.\n\nIf you didn't create an account, please ignore this email.";

            $this->mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Email sending failed: " . $this->mail->ErrorInfo);
            return false;
        }
    }

    public function sendPasswordResetEmail($email, $username, $token) {
        try {
            // Recipients
            $this->mail->setFrom('your-email@gmail.com', 'Secure Auth System');
            $this->mail->addAddress($email, $username);
            $this->mail->clearReplyTos();

            // Content
            $this->mail->isHTML(true);
            $this->mail->Subject = 'Password Reset Request';

            $resetLink = "http://" . $_SERVER['HTTP_HOST'] . "/php-email-auth/reset-password.php?token=" . $token;

            $this->mail->Body = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background-color: #ff9800; color: white; padding: 20px; text-align: center; }
                    .content { padding: 20px; background-color: #f9f9f9; }
                    .button { display: inline-block; padding: 10px 20px; background-color: #ff9800; color: white; text-decoration: none; border-radius: 5px; }
                    .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>Password Reset Request</h1>
                    </div>
                    <div class='content'>
                        <h2>Hello, {$username}!</h2>
                        <p>You have requested to reset your password. Click the button below to reset it:</p>
                        <p style='text-align: center;'>
                            <a href='{$resetLink}' class='button'>Reset Password</a>
                        </p>
                        <p>If you didn't request this, please ignore this email.</p>
                        <p>This link will expire in 1 hour.</p>
                    </div>
                    <div class='footer'>
                        <p>If you have any issues, please contact support.</p>
                    </div>
                </div>
            </body>
            </html>";

            $this->mail->AltBody = "Hello {$username},\n\nYou have requested to reset your password. Click this link to reset it: {$resetLink}\n\nIf you didn't request this, please ignore this email.\n\nThis link will expire in 1 hour.";

            $this->mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Password reset email sending failed: " . $this->mail->ErrorInfo);
            return false;
        }
    }
}
?>