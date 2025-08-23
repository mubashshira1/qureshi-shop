<?php
require_once "../includes/auth.php";
require_role("admin");
require_once "../includes/db.php";
include "../includes/layout.php";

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
            $message = "<div class='alert alert-success shadow-sm'>✅ Product added successfully! <a href='admin.php' class='alert-link'>Go back to dashboard</a></div>";
        } else {
            $message = "<div class='alert alert-danger shadow-sm'>❌ Error adding product.</div>";
        }
        $stmt->close();
    } else {
        $message = "<div class='alert alert-warning shadow-sm'>❗ Product name and price are required.</div>";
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
  <style>
      body {
          background: #f4f6f9;
          font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      }
      .container {
          max-width: 850px;
      }
      .form-card {
          border-radius: 0.75rem;
          background: #fff;
          border: none;
      }
      .form-label {
          font-weight: 500;
      }
      h2 {
          font-weight: 600;
      }
      .section-title {
          font-size: 1.1rem;
          font-weight: 600;
          color: #495057;
          border-bottom: 2px solid #e9ecef;
          padding-bottom: 0.3rem;
          margin-bottom: 1rem;
      }
      .btn-success {
          border-radius: 0.5rem;
          padding: 0.6rem 1.5rem;
          font-weight: 500;
      }
      input:focus, textarea:focus {
          border-color: #198754;
          box-shadow: 0 0 0 0.2rem rgba(25,135,84,0.25);
      }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>🛒 Add New Product</h2>
      <a href="admin.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">← Back to Dashboard</a>
    </div>

    <?= $message ?>

    <form method="POST" class="card shadow form-card p-4">
      <div class="section-title">📦 Basic Details</div>
      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <label class="form-label">Product Name</label>
          <input type="text" name="name" class="form-control" placeholder="e.g., Organic Honey" required />
        </div>
        <div class="col-md-6">
          <label class="form-label">Category</label>
          <input type="text" name="category" class="form-control" placeholder="e.g., Grocery" />
        </div>
      </div>

      <div class="section-title">📊 Inventory & Pricing</div>
      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <label class="form-label">Stock Quantity</label>
          <input type="number" name="stock" class="form-control" min="0" required />
        </div>
        <div class="col-md-6">
          <label class="form-label">Price (৳)</label>
          <input type="number" name="price" class="form-control" step="0.01" required />
        </div>
      </div>

      <div class="section-title">📝 Description</div>
      <div class="mb-4">
        <textarea name="description" class="form-control" rows="4" placeholder="Enter a short product description..."></textarea>
      </div>

      <div class="text-end">
        <button type="submit" class="btn btn-success">➕ Add Product</button>
      </div>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
    <footer>
        <div class="text-center pt-3 border-top border-secondary mt-4">
          <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </div>
    </footer>