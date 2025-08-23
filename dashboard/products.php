<?php
require_once "../includes/auth.php";
require_role("admin");
require_once "../includes/db.php";
include "../includes/layout.php";

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Manage Products - Qureshi Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f8f9fa;
    }
    h2 {
      font-weight: 700;
      color: #343a40;
    }
    .table thead th {
      text-transform: uppercase;
      font-size: 0.85rem;
      letter-spacing: 0.05rem;
    }
    .table td, .table th {
      vertical-align: middle;
    }
    .btn-outline-warning:hover {
      background-color: #ffc107;
      color: #212529;
    }
    .btn-outline-danger:hover {
      background-color: #dc3545;
      color: white;
    }
    .product-description {
      max-width: 300px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
  </style>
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
      <div class="card shadow-sm">
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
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
                    <td>
                      <span class="badge <?= $product['stock'] > 5 ? 'bg-success' : ($product['stock'] > 0 ? 'bg-warning text-dark' : 'bg-danger') ?>">
                        <?= $product['stock'] ?>
                      </span>
                    </td>
                    <td class="fw-semibold text-primary"><?= number_format($product['price'], 2) ?></td>
                    <td class="product-description" title="<?= htmlspecialchars($product['description']) ?>">
                      <?= nl2br(htmlspecialchars($product['description'])) ?>
                    </td>
                    <td class="text-center">
                      <a href="edit_product.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-outline-warning me-1" title="Edit">✏️</a>
                      <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?= $product['id'] ?>">🗑️</button>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    <?php else: ?>
      <div class="alert alert-info">No products found.</div>
    <?php endif; ?>

    <div class="mt-4 text-end">
      <a href="../logout.php" class="btn btn-secondary">Logout</a>
    </div>
  </div>

  <!-- Delete Confirmation Modal -->
  <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form action="delete_product.php" method="POST">
          <div class="modal-header">
            <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            Are you sure you want to delete this product? This action cannot be undone.
          </div>
          <div class="modal-footer">
            <input type="hidden" name="id" id="deleteProductId">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-danger">Yes, Delete</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Pass product ID to modal form
    const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', event => {
      const button = event.relatedTarget;
      const productId = button.getAttribute('data-id');
      document.getElementById('deleteProductId').value = productId;
    });
  </script>
</body>
</html>

    <footer>
        <div class="text-center pt-3 border-top border-secondary mt-4">
          <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </div>
    </footer>
