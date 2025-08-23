<?php
require_once "../includes/auth.php";
require_role("customer");
require_once "../includes/db.php";
include "../includes/layout.php";

$user_id = $_SESSION['user_id'];

// Get active cart
$cart_res = $conn->query("SELECT id FROM carts WHERE user_id = $user_id AND status = 'active' LIMIT 1");
if ($cart_res->num_rows === 0) {
    header("Location: cart.php");
    exit;
}
$cart = $cart_res->fetch_assoc();
$cart_id = $cart['id'];

// Get cart items with stock check
$sql = "
SELECT ci.id AS cart_item_id, p.id AS product_id, p.name, p.price, ci.quantity, p.stock
FROM cart_items ci
JOIN products p ON ci.product_id = p.id
WHERE ci.cart_id = $cart_id
";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    // Cart empty, redirect back
    header("Location: cart.php");
    exit;
}

$conn->begin_transaction();

try {
    // Insert new order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, order_time, status) VALUES (?, NOW(), 'pending')");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Insert order items and update stock
    $order_item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $update_stock_stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");

    while ($item = $result->fetch_assoc()) {
        // Check stock again
        if ($item['stock'] < $item['quantity']) {
            throw new Exception("Insufficient stock for product: " . $item['name']);
        }

        // Insert order item
        $order_item_stmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
        $order_item_stmt->execute();

        // Update product stock
        $update_stock_stmt->bind_param("iii", $item['quantity'], $item['product_id'], $item['quantity']);
        $update_stock_stmt->execute();
    }

    // Mark cart as completed
    $conn->query("UPDATE carts SET status = 'completed' WHERE id = $cart_id");

    $conn->commit();

    // Redirect to orders page with success message
    header("Location: my_orders.php?success=1");
    exit;

} catch (Exception $e) {
    $conn->rollback();
    $error_msg = $e->getMessage();
}

?>

<?php include "../includes/layout.php"; ?>

<div class="container mt-4">
    <div class="alert alert-danger">
        Checkout failed: <?= htmlspecialchars($error_msg ?? 'Unknown error') ?>
    </div>
    <a href="cart.php" class="btn btn-primary">Back to Cart</a>
    <a href="customer.php" class="btn btn-outline-secondary">← Back to Dashboard</a>
</div>

    <footer>
        <div class="text-center pt-3 border-top border-secondary mt-4">
          <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </div>
    </footer>
