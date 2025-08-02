<?php
session_start();
require_once "includes/db.php";

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $productId = (int) $_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? max(1, (int) $_POST['quantity']) : 1;

    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }
    header("Location: browse.php");
    exit;
}

// Fetch products
$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Browse Products - Qureshi Shop</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body { background-color: #f8f9fa; }
    .card-img-top { height: 200px; object-fit: cover; }
  </style>
</head>

<body>
<!-- ✅ Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Qureshi Shop</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
      <span class="navbar-toggler-icon"></span>
    </button>
  </div>
</nav>

<!-- ✅ View Cart Button -->
<div class="container mt-5 pt-4 d-flex justify-content-end">
  <a href="cart.php" class="btn btn-outline-primary">
    <i class="bi bi-cart4"></i> View Cart
    <?php if (!empty($_SESSION['cart'])): ?>
      <span class="badge bg-danger ms-1"><?= array_sum($_SESSION['cart']) ?></span>
    <?php endif; ?>
  </a>
</div>

<div class="container py-4">
  <h2 class="mb-3">🛍️ Browse Products</h2>
  <p class="text-muted">No login required — just explore what’s in store!</p>

  <?php if ($result && $result->num_rows > 0): ?>
    <div class="row row-cols-1 row-cols-md-3 g-4">
      <?php while ($product = $result->fetch_assoc()): ?>
        <div class="col">
          <div class="card h-100 shadow-sm">
            <!-- Product image -->
            <img src="<?= htmlspecialchars($product['image'] ?: '/assets/img/placeholder.png') ?>"
                 class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">

            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
              <p class="card-text"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
              <p class="text-muted mb-1"><small>Category: <?= htmlspecialchars($product['category']) ?></small></p>
            </div>

            <div class="card-footer bg-white border-0 d-flex flex-column">
              <div class="d-flex justify-content-between mb-2">
                <span class="fw-bold text-primary">৳<?= number_format($product['price'], 2) ?></span>
                <span class="badge bg-<?= $product['stock'] > 0 ? 'success' : 'danger' ?>">
                  <?= $product['stock'] > 0 ? 'In Stock' : 'Out of Stock' ?>
                </span>
              </div>

              <?php if ($product['stock'] > 0): ?>
                <form method="POST" class="d-flex align-items-center">
                  <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                  <input type="number" name="quantity" value="1" min="1" class="form-control form-control-sm me-2" style="width: 80px;">
                  <button type="submit" class="btn btn-sm btn-primary w-100">
                    <i class="bi bi-cart-plus"></i> Add to Cart
                  </button>
                </form>
              <?php else: ?>
                <button class="btn btn-sm btn-secondary w-100" disabled>Out of Stock</button>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <p class="text-muted">No products available at the moment. Please check back later.</p>
  <?php endif; ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
