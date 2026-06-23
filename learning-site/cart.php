<?php
require 'config.php';
$page_title = 'Cart - LearnHub';
$action = $_GET['action'] ?? '';
$id = (int) ($_GET['id'] ?? 0);

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($action === 'add' && $id > 0) {
    require_user('Please login or create a student account to enroll in courses.');
    $stmt = $conn->prepare('SELECT stock FROM courses WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $course = $stmt->get_result()->fetch_assoc();

    if ($course && $course['stock'] > 0) {
        $current_qty = $_SESSION['cart'][$id] ?? 0;
        if ($current_qty < $course['stock']) {
            $_SESSION['cart'][$id] = $current_qty + 1;
        }
    }

    header('Location: cart.php');
    exit;
}

if ($action === 'remove' && $id > 0) {
    unset($_SESSION['cart'][$id]);
    header('Location: cart.php');
    exit;
}

if ($action === 'clear') {
    $_SESSION['cart'] = [];
    header('Location: cart.php');
    exit;
}

$items = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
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
}

include 'includes/header.php';
?>
<section class="section">
    <div class="section-title">
        <h2>Your Cart</h2>
        <a class="btn btn-small btn-light" href="courses.php">Add More</a>
    </div>
    <?php if (!empty($_SESSION['checkout_error'])): ?>
        <div class="alert"><?php echo e($_SESSION['checkout_error']); unset($_SESSION['checkout_error']); ?></div>
    <?php endif; ?>
    <?php if (!$items): ?>
        <div class="card">Your cart is empty.</div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?php echo e($item['title']); ?></td>
                            <td><?php echo (int) $item['quantity']; ?></td>
                            <td>
                                <?php if (isset($item['discount']) && $item['discount'] > 0): ?>
                                    <del style="font-size: 0.8em; opacity: 0.7;">Rs <?php echo number_format($item['price']); ?></del><br>
                                <?php endif; ?>
                                Rs <?php echo number_format($item['effective_price']); ?>
                            </td>
                            <td>Rs <?php echo number_format($item['subtotal']); ?></td>
                            <td><a class="btn btn-small btn-danger" href="cart.php?action=remove&id=<?php echo (int) $item['id']; ?>">Remove</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="section-title">
            <h2>Total: Rs <?php echo number_format($total); ?></h2>
            <div class="actions">
                <a class="btn btn-light" href="cart.php?action=clear">Clear Cart</a>
                <a class="btn" href="checkout.php">Checkout</a>
            </div>
        </div>
    <?php endif; ?>
</section>
<?php include 'includes/footer.php'; ?>
