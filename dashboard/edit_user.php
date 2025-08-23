<?php
require_once "../includes/auth.php";
require_once "../includes/db.php";
require_role("admin");
include "../includes/layout.php";

$id = (int)($_GET['id'] ?? 0);
if ($id === 0) {
    header("Location: manage_users.php");
    exit;
}

$title = "Edit User";
include "../includes/layout.php";

$error = "";
$success = "";

// Fetch user info
// Email column is commented out here
$user = $conn->query("SELECT id, username, /* email, */ role FROM users WHERE id = $id")->fetch_assoc();
if (!$user) {
    echo "<div class='alert alert-danger my-4'>User not found.</div>";
    include "../includes/layout_footer.php";
    exit;
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string(trim($_POST['username']));
    // $email = $conn->real_escape_string(trim($_POST['email']));
    $role = $_POST['role'];

    // Note: email check removed here as well
    if ($username === "" /* || $email === "" */ || !in_array($role, ['admin', 'delivery', 'customer'])) {
        $error = "Please fill all fields correctly.";
    } else {
        // Removed email from query and fixed invalid comment inside query string
        $update = $conn->query("UPDATE users SET username='$username', role='$role' WHERE id=$id");
        if ($update) {
            $success = "User updated successfully.";
            // Refresh user info, email still commented out
            $user = $conn->query("SELECT id, username, /* email, */ role FROM users WHERE id = $id")->fetch_assoc();
        } else {
            $error = "Failed to update user.";
        }
    }
}
?>

<div class="container my-5" style="max-width: 540px;">
    <h1 class="mb-4 text-primary fw-bold">
        <i class="bi bi-person-badge-fill me-2"></i>Edit User: <?= htmlspecialchars($user['username']) ?>
    </h1>
    <a href="manage_users.php" class="btn btn-outline-secondary btn-sm mb-4">
        <i class="bi bi-arrow-left me-1"></i>Back to Users
    </a>

    <?php if ($error): ?>
        <div class="alert alert-danger shadow-sm" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success shadow-sm" role="alert"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="post" novalidate class="border rounded p-4 shadow-sm bg-light">
        <div class="mb-4">
            <label for="username" class="form-label fw-semibold text-secondary">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                value="<?= htmlspecialchars($user['username']) ?>"
                class="form-control form-control-lg border-primary"
                required
                autofocus
                autocomplete="off"
            >
        </div>

        <div class="mb-4">
            <!--
            <label for="email" class="form-label fw-semibold text-secondary">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= htmlspecialchars($user['email']) ?>"
                class="form-control form-control-lg border-primary"
                required
                autocomplete="email"
            >
            -->
        </div>

        <div class="mb-4">
            <label for="role" class="form-label fw-semibold text-secondary">Role</label>
            <select id="role" name="role" class="form-select form-select-lg border-primary" required>
                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="delivery" <?= $user['role'] === 'delivery' ? 'selected' : '' ?>>Delivery</option>
                <option value="customer" <?= $user['role'] === 'customer' ? 'selected' : '' ?>>Customer</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm">
            <i class="bi bi-check-circle-fill me-2"></i>Save Changes
        </button>
    </form>
</div>

    <footer>
        <div class="text-center pt-3 border-top border-secondary mt-4">
          <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </div>
    </footer>
