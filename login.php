<?php
session_start();
require_once "includes/db.php";

$error = "";
$redirect = $_GET['redirect'] ?? $_POST['redirect'] ?? 'customer.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE username = ?");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $username);

    if (!$stmt->execute()) {
        die("Execute failed: " . $stmt->error);
    }

    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];  
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == "admin") {
                header("Location: dashboard/admin.php");
            } elseif ($user['role'] == "customer") {
                header("Location: dashboard/customer.php");
            } elseif ($user['role'] == "delivery") {
                header("Location: dashboard/delivery.php");
            }
            exit;
        } else {
            $error = "❌ Invalid password.";
        }
    } else {
        $error = "❌ User not found.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - Qureshi Shop</title>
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
    .login-container {
      background: white;
      padding: 2.5rem 2rem;
      border-radius: 0.5rem;
      box-shadow: 0 0.75rem 1.5rem rgba(0,0,0,0.1);
      width: 100%;
      max-width: 400px;
    }
    .error-message {
      margin-bottom: 1rem;
    }
  </style>
</head>
<body>

  <div class="login-container">
    <h2 class="mb-4 text-center">Login to Your Account</h2>

    <?php if ($error): ?>
      <div class="alert alert-danger error-message" role="alert">
        <?= htmlspecialchars($error) ?>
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
          autofocus
          value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
        />
      </div>

      <div class="mb-4">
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

      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
  </div>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
