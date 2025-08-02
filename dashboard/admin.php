<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";
require_role("admin");

$title = "Admin Dashboard";
include "../includes/layout.php";

// Fetch summary data
$summarySql = "
    SELECT 
        COUNT(*) AS total_orders,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_orders,
        SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) AS delivered_orders,
        SUM(total_amount) AS total_revenue
    FROM orders
";
$summaryResult = $conn->query($summarySql);
$summary = $summaryResult->fetch_assoc();

// Pagination setup
$limit = 20;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Count total orders for pagination
$totalOrdersResult = $conn->query("SELECT COUNT(*) AS total FROM orders");
$totalOrders = $totalOrdersResult->fetch_assoc()['total'];
$totalPages = ceil($totalOrders / $limit);

// Fetch orders with their items, join users and products
$sql = "
    SELECT 
        o.id AS order_id,
        o.order_time,
        o.status,
        o.total_amount,
        u.username AS customer,
        p.name AS product_name,
        oi.quantity,
        oi.price
    FROM orders o
    JOIN users u ON o.user_id = u.id
    JOIN order_items oi ON oi.order_id = o.id
    JOIN products p ON oi.product_id = p.id
    ORDER BY o.order_time DESC, o.id DESC
    LIMIT ? OFFSET ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
while ($row = $result->fetch_assoc()) {
    $order_id = $row['order_id'];
    if (!isset($orders[$order_id])) {
        $orders[$order_id] = [
            'order_time' => $row['order_time'],
            'status' => $row['status'],
            'total_amount' => $row['total_amount'],
            'customer' => $row['customer'],
            'items' => []
        ];
    }
    $orders[$order_id]['items'][] = [
        'product_name' => $row['product_name'],
        'quantity' => $row['quantity'],
        'price' => $row['price']
    ];
}
?>

<h1 class="mb-4">👋 Welcome, <?= htmlspecialchars($_SESSION["username"]) ?> (Admin)</h1>

<div class="mb-4">
    <ul class="list-inline">
        <li class="list-inline-item"><a class="btn btn-sm btn-outline-primary" href="add_product.php">➕ Add Product</a></li>
        <li class="list-inline-item"><a class="btn btn-sm btn-outline-secondary" href="admin_orders.php">📦 View All Orders</a></li>
        <li class="list-inline-item"><a class="btn btn-sm btn-outline-success" href="register_delivery.php">➕ Add Delivery Person</a></li>
        <li class="list-inline-item"><a class="btn btn-sm btn-outline-dark" href="delivery_list.php">📋 Delivery List</a></li>
        <li class="list-inline-item"><a class="btn btn-sm btn-outline-warning" href="manage_orders.php">⚙️ Manage Orders</a></li>
        <li class="list-inline-item">
            <a href="restock_products.php" class="btn btn-sm btn-outline-danger"
               onclick="return confirm('Restock all products to 10 units each?');">
               🔄 Restock All Products
            </a>
        </li>
    </ul>
</div>

<!-- Summary Cards -->
<div class="row mb-5">
    <div class="col-md-3 mb-3">
        <div class="card border-primary shadow-sm">
            <div class="card-body">
                <h5 class="card-title text-primary">Total Orders</h5>
                <h2><?= number_format($summary['total_orders']) ?></h2>
                <i class="bi bi-bag-check-fill fs-2 text-primary"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-warning shadow-sm">
            <div class="card-body">
                <h5 class="card-title text-warning">Pending Orders</h5>
                <h2><?= number_format($summary['pending_orders']) ?></h2>
                <i class="bi bi-hourglass-split fs-2 text-warning"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-success shadow-sm">
            <div class="card-body">
                <h5 class="card-title text-success">Delivered Orders</h5>
                <h2><?= number_format($summary['delivered_orders']) ?></h2>
                <i class="bi bi-truck fs-2 text-success"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-info shadow-sm">
            <div class="card-body">
                <h5 class="card-title text-info">Total Revenue</h5>
                <h2>৳<?= number_format($summary['total_revenue'], 2) ?></h2>
                <i class="bi bi-currency-Taka fs-2 text-info"></i>
            </div>
        </div>
    </div>
</div>

<h2 class="h5 mb-3">📋 Recent Orders</h2>

<?php if (empty($orders)): ?>
    <div class="alert alert-info">No orders found.</div>
<?php else: ?>
    <div class="accordion" id="ordersAccordion">
    <?php $i = 0; foreach ($orders as $order_id => $order): $i++; ?>
        <div class="accordion-item mb-3 shadow-sm rounded">
            <h2 class="accordion-header" id="heading<?= $i ?>">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapse<?= $i ?>" aria-expanded="false" aria-controls="collapse<?= $i ?>">
                    <div class="d-flex justify-content-between w-100 align-items-center">
                        <div>
                            <strong>Order #<?= $order_id ?></strong> by <em><?= htmlspecialchars($order['customer']) ?></em><br>
                            <small class="text-muted"><?= date("F d, Y - h:i A", strtotime($order['order_time'])) ?></small>
                        </div>
                        <div>
                            <span class="badge 
                                <?php
                                    switch ($order['status']) {
                                        case 'pending': echo 'bg-warning text-dark'; break;
                                        case 'shipped': echo 'bg-info text-dark'; break;
                                        case 'delivered': echo 'bg-success'; break;
                                        case 'cancelled': echo 'bg-danger'; break;
                                        default: echo 'bg-secondary';
                                    }
                                ?>">
                                <?= ucfirst($order['status']) ?>
                            </span>
                        </div>
                    </div>
                </button>
            </h2>
            <div id="collapse<?= $i ?>" class="accordion-collapse collapse" aria-labelledby="heading<?= $i ?>" data-bs-parent="#ordersAccordion">
                <div class="accordion-body">
                    <table class="table table-sm mb-3">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Qty</th>
                                <th>Price (৳)</th>
                                <th>Subtotal (৳)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order['items'] as $item): ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                                    <td><?= (int)$item['quantity'] ?></td>
                                    <td><?= number_format($item['price'], 2) ?></td>
                                    <td><?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-between align-items-center">
                        <div><strong>Total Paid:</strong></div>
                        <div><strong>৳<?= number_format($order['total_amount'], 2) ?></strong></div>
                    </div>
                    <div class="mt-3 d-flex gap-2 justify-content-end">
                        <a href="manage_order.php?order_id=<?= $order_id ?>" class="btn btn-sm btn-primary">⚙️ Manage Order</a>
                        <a href="print_invoice.php?order_id=<?= $order_id ?>" target="_blank" class="btn btn-sm btn-outline-secondary">🖨 Print Invoice</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <nav aria-label="Page navigation" class="mt-4">
      <ul class="pagination justify-content-center">
        <?php for ($p=1; $p <= $totalPages; $p++): ?>
          <li class="page-item <?= $p === $page ? 'active' : '' ?>">
            <a class="page-link" href="?page=<?= $p ?>"><?= $p ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
    <?php endif; ?>

<?php endif; ?>

<?php include "../includes/layout_footer.php"; ?>
