<?php
require_once "../includes/auth.php";
require_role("customer");
require_once "../includes/db.php";

$title = "Customer Dashboard - Qureshi Shop";
$products = $conn->query("SELECT * FROM products ORDER BY name ASC");
$categories = $conn->query("SELECT DISTINCT category FROM products");
include "../includes/layout.php";
?>

<!-- Styles -->
<style>
body {
  background: linear-gradient(120deg, #f8f9fa, #eef2f7);
  font-family: 'Segoe UI', sans-serif;
}
.card {
  border-radius: 1rem;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.card:hover {
  transform: translateY(-4px);
  box-shadow: 0 0.75rem 1.5rem rgba(0,0,0,0.08);
}
.card-img-top {
  height: 200px;
  object-fit: cover;
  border-top-left-radius: 1rem;
  border-top-right-radius: 1rem;
}
.modal-img {
  height: 250px;
  object-fit: cover;
  border-radius: 0.75rem;
}
</style>

<!-- ✅ Toast -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div id="cartToast" class="toast align-items-center text-white bg-success border-0 shadow" role="alert">
    <div class="d-flex">
      <div class="toast-body">✅ Product added to cart!</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>

<!-- 💡 Content -->
<div class="container py-5">
  <!-- Header -->
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <h2 class="fw-bold text-primary mb-0">👋 Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
    <div>
      <a href="my_orders.php" class="btn btn-outline-primary me-2">
        <i class="bi bi-box-seam"></i> My Orders
      </a>
      <a href="cart.php" class="btn btn-outline-success">
        <i class="bi bi-cart-check"></i> View Cart
      </a>
    </div>
  </div>

  <!-- 🔍 Search & Filter -->
  <div class="row g-2 mb-4">
    <div class="col-md-6">
      <input type="text" id="searchInput" class="form-control form-control-lg shadow-sm" placeholder="🔍 Search products...">
    </div>
    <div class="col-md-6">
      <select id="categoryFilter" class="form-select form-select-lg shadow-sm">
        <option value="">📂 All Categories</option>
        <?php while ($cat = $categories->fetch_assoc()): ?>
          <option value="<?= htmlspecialchars($cat['category']) ?>"><?= htmlspecialchars($cat['category']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>
  </div>

  <!-- 🛍️ Products -->
  <div class="row g-4" id="productGrid">
    <?php while ($p = $products->fetch_assoc()): ?>
      <div class="col-sm-6 col-lg-4 product-card" data-category="<?= htmlspecialchars($p['category']) ?>" data-name="<?= htmlspecialchars($p['name']) ?>">
        <div class="card h-100 shadow-sm">
          <img src="<?= $p['image'] ?: 'assets/products/default.jpg' ?>" class="card-img-top" alt="<?= htmlspecialchars($p['name']) ?>">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-semibold"><?= htmlspecialchars($p['name']) ?></h5>
            <p class="text-muted small flex-grow-1"><?= htmlspecialchars(substr($p['description'], 0, 70)) ?>...</p>
            <div class="mt-2">
              <span class="badge bg-light text-primary border"><?= htmlspecialchars($p['category']) ?></span>
              <span class="badge <?= $p['stock'] > 0 ? 'bg-success' : 'bg-danger' ?>">
                <?= $p['stock'] > 0 ? 'In Stock' : 'Out of Stock' ?>
              </span>
            </div>
          </div>
          <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
            <span class="fw-bold text-dark">৳<?= number_format($p['price'], 2) ?></span>
            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#productModal<?= $p['id'] ?>">
              <i class="bi bi-eye"></i> View
            </button>
          </div>
        </div>
      </div>

      <!-- 📦 Product Modal -->
      <div class="modal fade" id="productModal<?= $p['id'] ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body p-4">
              <div class="row">
                <div class="col-md-5 mb-3">
                  <img src="<?= $p['image'] ?: 'assets/products/default.jpg' ?>" class="img-fluid modal-img" alt="">
                </div>
                <div class="col-md-7">
                  <h4 class="fw-bold"><?= htmlspecialchars($p['name']) ?></h4>
                  <p class="text-muted"><?= nl2br(htmlspecialchars($p['description'])) ?></p>
                  <p><span class="badge bg-secondary"><?= $p['category'] ?></span></p>
                  <p class="text-primary fs-5 fw-bold">৳<?= number_format($p['price'], 2) ?></p>

                  <?php if ($p['stock'] > 0): ?>
                    <form method="POST" action="add_to_cart.php" onsubmit="showToast()" class="d-flex gap-2">
                      <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                      <input type="number" name="quantity" value="1" min="1" max="<?= $p['stock'] ?>" class="form-control form-control-sm" style="width: 80px;">
                      <button type="submit" class="btn btn-success">
                        <i class="bi bi-cart-plus"></i> Add to Cart
                      </button>
                    </form>
                  <?php else: ?>
                    <button class="btn btn-secondary mt-2" disabled>Out of Stock</button>
                  <?php endif; ?>
                </div>
              </div>
            </div>
            <div class="modal-footer border-0">
              <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<!-- 🔧 JavaScript -->
<script>
const toast = new bootstrap.Toast(document.getElementById('cartToast'));
function showToast() {
  setTimeout(() => toast.show(), 300);
}
document.getElementById('searchInput').addEventListener('input', function () {
  const val = this.value.toLowerCase();
  document.querySelectorAll('.product-card').forEach(card => {
    const name = card.dataset.name.toLowerCase();
    card.style.display = name.includes(val) ? '' : 'none';
  });
});
document.getElementById('categoryFilter').addEventListener('change', function () {
  const category = this.value.toLowerCase();
  document.querySelectorAll('.product-card').forEach(card => {
    const cat = card.dataset.category.toLowerCase();
    card.style.display = !category || cat === category ? '' : 'none';
  });
});
</script>

<?php include "../includes/layout_footer.php"; ?>
