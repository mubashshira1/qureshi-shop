<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";
require_role("admin");

$title = "Manage Orders";
include "../includes/layout.php";

// Fetch all orders
$orders_query = "
SELECT o.id, u.username AS customer, p.name AS product, o.status, o.order_time
FROM orders o
JOIN users u ON o.user_id = u.id
JOIN order_items oi ON o.id = oi.order_id
JOIN products p ON oi.product_id = p.id
ORDER BY o.order_time DESC
";

$orders = $conn->query($orders_query);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">📦 Manage Orders</h1>
    <a href="admin.php" class="btn btn-outline-secondary">← Back to Dashboard</a>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        ✅ Order status updated successfully.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (!$orders): ?>
    <div class="alert alert-danger">❌ Failed to fetch orders. Please try again later.</div>
<?php else: ?>
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-bordered table-hover align-middle mb-0 bg-white">
            <thead class="table-dark">
                <tr>
                    <th style="width: 5%;">#</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th style="width: 120px;">Status</th>
                    <th style="width: 160px;">Order Time</th>
                    <th style="width: 200px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $orders->fetch_assoc()): ?>
                    <tr>
                        <td><?= (int)$row['id'] ?></td>
                        <td><?= htmlspecialchars($row['customer']) ?></td>
                        <td><?= htmlspecialchars($row['product']) ?></td>
                        <td>
                            <?php
                            $status = $row['status'];
                            if (PHP_VERSION_ID >= 80000) {
                                $badgeClass = match($status) {
                                    'pending' => 'bg-warning text-dark',
                                    'delivered' => 'bg-success',
                                    default => 'bg-secondary',
                                };
                            } else {
                                if ($status === 'pending') {
                                    $badgeClass = 'bg-warning text-dark';
                                } elseif ($status === 'delivered') {
                                    $badgeClass = 'bg-success';
                                } else {
                                    $badgeClass = 'bg-secondary';
                                }
                            }
                            ?>
                            <span class="badge <?= $badgeClass ?>">
                                <?= ucfirst(htmlspecialchars($status)) ?>
                            </span>
                        </td>
                        <td><?= date('M d, Y H:i', strtotime($row['order_time'])) ?></td>
                        <td>
                            <?php if ($status !== 'delivered'): ?>
                                <form action="update_order_status.php" method="post" class="d-flex gap-2 align-items-center">
                                    <input type="hidden" name="order_id" value="<?= (int)$row['id'] ?>">
                                    <select name="status" class="form-select form-select-sm w-auto" aria-label="Update order status">
                                        <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="delivered" <?= $status === 'delivered' ? 'selected' : '' ?>>Delivered</option>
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
    </div>
<?php endif; ?>


<?php include "../includes/layout_footer.php"; ?>
