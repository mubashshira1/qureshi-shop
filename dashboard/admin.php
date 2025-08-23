<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";
require_role("admin");

$title = "Admin Dashboard";
include "../includes/layout.php";

// Summary queries
$update = "UPDATE orders SET status='Shipped', tracking_number='TRK123456', estimated_delivery='2025-08-25' WHERE id=123";

mysqli_query($conn, $update);

$totalOrders = $conn->query("SELECT COUNT(*) AS count FROM orders")->fetch_assoc()['count'];
$pendingOrders = $conn->query("SELECT COUNT(*) AS count FROM orders WHERE status = 'pending'")->fetch_assoc()['count'];
$deliveredOrders = $conn->query("SELECT COUNT(*) AS count FROM orders WHERE status = 'delivered'")->fetch_assoc()['count'];
$totalRevenue = $conn->query("SELECT SUM(total_amount) AS revenue FROM orders WHERE status = 'delivered'")->fetch_assoc()['revenue'] ?? 0;
$totalDelivery = $conn->query("SELECT COUNT(*) AS count FROM users WHERE role = 'delivery'") ->fetch_assoc()['count'];

// Recent orders query
$result = $conn->query("
    SELECT o.id, u.username AS customer, o.district, o.status, o.order_time
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.order_time DESC
    LIMIT 10
");
?>

<!-- Include Bootstrap CSS & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />

<style>
  body {
    font-family: 'Inter', sans-serif;
    background-color: #f8f9fa;
  }

  /* Sidebar styles */
  .sidebar {
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    width: 240px;
    background-color: #212529;
    padding-top: 20px;
  }
  .sidebar .nav-link,
  .sidebar .list-group-item {
    color: #adb5bd;
    padding: 10px 20px;
  }
  .sidebar .nav-link:hover,
  .sidebar .list-group-item:hover {
    background-color: #343a40;
    color: #fff;
  }
  .sidebar .active {
    background-color: #0d6efd !important;
    color: #fff !important;
    font-weight: 600;
  }

  /* Content wrapper to avoid sidebar */
  .content-wrapper {
    margin-left: 240px;
    padding: 20px;
  }

  /* Card Titles */
  .card-title i {
    margin-right: 6px;
  }
</style>

<!-- Sidebar -->
<nav class="col-md-3 col-lg-2 d-md-block sidebar collapse"><br>
  <div class="position-sticky pt-3 px-3">
    <h4 class="mb-4 text-light fw-bold">
      <i class="bi bi-shop me-2"></i> Admin Dashboard
    </h4>

    <div class="list-group">
      <a href="manage_users.php" class="list-group-item list-group-item-action d-flex align-items-center <?= basename($_SERVER['PHP_SELF']) === 'manage_users.php' ? 'active' : '' ?>">
        <i class="bi bi-people me-2"></i> Manage Users
      </a>
      <a href="manage_products.php" class="list-group-item list-group-item-action d-flex align-items-center <?= basename($_SERVER['PHP_SELF']) === 'manage_products.php' ? 'active' : '' ?>">
        <i class="bi bi-box-seam me-2"></i> Manage Products
      </a>
      <a href="admin_orders.php" class="list-group-item list-group-item-action d-flex align-items-center <?= basename($_SERVER['PHP_SELF']) === 'admin_orders.php' ? 'active' : '' ?>">
        <i class="bi bi-list-ul me-2"></i> All Orders
      </a>

      <hr class="bg-light mx-3" />

      <a href="register_delivery.php" class="list-group-item list-group-item-action d-flex align-items-center <?= basename($_SERVER['PHP_SELF']) === 'register_delivery.php' ? 'active' : '' ?>">
        <i class="bi bi-person-plus me-2"></i> Add Delivery Person
      </a>
      <a href="delivery_list.php" class="list-group-item list-group-item-action d-flex align-items-center <?= basename($_SERVER['PHP_SELF']) === 'delivery_list.php' ? 'active' : '' ?>">
        <i class="bi bi-truck me-2"></i> Delivery List
      </a>
      <a href="manage_orders.php" class="list-group-item list-group-item-action d-flex align-items-center <?= basename($_SERVER['PHP_SELF']) === 'manage_orders.php' ? 'active' : '' ?>">
        <i class="bi bi-gear me-2"></i> Manage Orders
      </a>

      <hr class="bg-light mx-3" />

      <a href="restock_products.php" class="list-group-item list-group-item-action d-flex align-items-center text-danger" onclick="return confirm('Restock all products to 10 units each?');">
        <i class="bi bi-arrow-repeat me-2"></i> Restock Products
      </a>
    </div>
  </div>
</nav>

<!-- Main Content Wrapper -->
<div class="content-wrapper">
  <div class="container-fluid">

    <!-- Top Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm rounded mb-4">
      <div class="container-fluid">
        <span class="navbar-brand fw-bold">👋 Welcome, <?= htmlspecialchars($_SESSION["username"]) ?> (Admin)</span>
        
      </div>
    </nav>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
      <?php

      $cards = [
    ['title' => 'Total Orders', 'icon' => 'bi-box', 'count' => $totalOrders, 'color' => 'primary'],
    ['title' => 'Pending', 'icon' => 'bi-hourglass-split', 'count' => $pendingOrders, 'color' => 'warning'],
    ['title' => 'Delivered', 'icon' => 'bi-check-circle', 'count' => $deliveredOrders, 'color' => 'success'],
    ['title' => 'Revenue', 'icon' => 'bi-currency-dollar', 'count' => '৳' . number_format($totalRevenue, 2), 'color' => 'info'],
    ['title' => 'Delivery Persons', 'icon' => 'bi-truck', 'count' => $totalDelivery, 'color' => 'secondary'],];

      foreach ($cards as $card): ?>
        <div class="col-md-3">
          <div class="card border-<?= $card['color'] ?> shadow-sm text-center">
            <div class="card-body">
              <h5 class="card-title text-<?= $card['color'] ?>">
                <i class="bi <?= $card['icon'] ?>"></i> <?= $card['title'] ?>
              </h5>
              <p class="fs-4 fw-bold"><?= $card['count'] ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Orders Overview Chart -->
    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h5 class="card-title">📊 Orders Overview</h5>
        <div style="height: 250px;">
          <canvas id="ordersChart"></canvas>
        </div>
      </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="card-title mb-3">📋 Recent Orders</h5>
        <div class="table-responsive">
          <table class="table table-striped table-hover align-middle">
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
      </div>
    </div>

    
    <footer>
        <div class="text-center pt-3 border-top border-secondary mt-4">
          <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </div>
    </footer>
  </div>
</div>

<!-- Bootstrap JS & Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Orders Overview Chart
  const ctx = document.getElementById('ordersChart');
  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: ['Pending', 'Delivered'],
      datasets: [{
        data: [<?= $pendingOrders ?>, <?= $deliveredOrders ?>],
        backgroundColor: ['#ffc107', '#28a745']
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { position: 'bottom' }
      }
    }
  });
</script>

