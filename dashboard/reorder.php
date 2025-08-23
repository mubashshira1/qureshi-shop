<?php
require_once "../includes/auth.php";
require_role("customer");
require_once "../includes/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: my_orders.php");
    exit;
}

$order_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// Get previous order and items
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$order_result = $stmt->get_result();
$order = $order_result->fetch_assoc();
$stmt->close();

if (!$order) {
    $_SESSION['error_msg'] = "Order not found.";
    header("Location: my_orders.php");
    exit;
}

// Create new cart for the user if not exists
$cart_res = $conn->query("SELECT id FROM carts WHERE user_id = $user_id AND status='active' LIMIT 1");
if ($cart_res->num_rows === 0) {
    $conn->query("INSERT INTO carts (user_id, status) VALUES ($user_id, 'active')");
    $cart_id = $conn->insert_id;
} else {
    $cart_id = $cart_res->fetch_assoc()['id'];
}

// Get order items
$items_stmt = $conn->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();
$items_result = $items_stmt->get_result();

// Add each item to cart, check stock
while ($item = $items_result->fetch_assoc()) {
    $product_id = $item['product_id'];
    $quantity = $item['quantity'];

    // Check stock
    $stock_res = $conn->query("SELECT stock FROM products WHERE id = $product_id");
    $stock = $stock_res->fetch_assoc()['stock'];
    if ($stock < $quantity) {
        continue; // Skip if not enough stock
    }

    // Insert or update cart_items
    $check_cart_item = $conn->query("SELECT quantity FROM cart_items WHERE cart_id=$cart_id AND product_id=$product_id");
    if ($check_cart_item->num_rows > 0) {
        $existing_qty = $check_cart_item->fetch_assoc()['quantity'];
        $new_qty = $existing_qty + $quantity;
        $conn->query("UPDATE cart_items SET quantity=$new_qty WHERE cart_id=$cart_id AND product_id=$product_id");
    } else {
        $conn->query("INSERT INTO cart_items (cart_id, product_id, quantity) VALUES ($cart_id, $product_id, $quantity)");
    }
}

$_SESSION['success_msg'] = "Items added to your cart from previous order.";
header("Location: cart.php");
exit;
