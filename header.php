<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
< lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitZone Gym — Transform Your Life</title>
    <meta name="description" content="FitZone Gym — Premium fitness facility in Pune. Expert trainers, state-of-the-art equipment, and a community that drives results.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<>

<!-- Loader -->
<div class="loader">
    <div class="loader-inner">
        <div class="loader-logo">FITZONE</div>
        <div class="loader-bar"></div>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar">
    <a href="index.php" class="logo">FITZONE</a>

    <ul class="nav-links">
        <li><a href="index.php"    class="<?= basename($_SERVER['PHP_SELF']) == 'index.php'      ? 'active' : '' ?>">Home</a></li>
        <li><a href="about.php"    class="<?= basename($_SERVER['PHP_SELF']) == 'about.php'      ? 'active' : '' ?>">About</a></li>
        <li><a href="membership.php" class="<?= basename($_SERVER['PHP_SELF']) == 'membership.php' ? 'active' : '' ?>">Membership</a></li>
        <li><a href="trainers.php" class="<?= basename($_SERVER['PHP_SELF']) == 'trainers.php'   ? 'active' : '' ?>">Trainers</a></li>
        <li><a href="gallery.php"  class="<?= basename($_SERVER['PHP_SELF']) == 'gallery.php'    ? 'active' : '' ?>">Gallery</a></li>
        <li><a href="bmi.php"      class="<?= basename($_SERVER['PHP_SELF']) == 'bmi.php'        ? 'active' : '' ?>">BMI</a></li>
        <li><a href="contact.php"  class="<?= basename($_SERVER['PHP_SELF']) == 'contact.php'    ? 'active' : '' ?>">Contact</a></li>

        <?php if (isset($_SESSION['user'])): ?>
            <li><a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?> btn-nav-login">Dashboard</a></li>
            <li><a href="logout.php" class="btn-nav-register">Logout</a></li>
        <?php else: ?>
            <li><a href="login.php"    class="btn-nav-login">Login</a></li>
            <li><a href="register.php" class="btn-nav-register">Join Now</a></li>
        <?php endif; ?>
    </ul>

    <div class="hamburger"><i class="fas fa-bars"></i></div>
</nav>