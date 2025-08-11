<?php
require_once "../includes/auth.php";
require_role("delivery");
require_once "../includes/db.php";
include "../includes/layout.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["order_id"])) {
    $order_id = intval($_POST["order_id"]);
    $delivery_person_id = $_SESSION['user_id'];

    // Attempt to claim the order
    $stmt = $conn->prepare("
        UPDATE orders 
        SET delivery_person_id = ? 
        WHERE id = ? AND delivery_person_id IS NULL AND status = 'pending'
    ");
    $stmt->bind_param("ii", $delivery_person_id, $order_id);
    $stmt->execute();

    $success = $stmt->affected_rows > 0;
    $stmt->close();

    // Redirect back to delivery dashboard
    if ($success) {
        header("Location: delivery.php?claimed=1");
    } else {
        header("Location: delivery.php?claimed=0"); // Already claimed or not pending
    }
    exit;
} else {
    // Invalid direct access or bad POST
    header("Location: delivery.php?error=invalid_request");
    exit;
}
?>
<?php include "../includes/layout_footer.php"; ?>