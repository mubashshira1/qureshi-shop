<?php
require_once "../includes/auth.php";
require_role("admin");
require_once "../includes/db.php";

// Get all orders with user and product info
$query = "
    SELECT o.id AS order_id, u.username, p.name AS product_name, o.order_time, o.status
    FROM orders o
    JOIN users u ON o.user_id = u.id
    JOIN products p ON o.product_id = p.id
    ORDER BY o.order_time DESC
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Orders - Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📋 All Orders</h2>
        <div>
            <a href="admin.php" class="btn btn-outline-secondary btn-sm me-2">← Dashboard</a>
            <a href="../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>

    <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Order ID</th>
                        <th scope="col">User</th>
                        <th scope="col">Product</th>
                        <th scope="col">Order Time</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['order_id'] ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['product_name']) ?></td>
                            <td><?= date("d M Y, h:i A", strtotime($row['order_time'])) ?></td>
                            <td>
                                <span class="badge bg-<?= $row['status'] === 'pending' ? 'warning text-dark' : 'success' ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($row['status'] === 'pending'): ?>
                                    <form method="POST" action="mark_delivered.php" class="d-inline">
                                        <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-success">✅ Mark Delivered</button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-success fw-bold">✔ Delivered</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No orders yet.</div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
