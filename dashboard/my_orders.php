<?php
require_once "../includes/auth.php";
require_role("customer");
require_once "../includes/db.php";

$user_id = $_SESSION["user_id"];

$sql = "
    SELECT 
        o.id AS order_id,
        o.order_time,
        o.total_amount,
        o.status,
        oi.quantity,
        oi.price,
        p.name AS product_name
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN products p ON oi.product_id = p.id
    WHERE o.user_id = ?
    ORDER BY o.order_time DESC, o.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
while ($row = $result->fetch_assoc()) {
    $order_id = $row['order_id'];
    $orders[$order_id]['order_time'] = $row['order_time'];
    $orders[$order_id]['total_amount'] = $row['total_amount'];
    $orders[$order_id]['status'] = $row['status']; // ✅ Include status
    $orders[$order_id]['items'][] = [
        'product_name' => $row['product_name'],
        'quantity' => $row['quantity'],
        'price' => $row['price']
    ];
}

// ✅ Helper function for badge color
function getStatusClass($status) {
    return match(strtolower($status)) {
        'processing' => 'warning',
        'shipped' => 'info',
        'delivered' => 'success',
        'cancelled' => 'danger',
        default => 'secondary',
    };
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders - Qureshi Shop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f3f5;
            font-family: 'Segoe UI', sans-serif;
        }

        h2 {
            font-weight: 600;
            color: #2c3e50;
        }

        .order-header-title {
            font-weight: 500;
            font-size: 1.1rem;
        }

        .badge-status {
            font-size: 0.8rem;
            text-transform: uppercase;
        }

        .accordion-button:not(.collapsed) {
            background-color: #e9f1ff;
            color: #0d6efd;
        }

        .order-actions button {
            font-size: 0.875rem;
        }

        .order-footer {
            background-color: #f9fafb;
        }

        .order-total-price {
            color: #198754;
            font-weight: 600;
        }

        .order-item {
            padding: 0.5rem 1rem;
            border-bottom: 1px solid #f0f0f0;
        }

        .order-item:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <h2 class="text-center mb-5">📦 My Orders</h2>

    <?php if (empty($orders)): ?>
        <div class="alert alert-info text-center shadow-sm">
            You haven't placed any orders yet.
        </div>
    <?php else: ?>
        <div class="accordion" id="ordersAccordion">
            <?php $i = 0; foreach ($orders as $order_id => $order): $i++; ?>
                <div class="accordion-item mb-3 shadow-sm border-0 rounded">
                    <h2 class="accordion-header" id="heading<?= $i ?>">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse<?= $i ?>" aria-expanded="false" aria-controls="collapse<?= $i ?>">
                            <div class="d-flex flex-column w-100">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="order-header-title">🧾 Order #<?= $order_id ?></span>
                                    <span class="badge bg-<?= getStatusClass($order['status']) ?> badge-status">
                                        <?= htmlspecialchars($order['status']) ?>
                                    </span>
                                </div>
                                <small class="text-muted"><?= date("F d, Y - h:i A", strtotime($order['order_time'])) ?></small>
                            </div>
                        </button>
                    </h2>
                    <div id="collapse<?= $i ?>" class="accordion-collapse collapse" aria-labelledby="heading<?= $i ?>"
                         data-bs-parent="#ordersAccordion">
                        <div class="accordion-body p-0">
                            <?php foreach ($order['items'] as $item): ?>
                                <div class="order-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-semibold"><?= htmlspecialchars($item['product_name']) ?></div>
                                        <small class="text-muted">Qty: <?= $item['quantity'] ?></small>
                                    </div>
                                    <div class="order-total-price">৳<?= number_format($item['price'] * $item['quantity'], 2) ?></div>
                                </div>
                            <?php endforeach; ?>
                            <div class="order-footer px-4 py-3 d-flex justify-content-between align-items-center">
                                <div class="text-muted">Total Paid</div>
                                <div class="order-total-price">৳<?= number_format($order['total_amount'], 2) ?></div>
                            </div>
                            <div class="px-4 py-3 d-flex gap-2 justify-content-end order-actions">
                                <button class="btn btn-outline-primary btn-sm">🖨 Print Invoice</button>
                                <button class="btn btn-outline-secondary btn-sm">↻ Reorder</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="customer.php" class="btn btn-outline-secondary px-4 py-2">← Back to Dashboard</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
