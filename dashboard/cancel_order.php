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

// Check if the order belongs to the user and is pending
$stmt = $conn->prepare("SELECT status FROM orders WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();
$stmt->close();

if (!$order || $order['status'] !== 'pending') {
    $_SESSION['error_msg'] = "Cannot cancel this order.";
    header("Location: my_orders.php");
    exit;
}

// Begin transaction
$conn->begin_transaction();
try {
    // Restore stock for each item
    $items_stmt = $conn->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
    $items_stmt->bind_param("i", $order_id);
    $items_stmt->execute();
    $items_result = $items_stmt->get_result();

    $update_stock_stmt = $conn->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");

    while ($item = $items_result->fetch_assoc()) {
        $update_stock_stmt->bind_param("ii", $item['quantity'], $item['product_id']);
        $update_stock_stmt->execute();
    }

    // Update order status to cancelled
    $update_order_stmt = $conn->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ?");
    $update_order_stmt->bind_param("i", $order_id);
    $update_order_stmt->execute();

    $conn->commit();

    $_SESSION['success_msg'] = "Order cancelled successfully.";
    header("Location: my_orders.php");
    exit;

} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['error_msg'] = "Failed to cancel order: " . $e->getMessage();
    header("Location: my_orders.php");
    exit;
}
