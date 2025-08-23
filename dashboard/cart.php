<?php
require_once "../includes/auth.php";
require_role("customer");
require_once "../includes/db.php";
include "../includes/layout.php";

$user_id = $_SESSION['user_id'];

// Find active cart
$cart_res = $conn->query("SELECT id FROM carts WHERE user_id = $user_id AND status = 'active' LIMIT 1");

if ($cart_res->num_rows === 0) {
    // No cart yet
    $cart_id = null;
    $cart_items = [];
} else {
    $cart_id = $cart_res->fetch_assoc()['id'];

    // Fetch cart items
    $stmt = $conn->prepare("
        SELECT ci.product_id, ci.quantity, p.name, p.price, p.stock
        FROM cart_items ci
        JOIN products p ON ci.product_id = p.id
        WHERE ci.cart_id = ?
    ");
    $stmt->bind_param("i", $cart_id);
    $stmt->execute();
    $cart_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Cart - Qureshi Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
  <h2 class="mb-4">🛒 Your Shopping Cart</h2>

  <div><a href="customer.php" class="btn btn-outline-secondary">← Back to Dashboard</a></div> 
  <br>

  <?php if (empty($cart_items)): ?>
    <div class="alert alert-info">Your cart is empty. <a href="customer.php">Browse products</a></div>
  <?php else: ?>
    <table class="table table-bordered">
      <thead class="table-light">
        <tr>
          <th>Product</th>
          <th>Price (৳)</th>
          <th>Quantity</th>
          <th>Total</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php $grand_total = 0; ?>
        <?php foreach ($cart_items as $item): ?>
          <?php
            $sub_total = $item['price'] * $item['quantity'];
            $grand_total += $sub_total;
            $product_id = $item['product_id'];
          ?>
          <tr>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= number_format($item['price'], 2) ?></td>
            <td><?= $item['quantity'] ?></td>
            <td><?= number_format($sub_total, 2) ?></td>
            <td>
              <form action="update_cart.php" method="POST" class="d-inline">
                <button type="submit" name="action" value="decrease-<?= $product_id ?>" class="btn btn-sm btn-outline-warning">-</button>
              </form>
              <form action="update_cart.php" method="POST" class="d-inline">
                <button type="submit" name="action" value="increase-<?= $product_id ?>" class="btn btn-sm btn-outline-success">+</button>
              </form>
              <form action="update_cart.php" method="POST" class="d-inline">
                <button type="submit" name="action" value="remove-<?= $product_id ?>" class="btn btn-sm btn-outline-danger">Remove</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr class="fw-bold">
          <td colspan="3" class="text-end">Total:</td>
          <td colspan="2">৳<?= number_format($grand_total, 2) ?></td>
        </tr>
      </tfoot>
    </table>

    <div class="d-flex justify-content-between">
      <a href="customer.php" class="btn btn-secondary">⬅️ Continue Shopping</a>
      <form action="checkout.php" method="POST">
        <button type="submit" class="btn btn-success">✅ Checkout</button>
      </form>
    </div>
  <?php endif; ?>
</div>
</body>
</html>
<br>
 <footer>
        <div class="text-center pt-3 border-top border-secondary mt-4">
          <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </div>
    </footer>