<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";
require_role("admin");

$title = "Admin Dashboard";
include "../includes/layout.php";

// Summary queries
$totalOrders = $conn->query("SELECT COUNT(*) AS count FROM orders")->fetch_assoc()['count'];
$pendingOrders = $conn->query("SELECT COUNT(*) AS count FROM orders WHERE status = 'pending'")->fetch_assoc()['count'];
$deliveredOrders = $conn->query("SELECT COUNT(*) AS count FROM orders WHERE status = 'delivered'")->fetch_assoc()['count'];
$totalRevenue = $conn->query("SELECT SUM(total_amount) AS revenue FROM orders WHERE status = 'delivered'")->fetch_assoc()['revenue'] ?? 0;

// Recent orders with district
$result = $conn->query("
    SELECT o.id, u.username AS customer, o.district, o.status, o.order_time
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.order_time DESC
    LIMIT 10
");
?>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f8f9fa;
    }
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        width: 240px;
        background-color: #212529;
        padding-top: 20px;
    }
    .sidebar h4 {
        color: #f8f9fa;
        padding: 0 20px;
    }
    .sidebar .nav-link {
        color: #adb5bd;
        padding: 10px 20px;
    }
    .sidebar .nav-link:hover {
        background-color: #343a40;
        color: #fff;
    }
    .content-wrapper {
        margin-left: 240px;
        padding: 20px;
    }
</style>

<div class="sidebar">
    <h4>📂 Admin Menu</h4>
    <nav class="nav flex-column">
        <a href="manage_users.php" class="nav-link">👥 Manage Users</a>
        <a href="manage_products.php" class="nav-link">📦 Manage Products</a>
        <a href="admin_orders.php" class="nav-link">📋 All Orders</a>
        <hr class="bg-light mx-3">
        <a href="register_delivery.php" class="nav-link">➕ Add Delivery Person</a>
        <a href="delivery_list.php" class="nav-link">🚚 Delivery List</a>
        <a href="manage_orders.php" class="nav-link">⚙️ Manage Orders</a>
        <hr class="bg-light mx-3">
        <a href="restock_products.php" class="nav-link text-danger"
           onclick="return confirm('Restock all products to 10 units each?');">🔄 Restock Products</a>
    </nav>
</div>

<div class="content-wrapper">
    <div class="container-fluid">
        <h1 class="mb-4">👋 Welcome, <?= htmlspecialchars($_SESSION["username"]) ?> (Admin)</h1>

        <!-- Summary Cards -->
        <div class="row row-cols-1 row-cols-md-4 g-4 mb-4">
            <div class="col">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">📦 Total Orders</h5>
                        <p class="fs-4 fw-bold"><?= $totalOrders ?></p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">⏳ Pending Orders</h5>
                        <p class="fs-4 fw-bold"><?= $pendingOrders ?></p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">✅ Delivered Orders</h5>
                        <p class="fs-4 fw-bold"><?= $deliveredOrders ?></p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">💰 Total Revenue</h5>
                        <p class="fs-4 fw-bold">৳<?= number_format($totalRevenue, 2) ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders Table -->
        <h2 class="h5 mb-3">📋 Recent Orders</h2>
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>District</th>
                        <th>Status</th>
                        <th>Ordered At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['customer']) ?></td>
                            <td><?= htmlspecialchars($row['district'] ?? '—') ?></td>
                            <td>
                                <span class="badge <?= $row['status'] === 'pending' ? 'bg-warning text-dark' : 'bg-success' ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                            <td><?= date("d M Y, h:i A", strtotime($row['order_time'])) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <footer class="mt-4 pt-3 border-top text-center">
            <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </footer>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
