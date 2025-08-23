<?php
require_once "../includes/auth.php";
require_role("customer");
require_once "../includes/db.php";

$title = "My Orders - Qureshi Shop";
include "../includes/layout.php";

$user_id = $_SESSION['user_id'];

// Fetch all orders with their items and delivery info
$sql = "
    SELECT 
        o.id AS order_id,
        o.order_time,
        o.status,
        o.name, o.phone, o.address, o.city, o.postal_code, o.payment_method,
        oi.product_id, oi.quantity, oi.price,
        p.name AS product_name, p.image AS product_image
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
            'customer'   => [
                'name' => $row['name'],
                'phone' => $row['phone'],
                'address' => $row['address'],
                'city' => $row['city'],
                'postal_code' => $row['postal_code'],
                'payment_method' => $row['payment_method'],
            ],
            'items'      => [],
        ];
    }
    $orders[$oid]['items'][] = [
        'product_name' => $row['product_name'],
        'quantity'     => $row['quantity'],
        'price'        => $row['price'],
        'image'        => $row['product_image'],
    ];
}
?>

<style>
body { background: #f2f2f2; font-family: 'Segoe UI', sans-serif; }
.sidebar {
  height: 100vh; position: fixed; left: 0; top: 0; width: 220px;
  background: #111; color: #fff; padding-top: 25px; z-index: 1000;
}
.sidebar h4 { text-align: center; margin-bottom: 25px; font-weight: 600; font-size: 1.2rem; }
.sidebar a {
  display: flex; align-items: center; gap: 10px; padding: 12px 20px;
  color: #ddd; text-decoration: none; font-weight: 500; border-radius: 8px;
  margin: 5px 10px; transition: background 0.2s, color 0.2s;
}
.sidebar a.active, .sidebar a:hover { background: #444; color: #fff; }
.main-content { margin-left: 220px; padding: 25px; transition: margin-left 0.3s ease; }

.card { border-radius: 1rem; transition: all 0.3s ease; background: #fff; }
.card:hover { transform: translateY(-5px); box-shadow: 0 1rem 2rem rgba(0,0,0,0.1); }

.badge { font-size: 0.75rem; font-weight: 500; padding: 5px 8px; }
.badge-pending { background: #ffc107; color: #000; }
.badge-completed { background: #28a745; color: #fff; }
.badge-cancelled { background: #6c757d; color: #fff; }

.product-thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 5px; }
.list-group-item { border-radius: 0.5rem; margin-bottom: 0.5rem; }

.btn-sm { font-size: 0.8rem; padding: 0.25rem 0.5rem; }
</style>

<div class="sidebar">
  <h4><?= htmlspecialchars($_SESSION['username'] ?? 'Guest') ?></h4>
  <a href="customer.php">Dashboard</a>
  <a href="my_orders.php" class="active">My Orders</a>
  <a href="cart.php">My Cart</a>
  <a href="customer_profile.php">Profile</a>
  <a href="../includes/logout.php">Logout</a>
</div>

<div class="main-content">
    <h2>📦 My Orders</h2>
    <a href="customer.php" class="btn btn-outline-secondary mb-3">← Back to Dashboard</a>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">✅ Order placed successfully!</div>
    <?php endif; ?>

    <?php if (empty($orders)): ?>
        <div class="alert alert-info mt-4">You have no orders yet.</div>
    <?php else: ?>
        <?php foreach ($orders as $order_id => $order): ?>
            <div class="card mb-4 shadow-sm p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <strong>Order #<?= htmlspecialchars($order_id) ?></strong><br>
                        <small class="text-muted"><?= date("F j, Y, g:i A", strtotime($order['order_time'])) ?></small>
                    </div>
                    <span class="badge <?= $order['status'] === 'pending' ? 'badge-pending' : ($order['status'] === 'completed' ? 'badge-completed' : 'badge-cancelled') ?>">
                        <?= ucfirst(htmlspecialchars($order['status'])) ?>
                    </span>
                </div>

                <div class="mb-2">
                    <h6>Delivery Info:</h6>
                    <p>
                        <?= htmlspecialchars($order['customer']['name']) ?><br>
                        <?= htmlspecialchars($order['customer']['phone']) ?><br>
                        <?= htmlspecialchars($order['customer']['address']) ?>, 
                        <?= htmlspecialchars($order['customer']['city']) ?> - 
                        <?= htmlspecialchars($order['customer']['postal_code']) ?><br>
                        <strong>Payment:</strong> <?= htmlspecialchars(strtoupper($order['customer']['payment_method'])) ?>
                    </p>
                </div>

                <h6>Items:</h6>
                <ul class="list-group mb-3">
                    <?php
                    $order_total = 0;
                    foreach ($order['items'] as $item):
                        $subtotal = $item['price'] * $item['quantity'];
                        $order_total += $subtotal;
                    ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <img src="../<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['product_name']) ?>" class="product-thumb">
                            <div>
                                <?= htmlspecialchars($item['product_name']) ?><br>
                                <small>Quantity: <?= (int)$item['quantity'] ?></small>
                            </div>
                        </div>
                        <div>৳<?= number_format($subtotal, 2) ?></div>
                    </li>
                    <?php endforeach; ?>
                    <li class="list-group-item d-flex justify-content-between fw-bold">
                        Total
                        <span>৳<?= number_format($order_total, 2) ?></span>
                    </li>
                </ul>

                <div>
                    <?php if ($order['status'] === 'pending'): ?>
                        <a href="cancel_order.php?id=<?= $order_id ?>" class="btn btn-danger btn-sm">Cancel Order</a>
                    <?php endif; ?>
                    <a href="reorder.php?id=<?= $order_id ?>" class="btn btn-outline-primary btn-sm">Reorder</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<footer class="text-center pt-3 border-top mt-4">
    &copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.
</footer>
