<?php
require_once "../includes/auth.php";
require_role("admin"); // 🚫 Only admin can access
require_once "../includes/db.php";
include "../includes/layout.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $role = "delivery";

    if (empty($username) || empty($password)) {
        $message = "⚠️ All fields are required.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "⚠️ Username already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hashed, $role);
            if ($stmt->execute()) {
                $message = "✅ Delivery person registered successfully!";
            } else {
                $message = "❌ Registration failed.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Delivery Person - Qureshi Shop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e0f7fa, #f1f8e9);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        }
        .card-header {
            background: linear-gradient(90deg, #26a69a, #2bbbad);
            color: white;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            font-size: 1.1rem;
        }
        .page-title {
            font-weight: 700;
            color: #00796b;
        }
        .btn-primary {
            background-color: #26a69a;
            border: none;
        }
        .btn-primary:hover {
            background-color: #2bbbad;
        }
        .alert-success {
            background-color: #e0f2f1;
            color: #004d40;
            border: 1px solid #004d40;
        }
        .alert-warning {
            background-color: #fff3e0;
            color: #e65100;
            border: 1px solid #e65100;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">👤 Register Delivery Person</h2>
        <div>
            <a href="admin.php" class="btn btn-outline-secondary btn-sm me-2">← Admin Panel</a>
            <a href="../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>

    <!-- Alert message -->
    <?php if ($message): ?>
        <div class="alert <?php echo str_starts_with($message, '✅') ? 'alert-success' : 'alert-warning'; ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <!-- Registration Card -->
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <strong>➕ New Delivery Person</strong>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <!-- Username -->
                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold">Username</label>
                            <input 
                                type="text" 
                                name="username" 
                                id="username" 
                                class="form-control" 
                                required 
                                placeholder="e.g. delivery.john"
                            >
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input 
                                type="password" 
                                name="password" 
                                id="password" 
                                class="form-control" 
                                required 
                                placeholder="Minimum 6 characters"
                            >
                        </div>

                        <!-- Submit -->
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary px-4">
                                ➕ Register Delivery Person
                            </button>
                        </div>
                    </form>
                </div>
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