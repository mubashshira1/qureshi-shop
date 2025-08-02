<?php
require_once "../includes/auth.php";
require_role("customer");
require_once "../includes/db.php";

$title = "Customer Dashboard - Qureshi Shop";

// Fetch all products
$result = $conn->query("SELECT * FROM products");

include "../includes/layout.php";  // Include the common header + navbar
?>

<h2 class="mb-4">👋 Welcome, <?= htmlspecialchars($_SESSION["username"]) ?>!</h2>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>🛍️ Available Products</h4>
    <a href="my_orders.php" class="btn btn-outline-primary">📦 My Orders</a>
</div>

<?php if ($result->num_rows > 0): ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php while ($product = $result->fetch_assoc()): ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                        <p class="card-text">
                            <?= nl2br(htmlspecialchars($product['description'])) ?><br>
                            <strong>৳<?= number_format($product['price'], 2) ?></strong><br>
                            <em class="text-muted">Category: <?= htmlspecialchars($product['category']) ?></em><br>
                            <span class="badge bg-<?= $product['stock'] > 0 ? 'success' : 'danger' ?>">
                                <?= $product['stock'] > 0 ? 'In Stock: ' . $product['stock'] : 'Out of Stock' ?>
                            </span>
                        </p>
                    </div>
                    <div class="card-footer bg-transparent border-top-0">
                        <?php if ($product['stock'] > 0): ?>
                            <form method="POST" action="place_order.php">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-primary w-100">🛒 Order</button>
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
    <div class="alert alert-info mt-4">No products available at the moment.</div>
<?php endif; ?>

<?php include "../includes/layout_footer.php"; ?>
