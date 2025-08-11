<?php
require_once "../includes/auth.php";
require_role("customer");
require_once "../includes/db.php";

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action_parts = explode('-', $_POST['action']);
    $action = $action_parts[0]; // increase, decrease, remove
    $product_id = intval($action_parts[1]);

    // Find active cart for this user
    $stmt = $conn->prepare("SELECT id FROM carts WHERE user_id = ? AND status = 'active' LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $cart_res = $stmt->get_result();
    $stmt->close();

    if ($cart_res->num_rows === 0) {
        header("Location: view_cart.php");
        exit;
    }

    $cart_id = $cart_res->fetch_assoc()['id'];

    if ($action === 'increase') {
        $sql = "UPDATE cart_items SET quantity = quantity + 1 WHERE cart_id = ? AND product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $cart_id, $product_id);
        $stmt->execute();
        $stmt->close();
    } elseif ($action === 'decrease') {
        // Decrease only if quantity > 1
        $sql = "UPDATE cart_items SET quantity = quantity - 1 WHERE cart_id = ? AND product_id = ? AND quantity > 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $cart_id, $product_id);
        $stmt->execute();
        $stmt->close();
    } elseif ($action === 'remove') {
        $sql = "DELETE FROM cart_items WHERE cart_id = ? AND product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $cart_id, $product_id);
        $stmt->execute();
        $stmt->close();
    }
}

// Redirect back to the cart page
header("Location: cart.php");
exit;
?>
