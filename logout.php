<?php
session_start();
$_SESSION = [];
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Logged Out</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        body {
            background-color: #f8f9fa;
        }
        .logout-box {
            max-width: 480px;
            margin: 10vh auto;
            padding: 2.5rem;
            border-radius: 1rem;
            background: white;
            box-shadow: 0 0.75rem 1.5rem rgba(0,0,0,0.1);
            text-align: center;
        }
        .logout-box .icon {
            font-size: 4rem;
            color: #dc3545;
        }
    </style>
</head>
<body>

    <div class="logout-box">
        <div class="icon mb-3"><i class="bi bi-box-arrow-right"></i></div>
        <h2 class="mb-2">You've been logged out</h2>
        <p class="text-muted mb-4">Thank you for visiting Qureshi Shop. Redirecting you shortly...</p>
        <a href="index.php" class="btn btn-primary">Go to Homepage</a>
    </div>

    <script>
        setTimeout(() => {
            window.location.href = "index.php";
        }, 3000);
    </script>

</body>
</html>
