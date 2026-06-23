<?php
session_start();

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'learning_site';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function is_user_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin_logged_in() {
    return isset($_SESSION['admin_id']);
}

function require_user($message = '') {
    if (!is_user_logged_in()) {
        if ($message) {
            $_SESSION['login_message'] = $message;
        }
        header('Location: login.php');
        exit;
    }
}

function require_admin() {
    if (!is_admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function cart_count() {
    if (empty($_SESSION['cart'])) {
        return 0;
    }

    return array_sum($_SESSION['cart']);
}
?>
