<?php
require_once "../includes/auth.php";
require_role("customer");
require_once "../includes/db.php";
include "../includes/layout.php";

// Validate product_id
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];
    $user_id = $_SESSION['user_id'];

    // Check if product exists and is in stock
    $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if ($product && $product['stock'] > 0) {
        // Insert into orders table
        $conn->begin_transaction();

        try {
            // 1. Insert order
            $insert = $conn->prepare("INSERT INTO orders (user_id, product_id, status, order_time) VALUES (?, ?, 'pending', NOW())");
            $insert->bind_param("ii", $user_id, $product_id);
            $insert->execute();

            // 2. Reduce stock
            $update = $conn->prepare("UPDATE products SET stock = stock - 1 WHERE id = ?");
            $update->bind_param("i", $product_id);
            $update->execute();

            $conn->commit();

            // ✅ Redirect to customer.php with success message
            header("Location: customer.php?success=1");
            exit;
        } catch (Exception $e) {
            $conn->rollback();
            die("Something went wrong: " . $e->getMessage());
        }

    } else {
        die("Invalid product or out of stock.");
    }

} else {
    header("Location: customer.php");
    exit;
}
?>
    <footer>
        <div class="text-center pt-3 border-top border-secondary mt-4">
          <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </div>
    </footer>