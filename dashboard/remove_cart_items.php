<?php
require_once "../includes/auth.php";
require_role("customer");
require_once "../includes/db.php";
include "../includes/layout.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_item_id'])) {
    $cart_item_id = (int)$_POST['cart_item_id'];
    $user_id = $_SESSION['user_id'];

    // Delete cart item only if it belongs to this user's active cart
    $query = "
        DELETE ci FROM cart_items ci
        JOIN carts c ON ci.cart_id = c.id
        WHERE ci.id = ? AND c.user_id = ? AND c.status = 'active'
    ";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $cart_item_id, $user_id);
    $stmt->execute();
}

header("Location: cart.php");
exit;
?>
<?php include "../includes/layout_footer.php"; ?>