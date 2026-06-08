<?php
require_once __DIR__ . '/../config/app.php';

if (!isLoggedIn()) {
    redirect(APP_URL . '/login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' . APP_NAME : APP_NAME . ' Dashboard'; ?></title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/public/css/style.css">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/public/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dashboard-body">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-hands-helping"></i> UnityCare</h2>
            <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-times"></i></button>
        </div>
        <nav class="sidebar-nav">
            <?php if (hasRole('admin')): ?>
                <a href="<?php echo APP_URL; ?>/admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="<?php echo APP_URL; ?>/admin/donors.php"><i class="fas fa-hand-holding-heart"></i> Donors</a>
                <a href="<?php echo APP_URL; ?>/admin/volunteers.php"><i class="fas fa-users"></i> Volunteers</a>
                <a href="<?php echo APP_URL; ?>/admin/campaigns.php"><i class="fas fa-bullhorn"></i> Campaigns</a>
                <a href="<?php echo APP_URL; ?>/admin/donations.php"><i class="fas fa-donate"></i> Donations</a>
                <a href="<?php echo APP_URL; ?>/admin/events.php"><i class="fas fa-calendar-alt"></i> Events</a>
                <a href="<?php echo APP_URL; ?>/admin/reports.php"><i class="fas fa-chart-bar"></i> Reports</a>
                <a href="<?php echo APP_URL; ?>/admin/feedback.php"><i class="fas fa-comments"></i> Feedback</a>
                <a href="<?php echo APP_URL; ?>/admin/profile.php"><i class="fas fa-user-cog"></i> Profile</a>
            <?php elseif (hasRole('donor')): ?>
                <a href="<?php echo APP_URL; ?>/donor/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="<?php echo APP_URL; ?>/donor/profile.php"><i class="fas fa-user"></i> Profile</a>
                <a href="<?php echo APP_URL; ?>/donor/donations.php"><i class="fas fa-history"></i> Donation History</a>
                <a href="<?php echo APP_URL; ?>/donor/donate.php"><i class="fas fa-donate"></i> Donate</a>
                <a href="<?php echo APP_URL; ?>/donor/campaigns.php"><i class="fas fa-bullhorn"></i> Campaigns</a>
                <a href="<?php echo APP_URL; ?>/donor/feedback.php"><i class="fas fa-comments"></i> Feedback</a>
            <?php elseif (hasRole('volunteer')): ?>
                <a href="<?php echo APP_URL; ?>/volunteer/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="<?php echo APP_URL; ?>/volunteer/profile.php"><i class="fas fa-user"></i> Profile</a>
                <a href="<?php echo APP_URL; ?>/volunteer/events.php"><i class="fas fa-calendar-alt"></i> Assigned Events</a>
                <a href="<?php echo APP_URL; ?>/volunteer/participate.php"><i class="fas fa-check-circle"></i> Participation</a>
                <a href="<?php echo APP_URL; ?>/volunteer/feedback.php"><i class="fas fa-comments"></i> Feedback</a>
            <?php endif; ?>
            <a href="<?php echo APP_URL; ?>/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>
    <main class="dashboard-main">
        <header class="dashboard-topbar">
            <button class="menu-btn" id="menuBtn"><i class="fas fa-bars"></i></button>
            <div class="topbar-right">
                <span class="user-name"><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['name']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
            </div>
        </header>
        <div class="dashboard-content">
            <?php
            $flash = getFlash();
            if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?>">
                    <?php echo $flash['message']; ?>
                </div>
            <?php endif; ?>
