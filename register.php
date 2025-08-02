<?php
require_once "includes/db.php"; // Connect to DB

$message = "";
$message_type = ""; // success or danger
$redirect = $_GET['redirect'] ?? $_POST['redirect'] ?? 'dashboard/customer.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $role = $_POST["role"];

    if ($role === "admin") {
        $message = "Admin registration is disabled.";
        $message_type = "danger";
    } elseif (empty($username) || empty($password) || empty($role)) {
        $message = "All fields are required!";
        $message_type = "danger";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Username already taken!";
            $message_type = "danger";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hashed_password, $role);

            if ($stmt->execute()) {
                $message = "Registration successful! <a href='login.php' class='alert-link'>Login now</a>.";
                $message_type = "success";
            } else {
                $message = "Something went wrong.";
                $message_type = "danger";
            }
        }

        $check->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Register - Qureshi Shop</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f8f9fa;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .register-container {
      background: white;
      padding: 2.5rem 2rem;
      border-radius: 0.5rem;
      box-shadow: 0 0.75rem 1.5rem rgba(0,0,0,0.1);
      width: 100%;
      max-width: 450px;
    }
  </style>
</head>
<body>

  <div class="register-container">
    <h2 class="mb-4 text-center">User Registration</h2>

    <?php if ($message): ?>
      <div class="alert alert-<?= $message_type ?>" role="alert">
        <?= $message ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input
          type="text"
          id="username"
          name="username"
          class="form-control"
          required
          value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
          autofocus
        />
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input
          type="password"
          id="password"
          name="password"
          class="form-control"
          required
        />
      </div>
      <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">


      <div class="mb-4">
        <label for="role" class="form-label">Role</label>
        <select id="role" name="role" class="form-select" required>
          <option value="customer" <?= (isset($_POST['role']) && $_POST['role'] === 'customer') ? 'selected' : '' ?>>Customer</option>
          <option value="delivery" <?= (isset($_POST['role']) && $_POST['role'] === 'delivery') ? 'selected' : '' ?>>Delivery Person</option>
        </select>
      </div>

      <button type="submit" class="btn btn-primary w-100">Register</button>
    </form>
  </div>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
