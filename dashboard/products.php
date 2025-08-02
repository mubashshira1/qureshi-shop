<?php
require_once "../includes/auth.php";
require_role("admin");
require_once "../includes/db.php";

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Manage Products - Qureshi Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>🛍️ Manage Products</h2>
      <div>
        <a href="admin.php" class="btn btn-outline-secondary me-2">← Admin Panel</a>
        <a href="add_product.php" class="btn btn-primary">➕ Add Product</a>
      </div>
    </div>

    <?php if ($result->num_rows > 0): ?>
      <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Category</th>
              <th>Stock</th>
              <th>Price (৳)</th>
              <th>Description</th>
              <th class="text-center">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($product = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $product['id'] ?></td>
                <td><?= htmlspecialchars($product['name']) ?></td>
                <td><?= htmlspecialchars($product['category']) ?></td>
                <td><?= $product['stock'] ?></td>
                <td><?= number_format($product['price'], 2) ?></td>
                <td><?= nl2br(htmlspecialchars($product['description'])) ?></td>
                <td class="text-center">
                  <a href="edit_product.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-outline-warning me-1" title="Edit">
                    ✏️
                  </a>
                  <form action="delete_product.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this product?');">
                    <input type="hidden" name="id" value="<?= $product['id'] ?>" />
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">🗑️</button>
                  </form>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="alert alert-info">No products found.</div>
    <?php endif; ?>
    <div class="mt-3">
      <a href="../logout.php" class="btn btn-secondary">Logout</a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
