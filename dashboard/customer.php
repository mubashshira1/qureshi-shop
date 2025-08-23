<?php
require_once "../includes/auth.php";
require_role("customer");
require_once "../includes/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$title = "Customer Dashboard - Qureshi Shop";

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Get selected category from query string
$selected_category = $_GET['category'] ?? 'all';

// Fetch categories
$categories = $conn->query("SELECT DISTINCT category FROM products");

// Fetch products based on category
if ($selected_category !== 'all') {
    $stmt = $conn->prepare("SELECT * FROM products WHERE category = ? ORDER BY name ASC");
    $stmt->bind_param("s", $selected_category);
    $stmt->execute();
    $products = $stmt->get_result();
} else {
    $products = $conn->query("SELECT * FROM products ORDER BY name ASC");
}

// Count cart items
$cart_items = array_sum($_SESSION['cart']);

include "../includes/layout.php";
?>

<style>
body { background: #f2f2f2; font-family: 'Segoe UI', sans-serif; }
.sidebar {
  height: 100vh; position: fixed; left: 0; top: 0; width: 220px;
  background: #111; color: #fff; padding-top: 25px; z-index: 1000;
}
.sidebar h4 { text-align: center; margin-bottom: 25px; font-weight: 600; font-size: 1.2rem; }
.sidebar a {
  display: flex; align-items: center; gap: 10px; padding: 12px 20px;
  color: #ddd; text-decoration: none; font-weight: 500; border-radius: 8px;
  margin: 5px 10px; transition: background 0.2s, color 0.2s;
}
.sidebar a.active, .sidebar a:hover { background: #444; color: #fff; }
.main-content { margin-left: 220px; padding: 25px; transition: margin-left 0.3s ease; }
.product-card .card { border-radius: 1rem; transition: all 0.3s ease; cursor: pointer; overflow: hidden; background: #fff; }
.product-card .card:hover { transform: translateY(-5px); box-shadow: 0 1rem 2rem rgba(0,0,0,0.1); }
.product-card img { height: 100px; object-fit: cover; border-radius: 1rem 1rem 0 0; width: 100%; }
.card-body p { min-height: 45px; font-size: 0.9rem; color: #555; }
.card-footer { background: #f9f9f9; border-top: 1px solid #eee; }
.card-footer button { transition: transform 0.2s ease; }
.card-footer button:hover { transform: scale(1.05); }
.badge { font-size: 0.75rem; font-weight: 500; padding: 5px 8px; }
.badge-success { background: #28a745; color: #fff; }
.badge-light { background: #eee; color: #333; }
.toast-container { z-index: 2000; }
</style>

<div class="sidebar">
  <h4><?= htmlspecialchars($_SESSION['username'] ?? 'Guest') ?> (<?= ucfirst($_SESSION['role'] ?? 'unknown') ?>)</h4>
  <a href="customer.php" class="active">Dashboard</a>
  <a href="my_orders.php">My Orders</a>
  <a href="cart.php">My Cart (<span id="cartCount"><?= $cart_items ?></span>)</a>
  <a href="customer_profile.php">Profile</a>
  <a href="../includes/logout.php">Logout</a>
</div>

<div class="main-content">
  <h2>👋 Welcome back, <?= htmlspecialchars($_SESSION['username'] ?? 'Guest') ?>!</h2>

  <!-- Category Filter -->
  <form method="GET" class="mb-4">
    <label for="category">Filter by Category:</label>
    <select name="category" id="category" onchange="this.form.submit()" class="form-select w-auto d-inline-block ms-2">
      <option value="all">All Categories</option>
      <?php while ($cat = $categories->fetch_assoc()): ?>
        <option value="<?= htmlspecialchars($cat['category']) ?>" <?= $selected_category === $cat['category'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($cat['category']) ?>
        </option>
      <?php endwhile; ?>
    </select>
  </form>

  <!-- Search Bar -->
  <input type="text" id="searchInput" class="form-control mb-3" placeholder="🔍 Search products...">

  <!-- Product Grid -->
  <div class="row">
    <?php while ($row = $products->fetch_assoc()): ?>
      <div class="col-md-4 mb-4 product-card" data-name="<?= htmlspecialchars($row['name']) ?>">
        <div class="card">
          <img src="../<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
            <p><?= htmlspecialchars($row['description']) ?></p>
            <span class="badge badge-success">In Stock</span>
            <span class="badge badge-light">৳<?= htmlspecialchars($row['price']) ?> / <?= htmlspecialchars($row['unit']) ?></span>
          </div>
          <div class="card-footer text-center">
            <button class="btn btn-primary add-to-cart-btn" data-id="<?= $row['id'] ?>">Add to Cart</button>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<!-- Toast Notification -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div id="cartToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">Added to cart!</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>

<script>
document.getElementById('searchInput').addEventListener('input', function () {
  const query = this.value.toLowerCase();
  document.querySelectorAll('.product-card').forEach(card => {
    const name = card.dataset.name.toLowerCase();
    card.style.display = name.includes(query) ? 'block' : 'none';
  });
});

// AJAX Add to Cart
document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const productId = btn.dataset.id;
    fetch('add_to_cart.php', {
      method: 'POST',
      headers: {'Content-Type':'application/x-www-form-urlencoded'},
      body: 'product_id=' + productId + '&quantity=1'
    })
    .then(res => res.text())
    .then(data => {
      // Update cart count
      const countElem = document.getElementById('cartCount');
      countElem.textContent = parseInt(countElem.textContent) + 1;

      // Show toast
      const toastElem = new bootstrap.Toast(document.getElementById('cartToast'));
      toastElem.show();
    });
  });
});
</script>

<footer>
  <div class="text-center pt-3 border-top border-secondary mt-4">
    <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
  </div>
</footer>
