<?php
require_once "../includes/auth.php";
require_role("delivery");
require_once "../includes/db.php";
include "../includes/layout.php";

// Only allow POST requests with a valid order ID
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['order_id'])) {
    $order_id = intval($_POST['order_id']);
    $delivery_person_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("
        UPDATE orders 
        SET status = 'Delivered' 
        WHERE id = ? AND delivery_person_id = ?
    ");
    $stmt->bind_param("ii", $order_id, $delivery_person_id);

    if ($stmt->execute()) {
        // Redirect back to delivery dashboard
        header("Location: delivery.php?msg=delivered");
        exit;
    } else {
        // On failure, display error
        $error = "❌ Failed to mark as delivered.";
    }
} else {
    $error = "⚠️ Invalid request.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delivery Action</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="alert alert-danger">
            <?= isset($error) ? htmlspecialchars($error) : "Unknown error occurred." ?>
        </div>
        <a href="delivery.php" class="btn btn-secondary">← Back to Delivery Dashboard</a>
    </div>
</body>
</html>

<?php include "../includes/layout_footer.php"; ?>