<?php
$current = basename($_SERVER['PHP_SELF']);
$display_name = $_SESSION['user_name'] ?? 'Student';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($page_title ?? 'LearnHub'); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="nav-shell">
        <a class="brand" href="index.php">
            <svg width="38" height="38" viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg" style="display: block; filter: drop-shadow(0 4px 12px rgba(37, 99, 235, 0.2));">
                <defs>
                    <linearGradient id="logo-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#2563eb" />
                        <stop offset="100%" stop-color="#4f46e5" />
                    </linearGradient>
                </defs>
                <rect width="38" height="38" rx="10" fill="url(#logo-grad)"/>
                <path d="M19 8L29 12.5L19 17L9 12.5L19 8Z" fill="white" />
                <path d="M13.5 15V19C13.5 21 16 22 19 22C22 22 24.5 21 24.5 19V15" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M26.5 13.5V18" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                <circle cx="26.5" cy="18.5" r="1" fill="white"/>
                <path d="M13 29L8 25.5L13 22" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M25 29L30 25.5L25 22" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M21 21L17 30" stroke="white" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <span>LearnHub</span>
        </a>
        <nav class="main-nav" aria-label="Main navigation">
            <a class="<?php echo $current === 'index.php' ? 'active' : ''; ?>" href="index.php">Home</a>
            <a class="<?php echo $current === 'about.php' ? 'active' : ''; ?>" href="about.php">About</a>
            <a class="<?php echo $current === 'services.php' ? 'active' : ''; ?>" href="services.php">Services</a>
            <a class="<?php echo in_array($current, ['courses.php', 'course.php'], true) ? 'active' : ''; ?>" href="courses.php">Courses</a>
            <a class="<?php echo $current === 'contact.php' ? 'active' : ''; ?>" href="contact.php">Contact</a>
        </nav>
        <div class="header-actions">
            <a class="cart-link" href="cart.php">Cart <span><?php echo cart_count(); ?></span></a>
            <?php if (is_user_logged_in()): ?>
                <a href="my_courses.php" style="font-size: 14px; font-weight: 700; color: var(--teal); margin-right: 12px; text-decoration: none;">My Courses</a>
                <span class="user-chip"><span><?php echo e(substr($display_name, 0, 1)); ?></span><?php echo e($display_name); ?></span>
                <a class="btn btn-small" href="logout.php">Logout</a>
            <?php else: ?>
                <a class="btn btn-small btn-light" href="login.php">Login</a>
                <a class="btn btn-small btn-dark" href="register.php">Register</a>
            <?php endif; ?>
            <a class="btn btn-small btn-light" href="admin/login.php" style="border: 1px solid rgba(59, 130, 246, 0.2); background: rgba(59, 130, 246, 0.05); font-weight: 700;">Admin Panel</a>
        </div>
    </div>
</header>
<main>
