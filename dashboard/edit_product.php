<?php
require_once "../includes/auth.php";
require_role("admin");
require_once "../includes/db.php";
include "../includes/layout.php";

if (!isset($_GET['id'])) {
    die("Product ID missing.");
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) die("Product not found.");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $stock = intval($_POST['stock']);
    $price = floatval($_POST['price']);
    $description = trim($_POST['description']);

    $update = $conn->prepare("UPDATE products SET name = ?, category = ?, price = ?, description = ?, stock = ? WHERE id = ?");
    $update->bind_param("ssdsii", $name, $category, $price, $description, $stock, $id);
    $update->execute();

    header("Location: manage_products.php?updated=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Edit Product - Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f8f9fa;
        }
        .form-wrapper {
            max-width: 750px;
            margin: auto;
        }
        h2 {
            font-weight: 700;
            color: #2f4f4f; /* Dark Slate */
        }
        .card {
            border-radius: 0.75rem;
            overflow: hidden;
        }
        .card-header {
            font-size: 1.05rem;
            background-color: #2f4f4f; /* Dark Greenish */
            color: white;
        }
        .section-title {
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            color: #6c757d;
            margin-top: 1rem;
            margin-bottom: 0.5rem;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 0.25rem;
        }
        .form-floating label {
            color: #6c757d;
        }
        .sticky-actions {
            position: sticky;
            bottom: 0;
            background: #fff;
            padding: 1rem;
            border-top: 1px solid #dee2e6;
            text-align: right;
        }
        .btn-success {
            background-color: #2f4f4f;
            border-color: #2f4f4f;
        }
        .btn-success:hover {
            background-color: #243b3b;
            border-color: #243b3b;
        }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="form-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>✏️ Edit Product</h2>
            <a href="manage_products.php" class="btn btn-outline-secondary btn-sm">← Back to Products</a>
        </div>

        <div class="card shadow-sm">
            <div class="card-header fw-semibold">
                Editing Product ID: <?= $product['id'] ?>
            </div>
            <div class="card-body">
                <form method="POST" class="row g-4">
                    
                    <!-- Basic Information -->
                    <div class="col-12 section-title">Basic Information</div>
                    <div class="col-md-6 form-floating">
                        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" class="form-control" id="name" placeholder="Product Name" required>
                        <label for="name">Product Name</label>
                    </div>
                    <div class="col-md-6 form-floating">
                        <input type="text" name="category" value="<?= htmlspecialchars($product['category']) ?>" class="form-control" id="category" placeholder="Category" required>
                        <label for="category">Category</label>
                    </div>

                    <!-- Stock & Pricing -->
                    <div class="col-12 section-title">Stock & Pricing</div>
                    <div class="col-md-4 form-floating">
                        <input type="number" name="stock" value="<?= $product['stock'] ?>" min="0" class="form-control" id="stock" placeholder="Stock" required>
                        <label for="stock">Stock Quantity</label>
                    </div>
                    <div class="col-md-4 form-floating">
                        <input type="number" name="price" step="0.01" value="<?= $product['price'] ?>" class="form-control" id="price" placeholder="Price" required>
                        <label for="price">Price (৳)</label>
                    </div>

                    <!-- Description -->
                    <div class="col-12 section-title">Description</div>
                    <div class="col-12">
                        <textarea name="description" class="form-control" rows="4" placeholder="Enter product details..." required><?= htmlspecialchars($product['description']) ?></textarea>
                    </div>

                    <!-- Sticky Actions -->
                    <div class="col-12 sticky-actions">
                        <button type="submit" class="btn btn-success me-2">💾 Save Changes</button>
                        <a href="manage_products.php" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
    <footer>
        <div class="text-center pt-3 border-top border-secondary mt-4">
          <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </div>
    </footer>
