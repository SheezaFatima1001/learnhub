<?php
require '../config.php';
require_admin();
$page_title = 'Orders - LearnHub';
$orders = $conn->query('SELECT orders.*, users.name, users.email FROM orders JOIN users ON users.id = orders.user_id ORDER BY orders.id DESC');
include 'includes/header.php';
?>
<section class="admin-section">
    <h1>Orders</h1>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User Profile</th>
                    <th>Billing Details</th>
                    <th>Total Paid</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($order = $orders->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo (int) $order['id']; ?></td>
                        <td>
                            <strong><?php echo e($order['name']); ?></strong><br>
                            <span style="font-size: 12px; color: var(--muted);"><?php echo e($order['email']); ?></span>
                        </td>
                        <td>
                            <?php if ($order['billing_name']): ?>
                                <strong><?php echo e($order['billing_name']); ?></strong><br>
                                <span style="font-size: 12px; color: var(--muted);">Ph: <?php echo e($order['billing_phone']); ?></span><br>
                                <span style="font-size: 11px; background: #e0f2fe; color: #0369a1; padding: 2px 6px; border-radius: 4px; font-weight: bold;"><?php echo e($order['payment_method']); ?></span>
                            <?php else: ?>
                                <span style="color: var(--muted); font-style: italic;">No billing info</span>
                            <?php endif; ?>
                        </td>
                        <td><strong>Rs <?php echo number_format($order['total']); ?></strong></td>
                        <td>
                            <span class="badge in-stock" style="padding: 4px 8px; font-size: 11px;"><?php echo ucfirst(e($order['status'])); ?></span>
                        </td>
                        <td><?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></td>
                        <td>
                            <a class="btn btn-small" href="../invoice.php?id=<?php echo (int) $order['id']; ?>" target="_blank" style="padding: 6px 12px; font-size: 12px;">📄 Generate Invoice</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
