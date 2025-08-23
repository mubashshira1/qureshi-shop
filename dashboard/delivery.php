<?php
require_once "../includes/auth.php";
require_role("delivery");
require_once "../includes/db.php";

$user_id = $_SESSION['user_id'];
$title = "Delivery Dashboard";

include "../includes/layout.php";

// Determine current view tab (default to 'assigned')
$view = $_GET['view'] ?? 'assigned';
$allowed_views = ['assigned', 'unassigned', 'new'];
if (!in_array($view, $allowed_views)) $view = 'assigned';

// --- Handle POST actions ---
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["deliver_id"])) {
        $deliver_id = intval($_POST["deliver_id"]);
        $stmt = $conn->prepare("UPDATE orders SET status = 'delivered' WHERE id = ? AND delivery_person_id = ?");
        $stmt->bind_param("ii", $deliver_id, $user_id);
        $stmt->execute();
        $stmt->close();
        header("Location: delivery.php?view=assigned");
        exit;
    } elseif (isset($_POST["claim_id"])) {
        $claim_id = intval($_POST["claim_id"]);
        $stmt = $conn->prepare("UPDATE orders SET delivery_person_id = ?, status = 'pending' WHERE id = ? AND delivery_person_id IS NULL");
        $stmt->bind_param("ii", $user_id, $claim_id);
        $stmt->execute();
        $stmt->close();
        header("Location: delivery.php?view=new&claimed=1");
        exit;
    }
}

// --- Notifications ---
$notif_stmt = $conn->prepare("
    SELECT COUNT(*) AS new_orders_count 
    FROM orders 
    WHERE delivery_person_id IS NULL AND status = 'pending'
");
$notif_stmt->execute();
$notif_result = $notif_stmt->get_result()->fetch_assoc();
$new_orders_count = $notif_result['new_orders_count'];
$notif_stmt->close();

// --- New unassigned orders preview ---
$new_orders_stmt = $conn->prepare("
    SELECT o.id, u.username AS customer, GROUP_CONCAT(p.name SEPARATOR ', ') AS product_names, o.order_time
    FROM orders o
    JOIN users u ON o.user_id = u.id
    JOIN order_items oi ON oi.order_id = o.id
    JOIN products p ON oi.product_id = p.id
    WHERE o.delivery_person_id IS NULL AND o.status = 'pending'
    GROUP BY o.id
    ORDER BY o.order_time ASC
    LIMIT 5
");
$new_orders_stmt->execute();
$new_orders = $new_orders_stmt->get_result();

// --- Assigned orders ---
$assigned_stmt = $conn->prepare("
    SELECT o.id, u.username AS customer, GROUP_CONCAT(p.name SEPARATOR ', ') AS product_names, o.order_time, o.status
    FROM orders o
    JOIN users u ON o.user_id = u.id
    JOIN order_items oi ON oi.order_id = o.id
    JOIN products p ON oi.product_id = p.id
    WHERE o.delivery_person_id = ?
    GROUP BY o.id
    ORDER BY o.order_time DESC
");
$assigned_stmt->bind_param("i", $user_id);
$assigned_stmt->execute();
$assigned_orders = $assigned_stmt->get_result();
$assigned_stmt->close();

// --- All unassigned orders ---
$unassigned = $conn->query("
    SELECT o.id, u.username AS customer, GROUP_CONCAT(p.name SEPARATOR ', ') AS product_names, o.order_time
    FROM orders o
    JOIN users u ON o.user_id = u.id
    JOIN order_items oi ON oi.order_id = o.id
    JOIN products p ON oi.product_id = p.id
    WHERE o.status = 'pending' AND o.delivery_person_id IS NULL
    GROUP BY o.id
    ORDER BY o.order_time ASC
");
?>

<!-- Include Bootstrap Icons CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
/* Sidebar styling */
.sidebar {
    box-shadow: 2px 0 5px rgba(0,0,0,0.05);
    background-color: #f8f9fa;
    height: 100vh;
    position: sticky;
    top: 0;
}

.list-group-item.active {
    background-color: #adb5bd; /* soft gray-blue */
    border-color: #adb5bd;
    color: #212529;
    font-weight: 600;
}

.main-content {
    padding-left: 2rem;
    padding-top: 1rem;
}

/* Responsive fix for sidebar height */
@media (max-width: 767.98px) {
    .sidebar {
        height: auto;
        position: relative;
    }
}
</style>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
            <div class="position-sticky pt-3 px-3">
                <h4 class="mb-4 text-black fw-bold">🚚 Delivery Dashboard</h4>

                <div class="list-group">
                    <a href="delivery.php?view=assigned" 
                       class="list-group-item list-group-item-action d-flex align-items-center <?= $view === 'assigned' ? 'active' : '' ?>">
                        <i class="bi bi-box-seam me-2"></i> Assigned Orders
                    </a>
                    <a href="delivery.php?view=unassigned" 
                       class="list-group-item list-group-item-action d-flex align-items-center <?= $view === 'unassigned' ? 'active' : '' ?>">
                        <i class="bi bi-inbox-fill me-2"></i> Unassigned Pending
                    </a>
                    <a href="delivery.php?view=new" 
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?= $view === 'new' ? 'active' : '' ?>">
                        <span><i class="bi bi-bell-fill me-2"></i> New Orders to Claim</span>
                        <?php if ($new_orders_count > 0): ?>
                            <span class="badge bg-danger rounded-pill"><?= $new_orders_count ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="delivery_profile.php" 
                    class="list-group-item list-group-item-action d-flex align-items-center <?= $current_page === 'profile.php' ? 'active' : '' ?>">
                    <i class="bi bi-person-circle me-2"></i> Profile
                    </a>

                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="col-md-9 col-lg-10 main-content">

            <h2 class="mb-4">🚚 Delivery Dashboard</h2>

            <?php if (isset($_GET['claimed'])): ?>
                <div class="alert <?= $_GET['claimed'] === '1' ? 'alert-success' : 'alert-danger' ?>">
                    <?= $_GET['claimed'] === '1' ? '✅ Order claimed successfully!' : '⚠️ Failed to claim order. It might already be assigned.' ?>
                </div>
            <?php endif; ?>

            <?php if ($view === 'new'): ?>
                <?php if ($new_orders_count > 0): ?>
                    <div class="card mb-4 border-info">
                        <div class="card-header" style="background-color: #e2e3e5; color: #212529; font-weight: 600;">

                            🚨 <?= $new_orders_count ?> New Unassigned Order<?= $new_orders_count > 1 ? 's' : '' ?>
                        </div>
                        <ul class="list-group list-group-flush">
                            <?php while ($order = $new_orders->fetch_assoc()): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        Order #<?= $order['id'] ?> - 
                                        <strong><?= htmlspecialchars($order['product_names']) ?></strong> 
                                        for <?= htmlspecialchars($order['customer']) ?>
                                        at <small><?= $order['order_time'] ?></small>
                                    </div>
                                    <form method="POST">
                                        <input type="hidden" name="claim_id" value="<?= $order['id'] ?>">
                                        <button class="btn btn-sm btn-outline-primary">📥 Claim</button>
                                    </form>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    </div>
                <?php else: ?>
                    <p>No new unassigned orders available.</p>
                <?php endif; ?>

            <?php elseif ($view === 'assigned'): ?>

                <form method="GET" class="mb-4">
                    <label for="status" class="form-label fw-semibold">Filter Assigned Orders:</label>
                    <select name="status" id="status" class="form-select w-auto d-inline-block" onchange="this.form.submit()">
                        <option value="all" <?= (!isset($_GET['status']) || $_GET['status'] === "all") ? "selected" : "" ?>>All</option>
                        <option value="pending" <?= (isset($_GET['status']) && $_GET['status'] === "pending") ? "selected" : "" ?>>Pending</option>
                        <option value="delivered" <?= (isset($_GET['status']) && $_GET['status'] === "delivered") ? "selected" : "" ?>>Delivered</option>
                    </select>
                    <input type="hidden" name="view" value="assigned">
                </form>

                <?php
                // Filter assigned orders by status if provided
                $filter = $_GET['status'] ?? 'all';
                $allowed_filters = ['all', 'pending', 'delivered'];
                if (!in_array($filter, $allowed_filters)) $filter = 'all';

                $sql = "
                    SELECT o.id, u.username AS customer, GROUP_CONCAT(p.name SEPARATOR ', ') AS product_names, o.order_time, o.status
                    FROM orders o
                    JOIN users u ON o.user_id = u.id
                    JOIN order_items oi ON oi.order_id = o.id
                    JOIN products p ON oi.product_id = p.id
                    WHERE o.delivery_person_id = ?
                ";
                if ($filter !== 'all') $sql .= " AND o.status = ?";
                $sql .= " GROUP BY o.id ORDER BY o.order_time DESC";

                $stmt = $conn->prepare($sql);
                if ($filter !== 'all') {
                    $stmt->bind_param("is", $user_id, $filter);
                } else {
                    $stmt->bind_param("i", $user_id);
                }
                $stmt->execute();
                $assigned_filtered = $stmt->get_result();
                $stmt->close();
                ?>

                <div class="card mb-5">
                    <div class="card-header" style="background-color: #e2e3e5; color: #212529; font-weight: 600;"> 📦 Your Assigned Orders</div>
                    <div class="card-body p-0">
                        <?php if ($assigned_filtered->num_rows > 0): ?>
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Customer</th>
                                        <th>Products</th>
                                        <th>Order Time</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $assigned_filtered->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= $row['id'] ?></td>
                                            <td><?= htmlspecialchars($row['customer']) ?></td>
                                            <td><?= htmlspecialchars($row['product_names']) ?></td>
                                            <td><?= $row['order_time'] ?></td>
                                            <td><?= ucfirst($row['status']) ?></td>
                                            <td>
                                                <?php if ($row['status'] !== 'delivered'): ?>
                                                    <form method="POST" class="d-inline">
                                                        <input type="hidden" name="deliver_id" value="<?= $row['id'] ?>">
                                                        <button class="btn btn-success btn-sm">✅ Mark Delivered</button>
                                                    </form>
                                                <?php else: ?>
                                                    <span class="text-success">✅ Delivered</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="p-3 mb-0">No assigned orders found.</p>
                        <?php endif; ?>
                    </div>
                </div>

            <?php elseif ($view === 'unassigned'): ?>

                <div class="card mb-5">
                    <div class="card-header" style="background-color: #e2e3e5; color: #212529; font-weight: 600;"> 📬 Unassigned Pending Orders</div>
                    <div class="card-body p-0">
                        <?php if ($unassigned->num_rows > 0): ?>
                            <table class="table table-striped mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Customer</th>
                                        <th>Products</th>
                                        <th>Order Time</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $unassigned->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= $row['id'] ?></td>
                                            <td><?= htmlspecialchars($row['customer']) ?></td>
                                            <td><?= htmlspecialchars($row['product_names']) ?></td>
                                            <td><?= $row['order_time'] ?></td>
                                            <td>
                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="claim_id" value="<?= $row['id'] ?>">
                                                    <button class="btn btn-sm btn-outline-primary">📥 Claim</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="p-3 mb-0">No unassigned orders available.</p>
                        <?php endif; ?>
                    </div>
                </div>

            <?php endif; ?>

        </main>
    </div>
</div>
    <footer>
        <div class="text-center pt-3 border-top border-secondary mt-4">
          <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </div>
    </footer>