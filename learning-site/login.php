<?php
require 'config.php';
$page_title = 'Login - LearnHub';
$error = '';
$login_message = $_SESSION['login_message'] ?? '';
unset($_SESSION['login_message']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && $password === $user['password']) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header('Location: courses.php');
        exit;
    }

    $error = 'Invalid email or password.';
}

include 'includes/header.php';
?>
<section class="section">
    <form class="form-box" method="post">
        <h1>Student Login</h1>
        <?php if ($login_message): ?>
            <div style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; font-size: 14px; text-align: center;">
                <?php echo e($login_message); ?>
            </div>
        <?php endif; ?>
        <?php if ($error): ?><div class="alert"><?php echo e($error); ?></div><?php endif; ?>
        <div class="form-grid">
            <label>Email <input type="email" name="email" required></label>
            <label>Password <input type="password" name="password" required></label>
            <button type="submit">Login</button>
            <a class="btn btn-light" href="register.php">Create New Account</a>
        </div>
    </form>
</section>
<?php include 'includes/footer.php'; ?>
