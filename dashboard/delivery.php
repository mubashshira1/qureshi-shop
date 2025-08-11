<?php
require_once "../includes/auth.php";
require_role("delivery");
require_once "../includes/db.php";

$user_id = $_SESSION['user_id'];
$title = "Delivery Dashboard";
include "../includes/layout.php";

// --- Handle POST actions ---
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $filter = $_GET["status"] ?? "all";
    $allowed_filters = ["all", "pending", "delivered"];
    if (!in_array($filter, $allowed_filters)) $filter = "all";

    if (isset($_POST["deliver_id"])) {
        $deliver_id = intval($_POST["deliver_id"]);
        $stmt = $conn->prepare("UPDATE orders SET status = 'delivered' WHERE id = ? AND delivery_person_id = ?");
        $stmt->bind_param("ii", $deliver_id, $user_id);
        $stmt->execute();
        $stmt->close();
        header("Location: delivery.php?status=" . urlencode($filter));
        exit;
    } elseif (isset($_POST["claim_id"])) {
        $claim_id = intval($_POST["claim_id"]);
        $stmt = $conn->prepare("UPDATE orders SET delivery_person_id = ?, status = 'pending' WHERE id = ? AND delivery_person_id IS NULL");
        $stmt->bind_param("ii", $user_id, $claim_id);
        $stmt->execute();
        $stmt->close();
        header("Location: delivery.php?status=" . urlencode($filter));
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
$filter = $_GET["status"] ?? "all";
$allowed_filters = ["all", "pending", "delivered"];
if (!in_array($filter, $allowed_filters)) $filter = "all";

$sql = "
    SELECT o.id, u.username AS customer, GROUP_CONCAT(p.name SEPARATOR ', ') AS product_names, o.order_time, o.status
    FROM orders o
    JOIN users u ON o.user_id = u.id
    JOIN order_items oi ON oi.order_id = o.id
    JOIN products p ON oi.product_id = p.id
    WHERE o.delivery_person_id = ?
";
if ($filter !== "all") $sql .= " AND o.status = ?";
$sql .= " GROUP BY o.id ORDER BY o.order_time DESC";

$stmt = $conn->prepare($sql);
$filter !== "all" ? $stmt->bind_param("is", $user_id, $filter) : $stmt->bind_param("i", $user_id);
$stmt->execute();
$assigned = $stmt->get_result();
$stmt->close();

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

<main class="container mb-5">
    <h2 class="mb-4">🚚 Delivery Dashboard</h2>

    <?php if (isset($_GET['claimed'])): ?>
        <div class="alert <?= $_GET['claimed'] === '1' ? 'alert-success' : 'alert-danger' ?>">
            <?= $_GET['claimed'] === '1' ? '✅ Order claimed successfully!' : '⚠️ Failed to claim order. It might already be assigned.' ?>
        </div>
    <?php endif; ?>

    <?php if ($new_orders_count > 0): ?>
        <div class="card mb-4 border-info">
            <div class="card-header bg-info text-white fw-bold">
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
    <?php endif; ?>

    <form method="GET" class="mb-4">
        <label for="status" class="form-label fw-semibold">Filter Assigned Orders:</label>
        <select name="status" id="status" class="form-select w-auto d-inline-block" onchange="this.form.submit()">
            <option value="all" <?= $filter === "all" ? "selected" : "" ?>>All</option>
            <option value="pending" <?= $filter === "pending" ? "selected" : "" ?>>Pending</option>
            <option value="delivered" <?= $filter === "delivered" ? "selected" : "" ?>>Delivered</option>
        </select>
    </form>

    <div class="card mb-5">
        <div class="card-header bg-secondary text-white fw-bold">📦 Your Assigned Orders</div>
        <div class="card-body p-0">
            <?php if ($assigned->num_rows > 0): ?>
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
                        <?php while ($row = $assigned->fetch_assoc()): ?>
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

    <div class="card mb-5">
        <div class="card-header bg-warning fw-bold">📬 Unassigned Pending Orders</div>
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
</main>

<?php include "../includes/layout_footer.php"; ?>
