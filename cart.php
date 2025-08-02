<?php
session_start();
require_once "includes/db.php";

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart = $_SESSION['cart'];

// Handle quantity update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update']) && isset($_POST['product_id'])) {
        $pid = $_POST['product_id'];
        $qty = max(1, (int)$_POST['quantity']);
        $_SESSION['cart'][$pid] = $qty;
        header("Location: cart.php");
        exit;
    }

    if (isset($_POST['remove']) && isset($_POST['product_id'])) {
        $pid = $_POST['product_id'];
        unset($_SESSION['cart'][$pid]);
        header("Location: cart.php");
        exit;
    }
}

// Fetch products in cart
$productData = [];
$total = 0;

if (!empty($cart)) {
    $placeholders = implode(',', array_fill(0, count($cart), '?'));
    $stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($placeholders)");

    $stmt->execute(array_keys($cart));
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $pid = $row['id'];
        $qty = $cart[$pid];
        $subtotal = $row['price'] * $qty;
        $row['quantity'] = $qty;
        $row['subtotal'] = $subtotal;
        $total += $subtotal;
        $productData[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>🛒 Your Cart - Qureshi Shop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; padding-top: 60px; }
        .cart-sidebar {
            max-width: 800px;
            margin: 0 auto;
        }
        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 0.5rem;
        }
        .cart-item {
            background: #fff;
            border-radius: 0.75rem;
            padding: 1rem;
            margin-bottom: 1rem;
            box-shadow: 0 .25rem .5rem rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

<div class="container cart-sidebar">
    <h2 class="mb-4">🛒 Your Cart</h2>

    <?php if (!empty($productData)): ?>
        <?php foreach ($productData as $product): ?>
            <div class="cart-item d-flex">
                <img src="<?= htmlspecialchars($product['image'] ?? '/assets/img/placeholder.png') ?>" class="product-img me-3" alt="<?= htmlspecialchars($product['name']) ?>">
                <div class="flex-grow-1">
                    <h5><?= htmlspecialchars($product['name']) ?></h5>
                    <p class="text-muted"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                    <form method="POST" class="d-flex align-items-center mt-2">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <input type="number" name="quantity" value="<?= $product['quantity'] ?>" min="1" class="form-control form-control-sm me-2" style="width:80px;">
                        <button type="submit" name="update" class="btn btn-sm btn-outline-primary me-2"><i class="bi bi-arrow-repeat"></i></button>
                        <button type="submit" name="remove" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                    <div class="mt-2"><strong>৳<?= number_format($product['subtotal'], 2) ?></strong></div>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="text-end mt-4">
            <h4>Total: ৳<?= number_format($total, 2) ?></h4>
            <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="login.php?redirect=checkout.php" class="btn btn-primary">Login to Checkout</a>
        <?php else: ?>
            <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
        <?php endif; ?>

        </div>

    <?php else: ?>
        <p class="text-muted">Your cart is empty. <a href="browse.php">Browse products</a></p>
    <?php endif; ?>
</div>

</body>
</html>
