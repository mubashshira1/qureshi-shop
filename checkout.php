<?php
session_start();
require_once "includes/db.php";
require_once "includes/auth.php";      // for require_role()
require_once "includes/session.php";   // for get_current_user()
require_role("customer");

$user = get_current_user();

// Redirect if cart is empty
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$cart = $_SESSION['cart'];

// Calculate total amount
$total = 0;
$product_ids = array_keys($cart);
$placeholders = implode(',', array_fill(0, count($product_ids), '?'));

$stmt = $conn->prepare("SELECT id, price, stock FROM products WHERE id IN ($placeholders)");
$stmt->bind_param(str_repeat('i', count($product_ids)), ...$product_ids);
$stmt->execute();
$result = $stmt->get_result();

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[$row['id']] = $row;
}
$stmt->close();

// Check stock availability & calculate total
foreach ($cart as $product_id => $qty) {
    if (!isset($products[$product_id]) || $products[$product_id]['stock'] < $qty) {
        $_SESSION['error'] = "Product ID $product_id is out of stock or has insufficient quantity.";
        header("Location: cart.php");
        exit;
    }
    $total += $products[$product_id]['price'] * $qty;
}

// Start transaction
$conn->begin_transaction();

try {
    // Insert into orders table
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount) VALUES (?, ?)");
    $stmt->bind_param("id", $user_id, $total);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $stmt->close();

    // Insert each item into order_items and update product stock
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $stockStmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

    foreach ($cart as $product_id => $qty) {
        $price = $products[$product_id]['price'];

        // Insert item
        $stmt->bind_param("iiid", $order_id, $product_id, $qty, $price);
        $stmt->execute();

        // Update stock
        $stockStmt->bind_param("ii", $qty, $product_id);
        $stockStmt->execute();
    }

    $stmt->close();
    $stockStmt->close();

    $conn->commit();

    unset($_SESSION['cart']);
    $_SESSION['success'] = "Order placed successfully!";
    header("Location: my_orders.php");
    exit;

} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['error'] = "Something went wrong. Please try again.";
    header("Location: cart.php");
    exit;
}
?>
