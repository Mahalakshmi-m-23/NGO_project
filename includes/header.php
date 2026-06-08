<?php require_once __DIR__ . '/../config/app.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' . APP_NAME : APP_NAME . ' - ' . APP_TAGLINE; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container nav-container">
            <a href="<?php echo APP_URL; ?>/index.php" class="nav-logo">
                <i class="fas fa-hands-helping"></i> UnityCare
            </a>
            <button class="nav-toggle" id="navToggle">
                <i class="fas fa-bars"></i>
            </button>
            <ul class="nav-menu" id="navMenu">
                <li><a href="<?php echo APP_URL; ?>/index.php">Home</a></li>
                <li><a href="<?php echo APP_URL; ?>/about.php">About Us</a></li>
                <li><a href="<?php echo APP_URL; ?>/campaigns.php">Campaigns</a></li>
                <li><a href="<?php echo APP_URL; ?>/events.php">Events</a></li>
                <li><a href="<?php echo APP_URL; ?>/volunteer.php">Volunteer</a></li>
                <li><a href="<?php echo APP_URL; ?>/contact.php">Contact</a></li>
                <li><a href="<?php echo APP_URL; ?>/login.php" class="btn-login">Login</a></li>
            </ul>
        </div>
    </nav>
