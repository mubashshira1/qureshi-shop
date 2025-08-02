<?php
require_once "../includes/auth.php";
require_role("admin");
require_once "../includes/db.php";

if (!isset($_GET['id'])) {
    die("Product ID missing.");
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) die("Product not found.");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $stock = intval($_POST['stock']);
    $price = floatval($_POST['price']);
    $description = $_POST['description'];

    $update = $conn->prepare("UPDATE products SET name = ?, category = ?, price = ?, description = ?, stock = ? WHERE id = ?");
    $update->bind_param("ssdsii", $name, $category, $price, $description, $stock, $id);
    $update->execute();

    header("Location: products.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Edit Product</title></head>
<body>
    <h2>✏️ Edit Product</h2>
    <form method="POST">
        <label>Name:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required><br><br>

        <label>Category:</label><br>
        <input type="text" name="category" value="<?= htmlspecialchars($product['category']) ?>" required><br><br>

        <label>Stock Quantity:</label><br>
        <input type="number" name="stock" value="<?= $product['stock'] ?>" min="0" required><br><br>

        <label>Price (৳):</label><br>
        <input type="number" name="price" step="0.01" value="<?= $product['price'] ?>" required><br><br>

        <label>Description:</label><br>
        <textarea name="description" required><?= htmlspecialchars($product['description']) ?></textarea><br><br>

        <button type="submit">💾 Save Changes</button>
    </form>
    <br>
    <a href="products.php">← Back to Products</a>
</body>
</html>

<?php
require_once "../includes/auth.php";
require_role("admin");
require_once "../includes/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["product_id"], $_POST["stock"])) {
    $product_id = intval($_POST["product_id"]);
    $new_stock = intval($_POST["stock"]);

    $stmt = $conn->prepare("UPDATE products SET stock = ? WHERE id = ?");
    $stmt->bind_param("ii", $new_stock, $product_id);

    if ($stmt->execute()) {
        $message = "✅ Stock updated successfully.";
    } else {
        $message = "❌ Failed to update stock.";
    }
    $stmt->close();
}

// Fetch all products
$result = $conn->query("SELECT id, name, stock FROM products ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Edit Product Stock - Admin Panel</title>
</head>
<body>
    <h1>Edit Product Stock</h1>
    <a href="admin.php">← Back to Admin Panel</a> | 
    <a href="../logout.php">Logout</a>

    <?php if (!empty($message)): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Current Stock</th>
                <th>Update Stock</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($product = $result->fetch_assoc()): ?>
                <tr>
                    <form method="POST" action="edit_product.php">
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td><?= $product['stock'] ?></td>
                        <td>
                            <input type="number" name="stock" value="<?= $product['stock'] ?>" min="0" required>
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        </td>
                        <td>
                            <button type="submit">Update Stock</button>
                        </td>
                    </form>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</body>
</html>
