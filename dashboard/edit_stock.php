<?php
require_once "../includes/auth.php";
require_role("admin");
require_once "../includes/db.php";
include "../includes/layout.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["product_id"], $_POST["stock"])) {
    $product_id = intval($_POST["product_id"]);
    $new_stock = intval($_POST["stock"]);

    $stmt = $conn->prepare("UPDATE products SET stock = ? WHERE id = ?");
    $stmt->bind_param("ii", $new_stock, $product_id);

    if ($stmt->execute()) {
        $message = "✅ Stock updated successfully.";
    } else {
        $message = "❌ Failed to update stock.";
    }
    $stmt->close();
}

// Fetch all products
$result = $conn->query("SELECT id, name, stock FROM products ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Quick Stock Editor - Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📦 Quick Stock Editor</h2>
        <div>
            <a href="products.php" class="btn btn-outline-secondary btn-sm me-2">← Back to Products</a>
            <a href="admin.php" class="btn btn-outline-secondary btn-sm">Admin Panel</a>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="alert <?= strpos($message, '✅') !== false ? 'alert-success' : 'alert-danger' ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Product Name</th>
                        <th>Current Stock</th>
                        <th>Update Stock</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($product = $result->fetch_assoc()): ?>
                    <tr>
                        <form method="POST" class="d-flex align-items-center">
                            <td><?= htmlspecialchars($product['name']) ?></td>
                            <td><?= $product['stock'] ?></td>
                            <td style="width: 150px;">
                                <input type="number" name="stock" value="<?= $product['stock'] ?>" min="0" class="form-control form-control-sm" required>
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            </td>
                            <td>
                                <button type="submit" class="btn btn-primary btn-sm">Update</button>
                            </td>
                        </form>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

    <footer>
        <div class="text-center pt-3 border-top border-secondary mt-4">
          <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </div>
    </footer>