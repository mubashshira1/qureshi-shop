<?php
session_start();
require_once "../includes/auth.php";
require_role("customer");
require_once "../includes/db.php";

$user_id = $_SESSION['user_id'];

// Assuming cart is stored in session as:
// $_SESSION['cart'] = [
//    product_id => quantity,
//    ...
// ];
$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    // No items to order
    $_SESSION['error'] = "Your cart is empty.";
    header("Location: cart.php");
    exit;
}

// Begin transaction
$conn->begin_transaction();

try {
    // Calculate total amount
    $total_amount = 0.0;

    // Prepare statement to fetch product prices & validate products
    $product_ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    $types = str_repeat('i', count($product_ids));

    $sql = "SELECT id, price FROM products WHERE id IN ($placeholders) FOR UPDATE";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$product_ids);
    $stmt->execute();
    $result = $stmt->get_result();

    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[$row['id']] = $row['price'];
    }
    $stmt->close();

    // Validate all cart items exist
    foreach ($product_ids as $pid) {
        if (!isset($products[$pid])) {
            throw new Exception("Product ID $pid does not exist.");
        }
    }

    // Calculate total price
    foreach ($cart as $pid => $qty) {
        $total_amount += $products[$pid] * $qty;
    }

    // Insert order into orders table
    $status = "Processing";
    $order_time = date('Y-m-d H:i:s');

    $stmt = $conn->prepare("INSERT INTO orders (user_id, order_time, total_amount, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isds", $user_id, $order_time, $total_amount, $status);
    $stmt->execute();

    $order_id = $stmt->insert_id;
    $stmt->close();

    // Insert order items
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($cart as $pid => $qty) {
        $price = $products[$pid];
        $stmt->bind_param("iiid", $order_id, $pid, $qty, $price);
        $stmt->execute();
    }
    $stmt->close();

    // Commit transaction
    $conn->commit();

    // Clear cart
    unset($_SESSION['cart']);

    $_SESSION['success'] = "Your order has been placed successfully!";
    header("Location: my_orders.php");
    exit;

} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['error'] = "Failed to place order: " . $e->getMessage();
    header("Location: cart.php");
    exit;
}
