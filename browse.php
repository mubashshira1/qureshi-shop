<?php
session_start();
require_once "includes/db.php";

// Handle Search and Filter
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

$query = "SELECT * FROM products WHERE 1";
$params = [];
$types = '';

if ($search) {
    $query .= " AND name LIKE ?";
    $params[] = "%$search%";
    $types .= 's';
}

if ($category) {
    $query .= " AND category = ?";
    $params[] = $category;
    $types .= 's';
}

$stmt = $conn->prepare($query);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Browse Products - Qureshi Shop</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f4f4f8; }
    .navbar-brand { font-weight: bold; }
    .card-img-top {
      height: 200px;
      object-fit: cover;
      background-color: #e0e0e0;
      transition: transform 0.3s ease;
    }
    .card:hover .card-img-top {
      transform: scale(1.05);
    }
    .search-form .form-control {
      max-width: 300px;
    }
    .placeholder-img {
      height: 200px;
      background: linear-gradient(135deg, #eee, #ccc);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #888;
    }
  </style>
</head>

<body>
<!-- ✅ Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">🛍️ Qureshi Shop</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navLinks">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navLinks">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a href="login.php" class="btn btn-outline-light">Login to Shop</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- ✅ Page Content -->
<div class="container mt-5 pt-5">
  <h2 class="mb-4">Explore Our Products</h2>
  <!-- 🔍 Search & Filter -->
  <form method="GET" class="row align-items-center g-2 mb-4 search-form">
    <div class="col-auto">
      <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control" placeholder="Search products">
    </div>
    <div class="col-auto">
      <select name="category" class="form-select">
        <option value="">All Categories</option>
        <option value="Electronics" <?= $category === 'Electronics' ? 'selected' : '' ?>>Electronics</option>
        <option value="Fashion" <?= $category === 'Fashion' ? 'selected' : '' ?>>Fashion</option>
        <option value="Groceries" <?= $category === 'Groceries' ? 'selected' : '' ?>>Groceries</option>
      </select>
    </div>
    <div class="col-auto">
      <button class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
    </div>
    <div class="col-auto">
      <a href="index.php" class="btn btn-secondary">← Back to Dashboard</a>
    </div>
  </form>

  <!-- 🛒 Product Grid -->
  <div class="row row-cols-1 row-cols-md-3 g-4">
    <?php if ($result->num_rows > 0): ?>
      <?php while ($product = $result->fetch_assoc()): ?>
        <div class="col">
          <div class="card h-100 shadow-sm border-0">
            <?php if ($product['image']): ?>
              <img src="<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
            <?php else: ?>
              <div class="placeholder-img">
                <i class="bi bi-image" style="font-size: 2rem;"></i>
              </div>
            <?php endif; ?>
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
              <p class="text-muted mb-1">
                ৳<?= number_format($product['price'], 2) ?> <small class="text-secondary">per <?= htmlspecialchars($product['unit']) ?></small>
              </p>
              <span class="badge bg-<?= $product['stock'] > 0 ? 'success' : 'danger' ?>">
                <?= $product['stock'] > 0 ? 'In Stock' : 'Out of Stock' ?>
              </span>
              <p class="mt-2"><?= htmlspecialchars(substr($product['description'], 0, 80)) ?>...</p>
            </div>
            <div class="card-footer bg-white border-0">
              <button class="btn btn-outline-secondary w-100" data-bs-toggle="modal" data-bs-target="#productModal<?= $product['id'] ?>">
                View Details
              </button>
            </div>
          </div>
        </div>

        <!-- 🔍 Product Modal -->
        <div class="modal fade" id="productModal<?= $product['id'] ?>" tabindex="-1">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title"><?= htmlspecialchars($product['name']) ?></h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="col-md-5">
                    <?php if ($product['image']): ?>
                      <img src="<?= htmlspecialchars($product['image']) ?>" class="img-fluid rounded">
                    <?php else: ?>
                      <div class="placeholder-img w-100 rounded" style="height: 300px;">
                        <i class="bi bi-image" style="font-size: 3rem;"></i>
                      </div>
                    <?php endif; ?>
                  </div>
                  <div class="col-md-7">
                    <p><strong>Category:</strong> <?= htmlspecialchars($product['category']) ?></p>
                    <p><strong>Price:</strong> ৳<?= number_format($product['price'], 2) ?> per <?= htmlspecialchars($product['unit']) ?></p>
                    <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                    <p>
                      <span class="badge bg-<?= $product['stock'] > 0 ? 'success' : 'danger' ?>">
                        <?= $product['stock'] > 0 ? 'In Stock' : 'Out of Stock' ?>
                      </span>
                    </p>
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <a href="login.php" class="btn btn-primary">Login to Shop</a>
                <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
              </div>
            </div>
          </div>
        </div>

      <?php endwhile; ?>
    <?php else: ?>
      <div class="col">
        <p class="text-black">No products found matching your filters.</p>
      </div>
    <?php endif; ?>
  </div>

  <!-- ✅ Footer -->
  <div class="text-center pt-3 border-top border-secondary mt-4">
    <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
