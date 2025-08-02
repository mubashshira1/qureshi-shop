<?php
require_once "../includes/auth.php";
require_role("admin");
require_once "../includes/db.php";

$message = "";

if (!isset($_GET['id'])) {
    die("⚠️ No delivery person ID specified.");
}

$id = intval($_GET['id']);

// Fetch existing user info
$stmt = $conn->prepare("SELECT username FROM users WHERE id = ? AND role = 'delivery'");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("❌ Delivery person not found.");
}

$delivery = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password']; // optional

    if (empty($username)) {
        $message = "⚠️ Username cannot be empty.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
        $stmt->bind_param("si", $username, $id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "⚠️ Username already taken by another user.";
        } else {
            if (!empty($password)) {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET username = ?, password = ? WHERE id = ?");
                $stmt->bind_param("ssi", $username, $hashed, $id);
            } else {
                $stmt = $conn->prepare("UPDATE users SET username = ? WHERE id = ?");
                $stmt->bind_param("si", $username, $id);
            }

            if ($stmt->execute()) {
                $message = "✅ Delivery person updated successfully.";
                $delivery['username'] = $username;
            } else {
                $message = "❌ Failed to update.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Edit Delivery Person - Qureshi Shop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">✏️ Edit Delivery Person</h2>
        <div>
            <a href="delivery_list.php" class="btn btn-outline-secondary btn-sm me-2">← Delivery List</a>
            <a href="admin.php" class="btn btn-outline-secondary btn-sm me-2">Admin Panel</a>
            <a href="../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo str_starts_with($message, '✅') ? 'success' : 'warning'; ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input 
                        type="text" 
                        name="username" 
                        id="username" 
                        class="form-control" 
                        required 
                        value="<?= htmlspecialchars($delivery['username']) ?>"
                    >
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password (leave blank to keep current)</label>
                    <input 
                        type="password" 
                        name="password" 
                        id="password" 
                        class="form-control"
                    >
                </div>

                <button type="submit" class="btn btn-primary">💾 Save Changes</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
