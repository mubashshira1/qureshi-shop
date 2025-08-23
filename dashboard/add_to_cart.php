<?php
require_once "../includes/auth.php";
require_role("customer");
require_once "../includes/db.php";
include "../includes/layout.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['quantity'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = (int)$_POST['product_id'];
    $quantity = max(1, (int)$_POST['quantity']);

    // Validate inputs
    if ($product_id <= 0 || $quantity <= 0) {
        header("Location: customer.php?error=invalid_input");
        exit;
    }

    // Begin transaction for consistency
    $conn->begin_transaction();

    try {
        // Check stock availability
        $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $res = $stmt->get_result();
        $product = $res->fetch_assoc();

        if (!$product) {
            throw new Exception("Product not found.");
        }

        if ($product['stock'] < $quantity) {
            throw new Exception("Not enough stock available.");
        }

        // Find or create active cart for user
        $stmt = $conn->prepare("SELECT id FROM carts WHERE user_id = ? AND status = 'active' LIMIT 1");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $cart_res = $stmt->get_result();

        if ($cart_res->num_rows > 0) {
            $cart = $cart_res->fetch_assoc();
            $cart_id = $cart['id'];
        } else {
            $stmt = $conn->prepare("INSERT INTO carts (user_id) VALUES (?)");
            $stmt->bind_param("i", $user_id);
            if (!$stmt->execute()) {
                throw new Exception("Could not create cart.");
            }
            $cart_id = $stmt->insert_id;
        }

        // Check if product already in cart
        $stmt = $conn->prepare("SELECT id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $cart_id, $product_id);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {
            // Update quantity
            $item = $res->fetch_assoc();
            $new_qty = $item['quantity'] + $quantity;

            // Enforce max stock limit
            if ($new_qty > $product['stock']) {
                $new_qty = $product['stock'];
            }

            $update = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
            $update->bind_param("ii", $new_qty, $item['id']);
            if (!$update->execute()) {
                throw new Exception("Failed to update cart item.");
            }
        } else {
            // Insert new cart item
            $insert = $conn->prepare("INSERT INTO cart_items (cart_id, product_id, quantity) VALUES (?, ?, ?)");
            $insert->bind_param("iii", $cart_id, $product_id, $quantity);
            if (!$insert->execute()) {
                throw new Exception("Failed to add product to cart.");
            }
        }

        // Commit transaction if all went well
        $conn->commit();

        header("Location: customer.php?cart=added");
        exit;

    } catch (Exception $e) {
        // Rollback on error
        $conn->rollback();

        // Redirect back with error message (could also log the error)
        $error_message = urlencode($e->getMessage());
        header("Location: customer.php?error={$error_message}");
        exit;
    }
} else {
    // Invalid access or missing POST data
    header("Location: customer.php");
    exit;
}
?>
    <footer>
        <div class="text-center pt-3 border-top border-secondary mt-4">
          <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </div>
    </footer>
