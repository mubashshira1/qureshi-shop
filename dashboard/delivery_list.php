<?php
require_once "../includes/auth.php";
require_role("admin");
require_once "../includes/db.php";
include "../includes/layout.php";

// Fetch all delivery users
$query = "SELECT id, username FROM users WHERE role = 'delivery' ORDER BY username ASC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Delivery Persons List - Qureshi Shop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container py-5">
    <!-- Header Section -->
    <header class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">📋 Delivery Persons List</h1>
        <div>
            <a href="admin.php" class="btn btn-outline-secondary btn-sm me-2">← Admin Panel</a>
            <a href="register_delivery.php" class="btn btn-primary btn-sm">➕ Add Delivery Person</a>
        </div>
    </header>

    <!-- Success Message -->
    <?php if (!empty($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            ✅ Delivery person deleted successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Delivery Persons Table -->
    <?php if ($result && $result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle">
                <thead class="table-dark">
                <tr>
                    <th scope="col" style="width: 5%;">ID</th>
                    <th scope="col">Username</th>
                    <th scope="col" style="width: 180px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($delivery = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= (int)$delivery['id'] ?></td>
                        <td><?= htmlspecialchars($delivery['username'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="edit_delivery.php?id=<?= (int)$delivery['id'] ?>" class="btn btn-sm btn-warning" aria-label="Edit delivery person <?= htmlspecialchars($delivery['username']) ?>">✏️ Edit</a>

                                <form method="POST" action="delete_delivery.php" onsubmit="return confirm('Are you sure you want to delete delivery person <?= addslashes(htmlspecialchars($delivery['username'])) ?>?');" class="m-0">
                                    <input type="hidden" name="id" value="<?= (int)$delivery['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" aria-label="Delete delivery person <?= htmlspecialchars($delivery['username']) ?>">🗑️ Delete</button>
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
    <footer>
        <div class="text-center pt-3 border-top border-secondary mt-4">
          <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </div>
    </footer>