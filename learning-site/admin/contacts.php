<?php
require '../config.php';
require_admin();
$page_title = 'Contact Messages - LearnHub';
$contacts = $conn->query('SELECT * FROM contacts ORDER BY id DESC');
include 'includes/header.php';
?>
<section class="admin-section">
    <h1>Contact Messages</h1>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th></tr></thead>
            <tbody>
                <?php while ($contact = $contacts->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo e($contact['name']); ?></td>
                        <td><?php echo e($contact['email']); ?></td>
                        <td><?php echo e($contact['subject']); ?></td>
                        <td><?php echo e($contact['message']); ?></td>
                        <td><?php echo e($contact['created_at']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
