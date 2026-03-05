# Secure Email Authentication System

A secure PHP & MySQL web application featuring user registration, email verification, and secure login with modern security practices.

## Project Structure

```
php-email-auth/
├── index.php                 # Main entry point
├── config/
│   ├── db.php               # Database configuration
│   └── email.php            # Email service configuration
├── controllers/
│   └── AuthController.php   # Authentication logic
├── models/
│   └── User.php             # User model for database operations
├── views/
│   ├── home.php             # Home page with login/register forms
│   ├── login.php            # Login page
│   ├── register.php         # Registration page
│   ├── verify.php           # Email verification page
│   ├── dashboard.php        # User dashboard
│   └── templates/
│       ├── header.php       # HTML header template
│       └── footer.php       # HTML footer template
├── public/
│   └── style.css            # CSS styles
├── database.sql             # Database schema
├── composer.json            # PHP dependencies
├── vendor/                  # Composer dependencies (auto-generated)
├── register.php             # Registration handler
├── login.php                # Login handler
├── verify.php               # Email verification handler
└── logout.php               # Logout handler
```

## Features

- **Secure User Registration**: Email verification required
- **Password Security**: Argon2ID hashing with strong requirements
- **Session Management**: Secure sessions with regeneration
- **CSRF Protection**: Token-based CSRF prevention
- **Rate Limiting**: Brute force attack prevention
- **Email Verification**: SMTP-based email verification
- **Modern UI**: Responsive design with CSS

## Security Features

- Argon2ID password hashing
- Email verification for account activation
- CSRF token protection
- Rate limiting on login attempts
- Secure session management
- Input sanitization and validation
- SQL injection prevention with prepared statements

## Setup Instructions

### 1. Database Setup

1. Create a MySQL database named `php_email_auth`
2. Import the `database.sql` file to create tables:
   ```sql
   mysql -u root -p php_email_auth < database.sql
   ```
   Or use phpMyAdmin to import the file.

### 2. Email Configuration

Edit `config/email.php` and update the SMTP settings:
```php
$this->mail->Username = 'your-email@gmail.com'; // Your Gmail
$this->mail->Password = 'your-app-password';    // Gmail App Password
```

### 3. Web Server Setup

Place the project in your web server's document root:
- XAMPP: `C:\xampp\htdocs\php-email-auth\`
- WAMP: `C:\wamp\www\php-email-auth\`
- Linux: `/var/www/html/php-email-auth/`

### 4. Dependencies

Install PHP dependencies using Composer:
```bash
composer install
```

### 5. Access the Application

Open your browser and navigate to:
```
http://localhost/php-email-auth/
```

## Usage

1. **Registration**: Users must provide username, email, and strong password
2. **Email Verification**: Check email for verification link
3. **Login**: Use verified email and password to login
4. **Dashboard**: Access secure user dashboard

## Technologies Used

- **Backend**: PHP 8.2+
- **Database**: MySQL 5.7+
- **Email**: PHPMailer (SMTP)
- **Security**: Argon2ID, CSRF tokens, rate limiting
- **Frontend**: HTML5, CSS3, JavaScript

## Security Best Practices Implemented

- Password hashing with Argon2ID
- Email verification before account activation
- CSRF protection on all forms
- Rate limiting to prevent brute force attacks
- Secure session management
- Input validation and sanitization
- Prepared statements for SQL queries
- HTTPS-ready session configuration

## Development

### File Structure Explanation

- `index.php`: Entry point that loads the home view
- `controllers/AuthController.php`: Handles all authentication logic
- `models/User.php`: Database operations for users
- `views/`: Contains all HTML templates
- `config/`: Configuration files
- `public/`: Public assets (CSS, JS, images)

### Adding New Features

1. Create new methods in `AuthController.php`
2. Add corresponding database operations in `User.php`
3. Create new view files in `views/`
4. Update routes in appropriate handler files

## License

This project is for educational purposes.