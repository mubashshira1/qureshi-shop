<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$role = $_SESSION['role'] ?? 'guest';
$username = $_SESSION['username'] ?? 'Guest';
$title = $title ?? 'Dashboard';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= htmlspecialchars($title) ?> | Qureshi Shop</title>

    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        body {
            padding-top: 80px;
            background-color: #f5f7fa;
            font-size: 1.1rem;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Navbar styling */
        .navbar {
            padding: 0.8rem 1.2rem;
            font-size: 1.15rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 1.4rem;
        }

        /* Buttons */
        .btn {
            border-radius: 12px;
            padding: 0.45rem 0.9rem;
            font-size: 1rem;
        }

        /* Main container card style */
        .content-wrapper {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            margin-top: 1rem;
        }

        /* Profile name in navbar */
        .navbar-text {
            font-weight: 500;
        }
    </style>
</head>
<body>

<!-- ✅ Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Qureshi Shop</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item me-3">
                    <span class="navbar-text text-light">
                        <i class="bi bi-person-circle me-1"></i>
                        <?= htmlspecialchars($username) ?> (<?= ucfirst($role) ?>)
                    </span>
                </li>
                <li class="nav-item">
                    <a href="../logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ✅ Page Content Wrapper -->
<!--<div class="container">
    <div class="content-wrapper">
        <h1 class="mb-4"><?= htmlspecialchars($title) ?></h1>
        <p>Welcome to your dashboard! Here’s where you can manage your shop efficiently.</p>
    </div>
</div>-->

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
