<?php
require 'config.php';
require_user();

$order_id = (int) ($_GET['id'] ?? 0);

if ($order_id <= 0) {
    header('Location: courses.php');
    exit;
}

// Fetch order details
$stmt = $conn->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ? LIMIT 1');
$stmt->bind_param('ii', $order_id, $_SESSION['user_id']);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    header('Location: courses.php');
    exit;
}

$page_title = 'Order Complete - LearnHub';
include 'includes/header.php';
?>
<section class="section" style="max-width: 650px; margin: 40px auto;">
    <div class="card" style="text-align: center; padding: 40px; border-radius: 20px; display: flex; flex-direction: column; align-items: center; gap: 20px;">
        <div style="width: 80px; height: 80px; border-radius: 50%; background: #dcfce7; display: flex; align-items: center; justify-content: center; color: var(--green); margin-bottom: 10px;">
            <svg style="width: 44px; height: 44px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        
        <h1 style="margin: 0; font-size: 32px; background: linear-gradient(135deg, var(--ink), var(--teal-dark)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Order Successful!</h1>
        <p style="color: var(--muted); font-size: 16px; max-width: 480px; margin: 0 auto;">Thank you for enrolling! Your payment is processed and your course materials are now unlocked.</p>
        
        <div style="width: 100%; border: 1px dashed var(--line); border-radius: 12px; padding: 20px; background: var(--soft); text-align: left; margin: 10px 0;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="color: var(--muted); font-weight: 600;">Order ID:</span>
                <strong style="color: var(--ink);">#LH-<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></strong>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="color: var(--muted); font-weight: 600;">Enrolled By:</span>
                <strong style="color: var(--ink);"><?php echo e($order['billing_name']); ?></strong>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="color: var(--muted); font-weight: 600;">Payment Method:</span>
                <strong style="color: var(--ink);"><?php echo e($order['payment_method']); ?></strong>
            </div>
            <div style="display: flex; justify-content: space-between; margin-top: 12px; padding-top: 12px; border-top: 1px solid var(--line);">
                <span style="color: var(--muted); font-weight: 700;">Total Paid:</span>
                <strong class="price" style="font-size: 18px;">Rs <?php echo number_format($order['total']); ?></strong>
            </div>
        </div>

        <div class="actions" style="width: 100%; justify-content: center; gap: 14px; margin-top: 10px;">
            <a class="btn btn-light" href="invoice.php?id=<?php echo $order['id']; ?>" target="_blank" style="flex: 1;">📄 Print Invoice</a>
            <a class="btn" href="my_courses.php" style="flex: 1;">🎓 Go to Dashboard</a>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
