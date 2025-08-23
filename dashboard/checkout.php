<?php
require_once "../includes/auth.php";
require_role("customer");
require_once "../includes/db.php";

$user_id = $_SESSION['user_id'];

// Fetch active cart
$cart_res = $conn->query("SELECT id FROM carts WHERE user_id = $user_id AND status = 'active' LIMIT 1");
if ($cart_res->num_rows === 0) {
    header("Location: cart.php");
    exit;
}
$cart = $cart_res->fetch_assoc();
$cart_id = $cart['id'];

// Fetch cart items
$cart_items_sql = "
SELECT ci.id AS cart_item_id, p.id AS product_id, p.name, p.price, ci.quantity, p.stock
FROM cart_items ci
JOIN products p ON ci.product_id = p.id
WHERE ci.cart_id = $cart_id
";
$cart_items_res = $conn->query($cart_items_sql);

if ($cart_items_res->num_rows === 0) {
    header("Location: cart.php");
    exit;
}

$error_msg = "";

// Safe POST values
$name         = trim($_POST['name'] ?? '');
$phone        = trim($_POST['phone'] ?? '');
$address      = trim($_POST['address'] ?? '');
$city         = trim($_POST['city'] ?? '');
$postal_code  = trim($_POST['postal_code'] ?? '');
$payment_method = $_POST['payment_method'] ?? 'cod';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$name || !$phone || !$address || !$city || !$postal_code) {
        $error_msg = "All fields are required.";
    } else {
        $conn->begin_transaction();
        try {
            // Insert order with customer delivery info
            $stmt = $conn->prepare("
                INSERT INTO orders 
                (user_id, name, phone, address, city, postal_code, payment_method, order_time, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), 'pending')
            ");
            $stmt->bind_param("issssss", $user_id, $name, $phone, $address, $city, $postal_code, $payment_method);
            $stmt->execute();
            $order_id = $stmt->insert_id;

            // Insert order items and update stock
            $cart_items_res->data_seek(0); // reset result pointer
            $order_item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $update_stock_stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");

            while ($item = $cart_items_res->fetch_assoc()) {
                if ($item['stock'] < $item['quantity']) {
                    throw new Exception("Insufficient stock for product: " . $item['name']);
                }
                $order_item_stmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
                $order_item_stmt->execute();

                $update_stock_stmt->bind_param("iii", $item['quantity'], $item['product_id'], $item['quantity']);
                $update_stock_stmt->execute();
            }

            // Mark cart as completed
            $conn->query("UPDATE carts SET status = 'completed' WHERE id = $cart_id");

            $conn->commit();
            header("Location: my_orders.php?success=1");
            exit;

        } catch (Exception $e) {
            $conn->rollback();
            $error_msg = $e->getMessage();
        }
    }
}

include "../includes/layout.php";
?>

<div class="container my-5">
    <h2 class="mb-4">Checkout</h2>

    <?php if ($error_msg): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error_msg) ?></div>
    <?php endif; ?>

    <div class="row">
        <!-- Customer Details Form -->
        <div class="col-md-6 mb-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($name) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" required value="<?= htmlspecialchars($phone) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" required><?= htmlspecialchars($address) ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">City</label>
                    <input type="text" name="city" class="form-control" required value="<?= htmlspecialchars($city) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Postal Code</label>
                    <input type="text" name="postal_code" class="form-control" required value="<?= htmlspecialchars($postal_code) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" class="form-select">
                        <option value="cod" <?= $payment_method === 'cod' ? 'selected' : '' ?>>Cash on Delivery</option>
                        <option value="card" <?= $payment_method === 'card' ? 'selected' : '' ?>>Card (Not implemented)</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-success">Place Order</button>
                <a href="cart.php" class="btn btn-outline-secondary ms-2">Back to Cart</a>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="col-md-6">
            <h4>Order Summary</h4>
            <ul class="list-group mb-3">
                <?php
                $total = 0;
                $cart_items_res->data_seek(0); // reset result pointer
                while ($item = $cart_items_res->fetch_assoc()):
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?= htmlspecialchars($item['name']) ?> x <?= $item['quantity'] ?>
                        <span>৳<?= number_format($subtotal, 2) ?></span>
                    </li>
                <?php endwhile; ?>
                <li class="list-group-item d-flex justify-content-between fw-bold">
                    Total
                    <span>৳<?= number_format($total, 2) ?></span>
                </li>
            </ul>
        </div>
    </div>
</div>

<footer class="text-center mt-5 py-3 border-top">
    &copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.
</footer>
