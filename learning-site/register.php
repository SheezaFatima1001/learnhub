<?php
require 'config.php';
$page_title = 'Register - LearnHub';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = 'Enter name, valid email, and password of at least 6 characters.';
    } else {
        $stmt = $conn->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $name, $email, $password);

        if ($stmt->execute()) {
            $_SESSION['user_id'] = $stmt->insert_id;
            $_SESSION['user_name'] = $name;
            header('Location: courses.php');
            exit;
        }

        $error = 'This email is already registered.';
    }
}

include 'includes/header.php';
?>
<section class="section">
    <form class="form-box" method="post">
        <h1>Create Account</h1>
        <?php if ($error): ?><div class="alert"><?php echo e($error); ?></div><?php endif; ?>
        <div class="form-grid">
            <label>Name <input type="text" name="name" required></label>
            <label>Email <input type="email" name="email" required></label>
            <label>Password <input type="password" name="password" minlength="6" required></label>
            <button type="submit">Register</button>
        </div>
    </form>
</section>
<?php include 'includes/footer.php'; ?>
