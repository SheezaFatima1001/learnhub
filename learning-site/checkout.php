<?php
require 'config.php';
require_user();

if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

// Get user email
$user_email = '';
$stmt = $conn->prepare('SELECT email FROM users WHERE id = ?');
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$user_info = $stmt->get_result()->fetch_assoc();
if ($user_info) {
    $user_email = $user_info['email'];
}

$error = '';
$items = [];
$total = 0;

// Get cart items and subtotal for display
$ids = array_keys($_SESSION['cart']);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$types = str_repeat('i', count($ids));
$stmt = $conn->prepare("SELECT * FROM courses WHERE id IN ($placeholders)");
$stmt->bind_param($types, ...$ids);
$stmt->execute();
$result = $stmt->get_result();

while ($course = $result->fetch_assoc()) {
    $qty = $_SESSION['cart'][$course['id']];
    $effective_price = isset($course['discount']) && $course['discount'] > 0 ? $course['price'] - ($course['price'] * $course['discount'] / 100) : $course['price'];
    $course['quantity'] = $qty;
    $course['effective_price'] = $effective_price;
    $course['subtotal'] = $qty * $effective_price;
    $total += $course['subtotal'];
    $items[] = $course;
}

// Process Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $billing_name = trim($_POST['billing_name'] ?? '');
    $billing_email = trim($_POST['billing_email'] ?? '');
    $billing_phone = trim($_POST['billing_phone'] ?? '');
    $billing_address = trim($_POST['billing_address'] ?? '');
    $payment_method = $_POST['payment_method'] ?? '';

    if (!$billing_name || !filter_var($billing_email, FILTER_VALIDATE_EMAIL) || !$billing_phone || !$billing_address || !$payment_method) {
        $error = 'Please fill in all billing and payment information correctly.';
    } else {
        $conn->begin_transaction();
        try {
            // Locking courses table rows for stock updates
            $stmt = $conn->prepare("SELECT * FROM courses WHERE id IN ($placeholders) FOR UPDATE");
            $stmt->bind_param($types, ...$ids);
            $stmt->execute();
            $lock_result = $stmt->get_result();
            
            $db_courses = [];
            while ($c = $lock_result->fetch_assoc()) {
                $db_courses[$c['id']] = $c;
            }

            // Verify stock
            foreach ($items as $item) {
                $db_c = $db_courses[$item['id']];
                if ($db_c['stock'] < $item['quantity']) {
                    throw new Exception($item['title'] . ' is out of stock.');
                }
            }

            // Insert Order
            $stmt = $conn->prepare('INSERT INTO orders (user_id, total, status, billing_name, billing_email, billing_phone, billing_address, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $status = 'paid';
            $stmt->bind_param('idssssss', $_SESSION['user_id'], $total, $status, $billing_name, $billing_email, $billing_phone, $billing_address, $payment_method);
            $stmt->execute();
            $order_id = $stmt->insert_id;

            // Insert Order Items and Update Stock
            foreach ($items as $item) {
                $stmt = $conn->prepare('INSERT INTO order_items (order_id, course_id, quantity, price) VALUES (?, ?, ?, ?)');
                $stmt->bind_param('iiid', $order_id, $item['id'], $item['quantity'], $item['effective_price']);
                $stmt->execute();

                $stmt = $conn->prepare('UPDATE courses SET stock = stock - ? WHERE id = ?');
                $stmt->bind_param('ii', $item['quantity'], $item['id']);
                $stmt->execute();
            }

            $conn->commit();
            $_SESSION['cart'] = [];
            header('Location: order_success.php?id=' . $order_id);
            exit;
        } catch (Exception $exception) {
            $conn->rollback();
            $error = $exception->getMessage();
        }
    }
}

$page_title = 'Checkout - LearnHub';
include 'includes/header.php';
?>
<section class="section">
    <div class="section-title">
        <h2>Checkout Details</h2>
        <p>Complete your order by filling in your billing information.</p>
    </div>

    <?php if ($error): ?>
        <div class="alert"><?php echo e($error); ?></div>
    <?php endif; ?>

    <div class="split-section" style="grid-template-columns: minmax(0, 1.2fr) minmax(300px, 0.8fr);">
        <!-- Billing Details Form -->
        <form class="form-box" method="post" style="max-width: 100%; margin: 0;">
            <h3 style="margin-bottom: 20px;">Billing & Shipping Details</h3>
            <div class="form-grid">
                <label>
                    Full Name
                    <input type="text" name="billing_name" value="<?php echo e($_SESSION['user_name']); ?>" required>
                </label>
                <label>
                    Email Address
                    <input type="email" name="billing_email" value="<?php echo e($user_email); ?>" required>
                </label>
                <label>
                    Phone Number
                    <input type="text" name="billing_phone" placeholder="e.g. 03001234567" required>
                </label>
                <label>
                    Billing Address
                    <textarea name="billing_address" placeholder="Enter your full street address" required></textarea>
                </label>
                <label>
                    Payment Method
                    <select name="payment_method" required style="background: white;">
                        <option value="">Select Payment Method</option>
                        <option value="EasyPaisa">EasyPaisa</option>
                        <option value="JazzCash">JazzCash</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                        <option value="Credit/Debit Card">Credit/Debit Card</option>
                    </select>
                </label>
                <button type="submit" style="margin-top: 10px;">Place Order (Rs <?php echo number_format($total); ?>)</button>
            </div>
        </form>

        <!-- Cart Summary Panel -->
        <div class="feature-panel" style="padding: 28px; height: fit-content; gap: 20px;">
            <h3 style="margin-top: 0;">Order Summary</h3>
            <div style="display: flex; flex-direction: column; gap: 14px;">
                <?php foreach ($items as $item): ?>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; padding-bottom: 12px; border-bottom: 1px solid var(--line);">
                        <div>
                            <strong style="font-size: 15px; color: var(--ink);"><?php echo e($item['title']); ?></strong>
                            <div style="font-size: 13px; color: var(--muted); margin-top: 4px;">Qty: <?php echo $item['quantity']; ?></div>
                        </div>
                        <span style="font-weight: 700; color: var(--ink);">Rs <?php echo number_format($item['subtotal']); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 10px;">
                <span style="font-size: 16px; font-weight: 800; color: var(--ink);">Total Payable:</span>
                <span class="price" style="font-size: 24px; font-weight: 900;">Rs <?php echo number_format($total); ?></span>
            </div>
            <a class="btn btn-light" href="cart.php" style="width: 100%; margin-top: 10px;">Return to Cart</a>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
