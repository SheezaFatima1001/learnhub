<?php
require 'config.php';
require_user();

$order_id = (int) ($_GET['id'] ?? 0);

if ($order_id <= 0) {
    header('Location: my_courses.php');
    exit;
}

// Fetch order details
$stmt = $conn->prepare('SELECT * FROM orders WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    header('Location: my_courses.php');
    exit;
}

// Security Check: Only the student who bought this or an Admin can view this invoice
if ($order['user_id'] !== $_SESSION['user_id'] && !isset($_SESSION['admin_id'])) {
    header('Location: my_courses.php');
    exit;
}

// Fetch order items with course details
$stmt = $conn->prepare('
    SELECT oi.*, c.title, c.description, c.price as original_price 
    FROM order_items oi 
    JOIN courses c ON oi.course_id = c.id 
    WHERE oi.order_id = ?
');
$stmt->bind_param('i', $order_id);
$stmt->execute();
$items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?php echo $order['id']; ?> - LearnHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background: #f1f5f9;
            padding: 40px 20px;
        }
        .invoice-card {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            padding: 48px;
            border: 1px solid #e2e8f0;
            position: relative;
            overflow: hidden;
        }
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 30px;
            margin-bottom: 30px;
        }
        .invoice-logo {
            font-size: 28px;
            font-weight: 900;
            color: var(--ink);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .invoice-meta {
            text-align: right;
            color: var(--muted);
            font-size: 14px;
        }
        .invoice-meta h1 {
            margin: 0 0 10px 0;
            font-size: 32px;
            color: var(--ink);
            font-weight: 800;
        }
        .invoice-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }
        .invoice-block h3 {
            margin-top: 0;
            font-size: 16px;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 12px;
        }
        .invoice-block p {
            margin: 4px 0;
            font-size: 15px;
            color: var(--ink);
            font-weight: 500;
        }
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .invoice-table th {
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            padding: 14px 16px;
            font-weight: 800;
            font-size: 13px;
            text-transform: uppercase;
            color: var(--muted);
        }
        .invoice-table td {
            padding: 16px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 15px;
        }
        .invoice-summary {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
            margin-top: 20px;
            border-top: 2px solid #f1f5f9;
            padding-top: 20px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            width: 280px;
            font-size: 15px;
        }
        .summary-row.total {
            font-size: 20px;
            font-weight: 900;
            color: var(--teal-dark);
            margin-top: 6px;
            padding-top: 6px;
            border-top: 1px solid #e2e8f0;
        }
        .invoice-footer {
            margin-top: 50px;
            text-align: center;
            color: var(--muted);
            font-size: 13px;
            border-top: 1px solid #f1f5f9;
            padding-top: 24px;
        }
        .actions-panel {
            max-width: 800px;
            margin: 0 auto 20px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .invoice-card {
                box-shadow: none;
                border: none;
                padding: 0;
            }
            .actions-panel {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <div class="actions-panel">
        <a class="btn btn-light" href="my_courses.php">← Back to My Courses</a>
        <button class="btn" onclick="window.print()">Print Invoice</button>
    </div>

    <div class="invoice-card">
        <!-- Accent Line -->
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 6px; background: linear-gradient(90deg, var(--teal), var(--blue));"></div>

        <div class="invoice-header">
            <div>
                <div class="invoice-logo">
                    <svg width="38" height="38" viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs><linearGradient id="logo-grad" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#2563eb" /><stop offset="100%" stop-color="#4f46e5" /></linearGradient></defs>
                        <rect width="38" height="38" rx="10" fill="url(#logo-grad)"/>
                        <path d="M19 8L29 12.5L19 17L9 12.5L19 8Z" fill="white" />
                        <path d="M13.5 15V19C13.5 21 16 22 19 22C22 22 24.5 21 24.5 19V15" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M26.5 13.5V18" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                        <circle cx="26.5" cy="18.5" r="1" fill="white"/>
                        <path d="M13 29L8 25.5L13 22" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M25 29L30 25.5L25 22" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M21 21L17 30" stroke="white" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    LearnHub
                </div>
                <p style="margin: 8px 0 0 0; color: var(--muted); font-size: 14px;">Professional E-Learning Solutions</p>
            </div>
            <div class="invoice-meta">
                <h1>INVOICE</h1>
                <div><strong>Invoice #:</strong> LH-<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></div>
                <div><strong>Date:</strong> <?php echo date('F d, Y', strtotime($order['created_at'])); ?></div>
            </div>
        </div>

        <div class="invoice-grid">
            <div class="invoice-block">
                <h3>Billed To</h3>
                <p><strong><?php echo e($order['billing_name']); ?></strong></p>
                <p><?php echo e($order['billing_email']); ?></p>
                <p><?php echo e($order['billing_phone']); ?></p>
                <p style="white-space: pre-line;"><?php echo e($order['billing_address']); ?></p>
            </div>
            <div class="invoice-block" style="text-align: right;">
                <h3>Payment Details</h3>
                <p><strong>Status:</strong> <span class="badge in-stock" style="padding: 4px 10px; font-size: 11px;"><?php echo ucfirst(e($order['status'])); ?></span></p>
                <p><strong>Method:</strong> <?php echo e($order['payment_method']); ?></p>
                <p><strong>Transaction ID:</strong> TXN-<?php echo strtoupper(substr(md5($order['id']), 0, 10)); ?></p>
            </div>
        </div>

        <table class="invoice-table">
            <thead>
                <tr>
                    <th style="width: 8%; text-align: center;">#</th>
                    <th style="text-align: left;">Course Enrolled</th>
                    <th style="width: 15%; text-align: right;">Price</th>
                    <th style="width: 12%; text-align: center;">Qty</th>
                    <th style="width: 18%; text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $count = 1;
                foreach ($items as $item): 
                ?>
                    <tr>
                        <td style="text-align: center; color: var(--muted);"><?php echo $count++; ?></td>
                        <td>
                            <strong><?php echo e($item['title']); ?></strong>
                            <p style="margin: 4px 0 0 0; font-size: 12px; color: var(--muted);"><?php echo e(substr($item['description'], 0, 80)); ?>...</p>
                        </td>
                        <td style="text-align: right;">Rs <?php echo number_format($item['price']); ?></td>
                        <td style="text-align: center;"><?php echo $item['quantity']; ?></td>
                        <td style="text-align: right; font-weight: 700;">Rs <?php echo number_format($item['price'] * $item['quantity']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="invoice-summary">
            <div class="summary-row">
                <span style="color: var(--muted);">Subtotal:</span>
                <span style="font-weight: 600; color: var(--ink);">Rs <?php echo number_format($order['total']); ?></span>
            </div>
            <div class="summary-row">
                <span style="color: var(--muted);">Tax (0%):</span>
                <span style="font-weight: 600; color: var(--ink);">Rs 0</span>
            </div>
            <div class="summary-row total">
                <span>Grand Total:</span>
                <span>Rs <?php echo number_format($order['total']); ?></span>
            </div>
        </div>

        <div class="invoice-footer">
            <p><strong>Thank you for choosing LearnHub!</strong></p>
            <p>For support or billing queries, please contact support@learnhub.com or submit a ticket via our Contact Desk.</p>
        </div>
    </div>

</body>
</html>
