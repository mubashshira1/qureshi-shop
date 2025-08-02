<?php
require_once "../includes/auth.php";
require_role("admin");
require_once "../includes/db.php";

// Fetch all delivery users
$result = $conn->query("SELECT id, username FROM users WHERE role = 'delivery' ORDER BY username ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Delivery Persons - Qureshi Shop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">📋 Delivery Persons</h2>
        <div>
            <a href="admin.php" class="btn btn-outline-secondary btn-sm me-2">← Admin Panel</a>
            <a href="register_delivery.php" class="btn btn-primary btn-sm">➕ Add Delivery Person</a>
        </div>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
        <div class="alert alert-success">✅ Delivery person deleted successfully.</div>
    <?php endif; ?>

    <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Username</th>
                        <th scope="col" style="width: 180px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($delivery = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $delivery['id'] ?></td>
                            <td><?= htmlspecialchars($delivery['username']) ?></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="edit_delivery.php?id=<?= $delivery['id'] ?>" class="btn btn-sm btn-warning">✏️ Edit</a>
                                    <form method="POST" action="delete_delivery.php" onsubmit="return confirm('Are you sure you want to delete this delivery person?');">
                                        <input type="hidden" name="id" value="<?= $delivery['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">🗑️ Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No delivery persons found.</div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
