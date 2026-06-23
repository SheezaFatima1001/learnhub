<?php
require '../config.php';
require_admin();
$page_title = 'Users - LearnHub';
$users = $conn->query('SELECT id, name, email, created_at FROM users ORDER BY id DESC');
include 'includes/header.php';
?>
<section class="admin-section">
    <h1>Registered Users</h1>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Joined</th></tr></thead>
            <tbody>
                <?php while ($user = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo e($user['name']); ?></td>
                        <td><?php echo e($user['email']); ?></td>
                        <td><?php echo e($user['created_at']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
