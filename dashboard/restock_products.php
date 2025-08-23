<?php
require_once "../includes/auth.php";
require_role("admin");
require_once "../includes/db.php";
include "../includes/layout.php";

$new_stock = 100;

$stmt = $conn->prepare("UPDATE products SET stock = ?");
$stmt->bind_param("i", $new_stock);

$message = "";
$message_class = "";

if ($stmt->execute()) {
    $message = "✅ All products restocked to $new_stock units each.";
    $message_class = "alert-success";
} else {
    $message = "❌ Failed to restock products.";
    $message_class = "alert-danger";
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Restock Products - Qureshi Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
  <div class="container py-5" style="max-width: 600px;">
    <div class="alert <?= $message_class ?>" role="alert">
      <?= $message ?>
    </div>
    <a href="manage_products.php" class="btn btn-primary">← Back to Products</a>
  </div>
  <div>
    <footer>
        <div class="text-center pt-3 border-top border-secondary mt-4">
          <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </div>
    </footer>
    </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</div>
</body>
</html>
