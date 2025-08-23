<?php
require_once "../includes/auth.php";
require_role("delivery");
require_once "../includes/db.php";

$user_id = $_SESSION['user_id'];
$title = "Edit Profile";
include "../includes/layout.php";

$message = "";
$error = "";

// Fetch current user info
$stmt = $conn->prepare("SELECT username, email, phone FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username         = trim($_POST['username']);
    $email            = trim($_POST['email']);
    $phone            = trim($_POST['phone']);
    $password         = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Basic validation
    if (empty($username) || empty($email)) {
        $error = "Username and email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($password && $password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif ($password && strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        if ($password) {
            // Update with password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare(
                "UPDATE users SET username = ?, email = ?, phone = ?, password = ? WHERE id = ?"
            );
            $stmt->bind_param("ssssi", $username, $email, $phone, $hashed_password, $user_id);
        } else {
            // Update without password
            $stmt = $conn->prepare(
                "UPDATE users SET username = ?, email = ?, phone = ? WHERE id = ?"
            );
            $stmt->bind_param("sssi", $username, $email, $phone, $user_id);
        }

        if ($stmt->execute()) {
            $message = "Profile updated successfully.";

            // Refresh user data after update
            $stmt->close();
            $stmt = $conn->prepare("SELECT username, email, phone FROM users WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();
        } else {
            $error = "Failed to update profile.";
        }
    }
}

// Alert box helper function
function alert_box($type, $message) {
    if (!$message) return '';
    $classes = [
        'success' => 'alert-success bg-success bg-opacity-10 text-success border border-success',
        'danger'  => 'alert-danger bg-danger bg-opacity-10 text-danger border border-danger'
    ];
    $class = $classes[$type] ?? 'alert-info';
    return "<div class='alert alert-dismissible fade show {$class}' role='alert'>"
           . htmlspecialchars($message) .
           "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
}
?>
<br>
<div class="text-center mb-4">
    <a href="delivery.php" class="btn btn-outline-secondary">
        ← Back to Dashboard
    </a>
</div>

<main class="container my-5" style="max-width: 600px;">
    <div class="card shadow-sm bg-white text-dark border-secondary">
        <div class="card-header bg-light text-dark fw-bold border-bottom border-secondary">
            Edit Profile
        </div>

        <div class="card-body p-4">

            <?= alert_box('success', $message) ?>
            <?= alert_box('danger', $error) ?>

            <form method="POST" novalidate>
                <!-- If you add CSRF protection, include token here -->
                <!-- <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>"> -->

                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold">
                        Username <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control form-control-lg bg-white text-dark border-secondary"
                        required
                        minlength="3"
                        maxlength="50"
                        value="<?= htmlspecialchars($user['username']) ?>"
                        placeholder="Enter your username"
                        autocomplete="username"
                    >
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">
                        Email <span class="text-danger">*</span>
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control form-control-lg bg-white text-dark border-secondary"
                        required
                        value="<?= htmlspecialchars($user['email']) ?>"
                        placeholder="name@example.com"
                        autocomplete="email"
                    >
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label fw-semibold">Phone</label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        class="form-control form-control-lg bg-white text-dark border-secondary"
                        value="<?= htmlspecialchars($user['phone']) ?>"
                        placeholder="+1 234 567 890"
                        autocomplete="tel"
                    >
                </div>

                <hr class="border-secondary">

                <p class="text-muted fst-italic small mb-3">
                    Leave password fields empty if you don't want to change your password.
                </p>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">New Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control form-control-lg bg-white text-dark border-secondary"
                        autocomplete="new-password"
                        placeholder="Enter new password"
                        minlength="6"
                    >
                </div>

                <div class="mb-3">
                    <label for="confirm_password" class="form-label fw-semibold">Confirm New Password</label>
                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        class="form-control form-control-lg bg-white text-dark border-secondary"
                        autocomplete="new-password"
                        placeholder="Confirm new password"
                        minlength="6"
                    >
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-secondary btn-lg fw-semibold text-dark">
                        Save Changes
                    </button>
                </div>
            </form>

        </div>
    </div>
</main>
    <footer>
        <div class="text-center pt-3 border-top border-secondary mt-4">
          <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
        </div>
    </footer>