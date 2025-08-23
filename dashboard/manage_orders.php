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

<div class="container my-5" style="max-width: 900px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0 fs-2 fw-bold">📦 Manage Orders</h1>
        <a href="admin.php" class="btn btn-outline-secondary btn-sm px-3">
            ← Back to Dashboard
        </a>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded" role="alert">
            ✅ Order status updated successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (!$orders): ?>
        <div class="alert alert-danger shadow-sm rounded">❌ Failed to fetch orders. Please try again later.</div>
    <?php elseif ($orders->num_rows === 0): ?>
        <div class="alert alert-info shadow-sm rounded">ℹ️ No orders found.</div>
    <?php else: ?>
        <div class="table-responsive shadow-sm rounded border border-1 border-secondary-subtle">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-secondary text-secondary text-uppercase small">
                    <tr>
                        <th class="text-center" style="width: 5%;">#</th>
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
                            <td class="text-center fw-semibold"><?= (int)$row['id'] ?></td>
                            <td><?= htmlspecialchars($row['customer']) ?></td>
                            <td><?= htmlspecialchars($row['product']) ?></td>
                            <td>
                                <?php
                                $status = $row['status'];
                                $badgeClass = match ($status) {
                                    'pending' => 'bg-warning text-dark',
                                    'delivered' => 'bg-success',
                                    default => 'bg-secondary text-white',
                                };
                                ?>
                                <span class="badge <?= $badgeClass ?> text-uppercase small py-1 px-2">
                                    <?= ucfirst(htmlspecialchars($status)) ?>
                                </span>
                            </td>
                            <td class="text-nowrap"><?= date('M d, Y H:i', strtotime($row['order_time'])) ?></td>
                            <td>
                                <?php if ($status !== 'delivered'): ?>
                                    <form action="update_order_status.php" method="post" class="d-flex gap-2 align-items-center">
                                        <input type="hidden" name="order_id" value="<?= (int)$row['id'] ?>">
                                        <select name="status" class="form-select form-select-sm w-auto" aria-label="Update order status">
                                            <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="delivered" <?= $status === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary fw-semibold">Update</button>
                                    </form>
                                <?php else: ?>
                                    <em class="text-muted fst-italic">Delivered</em>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

    <footer>
        <div class="text-center pt-3 border-top border-secondary mt-4">
          <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </div>
    </footer>
