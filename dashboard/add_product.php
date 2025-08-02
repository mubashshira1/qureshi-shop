<?php
require_once "../includes/auth.php";
require_role("admin");

require_once "../includes/db.php";

// Handle form submission
$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $description = trim($_POST["description"]);
    $price = $_POST["price"];
    $category = trim($_POST["category"]);
    $stock = intval($_POST["stock"]);

    if ($name && $price) {
        $stmt = $conn->prepare("INSERT INTO products (name, category, price, description, stock) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdsi", $name, $category, $price, $description, $stock);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>✅ Product added successfully! <a href='admin.php' class='alert-link'>Go back to dashboard</a></div>";
        } else {
            $message = "<div class='alert alert-danger'>❌ Error adding product.</div>";
        }

        $stmt->close();
    } else {
        $message = "<div class='alert alert-warning'>❗ Product name and price are required.</div>";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add Product - Qureshi Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>🛒 Add New Product</h2>
      <a href="admin.php" class="btn btn-outline-secondary">← Back to Dashboard</a>
    </div>

    <?= $message ?>

    <form method="POST" class="card shadow-sm p-4">
      <div class="mb-3">
        <label class="form-label">Product Name</label>
        <input type="text" name="name" class="form-control" required />
      </div>

      <div class="mb-3">
        <label class="form-label">Stock Quantity</label>
        <input type="number" name="stock" class="form-control" min="0" required />
      </div>

      <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="4"></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Price (৳)</label>
        <input type="number" name="price" class="form-control" step="0.01" required />
      </div>

      <div class="mb-3">
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control" />
      </div>

      <button type="submit" class="btn btn-success">➕ Add Product</button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
