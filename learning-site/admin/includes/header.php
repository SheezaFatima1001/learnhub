<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($page_title ?? 'Admin Panel'); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="admin-body">
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <svg width="32" height="32" viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg" style="display: block; margin-right: 8px;">
                <defs>
                    <linearGradient id="logo-grad-admin" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#2563eb" />
                        <stop offset="100%" stop-color="#4f46e5" />
                    </linearGradient>
                </defs>
                <rect width="38" height="38" rx="10" fill="url(#logo-grad-admin)"/>
                <path d="M19 8L29 12.5L19 17L9 12.5L19 8Z" fill="white" />
                <path d="M13.5 15V19C13.5 21 16 22 19 22C22 22 24.5 21 24.5 19V15" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M26.5 13.5V18" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                <circle cx="26.5" cy="18.5" r="1" fill="white"/>
                <path d="M13 29L8 25.5L13 22" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M25 29L30 25.5L25 22" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M21 21L17 30" stroke="white" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <span>Admin</span>
        </div>
        <nav class="sidebar-nav">
            <a class="<?php echo $current === 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">Dashboard</a>
            <a class="<?php echo $current === 'courses.php' ? 'active' : ''; ?>" href="courses.php">Courses</a>
            <a class="<?php echo $current === 'orders.php' ? 'active' : ''; ?>" href="orders.php">Orders</a>
            <a class="<?php echo $current === 'users.php' ? 'active' : ''; ?>" href="users.php">Users</a>
            <a class="<?php echo $current === 'contacts.php' ? 'active' : ''; ?>" href="contacts.php">Contacts</a>
        </nav>
        <div class="sidebar-footer">
            <a href="../index.php" target="_blank" class="view-site-link">View Website</a>
            <a class="btn btn-small btn-danger" style="width:100%" href="logout.php">Logout</a>
        </div>
    </aside>
    <main class="admin-main">
        <header class="admin-topbar">
            <div class="topbar-left">
                <h2><?php echo isset($page_title) ? explode(' - ', $page_title)[0] : 'Dashboard'; ?></h2>
            </div>
            <div class="topbar-right">
                <div class="admin-avatar">
                    <?php echo substr($_SESSION['admin_name'] ?? 'A', 0, 1); ?>
                </div>
            </div>
        </header>
        <div class="admin-content">
