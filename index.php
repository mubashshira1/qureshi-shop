<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Qureshi Shop - Online Shopping Made Simple</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f7f9fa;
        }
        .hero {
            background: linear-gradient(to right, #e3f2fd, #fce4ec);
            padding: 8vh 2rem 5vh;
            text-align: center;
        }
        .hero h1 {
            font-size: 3rem;
            font-weight: bold;
        }
        .hero p {
            font-size: 1.2rem;
            color: #555;
        }
        .product-img {
            height: 150px;
            object-fit: cover;
        }
        .offer {
            background-color: #ffecb3;
            border-left: 5px solid #ffc107;
        }
        footer {
            background: #212529;
            color: #aaa;
            text-align: center;
            padding: 1rem;
        }
    </style>
</head>
<body>

<!-- 🌟 Hero 
<section class="hero">
    <h1>🛍️ Welcome to Qureshi Shop</h1>
    <p>Discover quality products at unbeatable prices.</p>
    <a href="login.php" class="btn btn-lg btn-primary mt-3">
        <i class="bi bi-box-arrow-in-right"></i> Login to Start Shopping
    </a>
</section>-->
<!-- 🛍️ HERO -->
<section class="hero">
  <div class="container">
    <h1>Welcome to Qureshi Shop</h1>
    <p>Your trusted destination for affordable, fast, and reliable shopping.</p>
    <div class="d-flex flex-column flex-md-row justify-content-center gap-3 mt-4">
      <a href="login.php" class="btn btn-outline-dark btn-lg"><i class="bi bi-box-arrow-in-right"></i> Login to Shop</a>
      <a href="browse.php" class="btn btn-outline-primary btn-lg"><i class="bi bi-eye"></i> Browse Without Login</a>
    </div>
  </div>
</section>

<!-- 🧨 Offers -->
<section class="container my-5">
    <div class="alert offer shadow-sm d-flex align-items-center">
        <i class="bi bi-tags-fill me-3 fs-3 text-warning"></i>
        <div>
            <strong>Big August Sale!</strong> Up to 50% off on selected electronics and fashion.
        </div>
    </div>
</section>

<!-- 🛒 Featured Products -->
<section class="container mb-5">
    <h2 class="mb-4 text-center">🔥 Featured Products</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <img src="/assets/sample1.jpg" class="card-img-top product-img" alt="Product 1">
                <div class="card-body">
                    <h5 class="card-title">Wireless Headphones</h5>
                    <p class="card-text text-muted">Crystal-clear sound with 24h battery life.</p>
                    <span class="badge bg-success">৳1999</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <img src="/assets/sample2.jpg" class="card-img-top product-img" alt="Product 2">
                <div class="card-body">
                    <h5 class="card-title">Smart Watch</h5>
                    <p class="card-text text-muted">Fitness tracking, call alerts & more.</p>
                    <span class="badge bg-success">৳2499</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <img src="/assets/sample3.jpg" class="card-img-top product-img" alt="Product 3">
                <div class="card-body">
                    <h5 class="card-title">Men’s Jacket</h5>
                    <p class="card-text text-muted">Premium quality. Winter-ready comfort.</p>
                    <span class="badge bg-success">৳1799</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ✅ Why Shop with Us -->
<section class="container mb-5">
    <h2 class="mb-4 text-center">💡 Why Shop at Qureshi Shop?</h2>
    <div class="row text-center g-4">
        <div class="col-md-4">
            <i class="bi bi-truck fs-2 text-primary"></i>
            <h5 class="mt-2">Fast Delivery</h5>
            <p class="text-muted">Get your products within 2–3 days across Bangladesh.</p>
        </div>
        <div class="col-md-4">
            <i class="bi bi-shield-lock fs-2 text-success"></i>
            <h5 class="mt-2">Secure Payments</h5>
            <p class="text-muted">Safe and encrypted checkout with SSL protection.</p>
        </div>
        <div class="col-md-4">
            <i class="bi bi-stars fs-2 text-warning"></i>
            <h5 class="mt-2">Top Quality</h5>
            <p class="text-muted">Every product is quality-checked and returnable.</p>
        </div>
    </div>
</section>

<!-- 👣 Footer -->
<footer>
    &copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
