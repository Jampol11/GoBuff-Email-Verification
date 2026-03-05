<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Secure Email Authentication System'; ?></title>
    <link rel="stylesheet" href="/php-email-auth/public/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><?php echo isset($headerTitle) ? $headerTitle : 'Secure Email Authentication System'; ?></h1>
            <p><?php echo isset($headerSubtitle) ? $headerSubtitle : 'A secure way to register and login with email verification'; ?></p>
        </header>

        <main>