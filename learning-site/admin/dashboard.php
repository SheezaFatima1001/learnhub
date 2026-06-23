<?php
require '../config.php';
require_admin();
$page_title = 'Admin Dashboard - LearnHub';

$course_count = $conn->query('SELECT COUNT(*) AS total FROM courses')->fetch_assoc()['total'];
$user_count = $conn->query('SELECT COUNT(*) AS total FROM users')->fetch_assoc()['total'];
$order_count = $conn->query('SELECT COUNT(*) AS total FROM orders')->fetch_assoc()['total'];
$contact_count = $conn->query('SELECT COUNT(*) AS total FROM contacts')->fetch_assoc()['total'];

include 'includes/header.php';
?>
<section class="admin-section">
    <h1>Dashboard</h1>
    <p>Welcome, <?php echo e($_SESSION['admin_name']); ?>.</p>
    <div class="stats">
        <div class="stat"><strong><?php echo $course_count; ?></strong>Courses</div>
        <div class="stat"><strong><?php echo $user_count; ?></strong>Users</div>
        <div class="stat"><strong><?php echo $order_count; ?></strong>Orders</div>
        <div class="stat"><strong><?php echo $contact_count; ?></strong>Messages</div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
