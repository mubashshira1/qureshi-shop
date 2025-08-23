<?php
require_once "../includes/auth.php";
require_role("customer");
require_once "../includes/db.php";

$title = "My Orders - Qureshi Shop";
include "../includes/layout.php";

$user_id = $_SESSION['user_id'];

// Fetch all orders with their items
$sql = "
    SELECT 
        o.id AS order_id, 
        o.order_time, 
        o.status,
        oi.product_id, 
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

// Organize orders into array
$orders = [];
while ($row = $result->fetch_assoc()) {
    $oid = $row['order_id'];
    if (!isset($orders[$oid])) {
        $orders[$oid] = [
            'order_time' => $row['order_time'],
            'status'     => $row['status'],
            'items'      => [],
        ];
    }
    $orders[$oid]['items'][] = [
        'product_name' => $row['product_name'],
        'quantity'     => $row['quantity'],
        'price'        => $row['price'],
    ];
}
?>

<div class="container mt-4">
    <h2>📦 My Orders</h2>
    <a href="customer.php" class="btn btn-outline-secondary mb-3">← Back to Dashboard</a>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            ✅ Order placed successfully!
        </div>
    <?php endif; ?>

    <?php if (empty($orders)): ?>
        <div class="alert alert-info mt-4">
            You have no orders yet.
        </div>
    <?php else: ?>
        <?php foreach ($orders as $order_id => $order): ?>
            <div class="card mb-4 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Order #<?= htmlspecialchars($order_id) ?></strong><br>
                        <small class="text-muted">
                            <?= date("F j, Y, g:i A", strtotime($order['order_time'])) ?>
                        </small>
                    </div>
                    <span class="badge bg-warning text-dark">Processing</span>
                    <span class="badge <?= $order['status'] === 'pending' ? 'bg-warning text-dark' : 'bg-success' ?>">
                        <?= ucfirst(htmlspecialchars($order['status'])) ?>
                    </span>
                </div>
                <ul class="list-group list-group-flush">
                    <?php
                    $order_total = 0;
                    foreach ($order['items'] as $item):
                        $subtotal = $item['price'] * $item['quantity'];
                        $order_total += $subtotal;
                    ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <?= htmlspecialchars($item['product_name']) ?><br>
                                <small>Quantity: <?= (int)$item['quantity'] ?></small>
                            </div>
                            <div>৳<?= number_format($subtotal, 2) ?></div>
                        </li>
                    <?php endforeach; ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <strong>Total:</strong>
                        <strong>৳<?= number_format($order_total, 2) ?></strong>
                    </li>
                </ul>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

    <footer>
        <div class="text-center pt-3 border-top border-secondary mt-4">
          <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </div>
    </footer>
