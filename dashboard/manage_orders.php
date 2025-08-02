<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";
require_role("admin");

$title = "Manage Orders";
include "../includes/layout.php";

// Fetch all orders
$orders = $conn->query("
    SELECT o.id, u.username AS customer, p.name AS product, o.status, o.order_time
    FROM orders o
    JOIN users u ON o.user_id = u.id
    JOIN products p ON o.product_id = p.id
    ORDER BY o.order_time DESC
");
?>

<h1 class="mb-4">📦 Manage Orders</h1>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">✅ Order status updated successfully.</div>
<?php endif; ?>

<table class="table table-bordered table-hover align-middle">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Product</th>
            <th>Status</th>
            <th>Order Time</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $orders->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['customer']) ?></td>
                <td><?= htmlspecialchars($row['product']) ?></td>
                <td>
                    <span class="badge <?= $row['status'] === 'pending' ? 'bg-warning text-dark' : 'bg-success' ?>">
                        <?= ucfirst($row['status']) ?>
                    </span>
                </td>
                <td><?= $row['order_time'] ?></td>
                <td>
                    <?php if ($row['status'] !== 'delivered'): ?>
                        <form action="update_order_status.php" method="post" class="d-flex gap-2">
                            <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                            <select name="status" class="form-select form-select-sm">
                                <option value="pending" <?= $row['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="delivered" <?= $row['status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Update</button>
                        </form>
                    <?php else: ?>
                        <em class="text-muted">Delivered</em>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include "../includes/layout_footer.php"; ?>
