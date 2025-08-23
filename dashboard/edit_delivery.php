<?php
require_once "../includes/auth.php";
require_role("admin");
require_once "../includes/db.php";
include "../includes/layout.php";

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
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            max-width: 500px;
            margin: auto;
            border-radius: 12px;
            border: none;
        }
        .page-header {
            border-bottom: 2px solid #e9ecef;
            padding-bottom: .75rem;
            margin-bottom: 2rem;
        }
        .btn-icon {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center page-header">
        <h2 class="mb-0">✏️ Edit Delivery Person</h2>
        <div>
            <a href="delivery_list.php" class="btn btn-outline-secondary btn-sm btn-icon me-2">← Delivery List</a>
            <a href="admin.php" class="btn btn-outline-secondary btn-sm btn-icon me-2">⚙️ Admin Panel</a>
            <a href="../logout.php" class="btn btn-outline-danger btn-sm btn-icon">🚪 Logout</a>
        </div>
    </div>

    <!-- Alert Message -->
    <?php if ($message): ?>
        <div class="alert alert-<?php echo str_starts_with($message, '✅') ? 'success' : (str_starts_with($message, '❌') ? 'danger' : 'warning'); ?> shadow-sm">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <!-- Edit Form -->
    <div class="card shadow-sm p-4">
        <form method="POST" action="">
            <div class="mb-3">
                <label for="username" class="form-label fw-semibold">Username</label>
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
                <label for="password" class="form-label fw-semibold">
                    Password <small class="text-muted">(leave blank to keep current)</small>
                </label>
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    class="form-control"
                    placeholder="Enter new password"
                >
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary btn-icon px-4">
                    💾 Save Changes
                </button>
            </div>
        </form>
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