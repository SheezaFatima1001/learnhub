<?php
require '../config.php';
$page_title = 'Admin Login - LearnHub';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare('SELECT * FROM admins WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    if ($admin && $password === $admin['password']) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        header('Location: dashboard.php');
        exit;
    }

    $error = 'Invalid admin email or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($page_title); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<section class="section">
    <form class="form-box" method="post">
        <h1>Admin Login</h1>
        <?php if ($error): ?><div class="alert"><?php echo e($error); ?></div><?php endif; ?>
        <div class="form-grid">
            <label>Email <input type="email" name="email" value="admin@example.com" required></label>
            <label>Password <input type="password" name="password" placeholder="admin123" required></label>
            <button type="submit">Login</button>
            <a class="btn btn-light" href="../index.php">Back to Website</a>
        </div>
    </form>
</section>
</body>
</html>
