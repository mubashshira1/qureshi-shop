<?php
session_start();
?>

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
    footer a:hover {
      color: #fff;
    }
  </style>
</head>
<body>

<!-- 🌟 Hero Section -->
<section class="hero">
  <div class="container">
    <h1>Welcome to Qureshi Shop</h1>
    <p>Your trusted destination for affordable, fast, and reliable shopping.</p>
    <div class="d-flex flex-column flex-md-row justify-content-center gap-3 mt-4">
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="dashboard/customer.php" class="btn btn-success btn-lg">
          <i class="bi bi-person-circle"></i> Go to Dashboard
        </a>
      <?php else: ?>
        <a href="login.php" class="btn btn-outline-dark btn-lg">
          <i class="bi bi-box-arrow-in-right"></i> Login to Shop
        </a>
        <a href="browse.php" class="btn btn-outline-primary btn-lg">
          <i class="bi bi-eye"></i> Browse Without Login
        </a>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- 🧨 Offer Banner -->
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

  <!-- 🖥️ Electronics -->
  <h4 class="mb-3">🖥️ Electronics</h4>
  <div class="row g-4 mb-5">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <img src="assets/wireless headphone.jpg" class="card-img-top product-img" alt="Wireless Headphones">
        <div class="card-body">
          <h5 class="card-title">Wireless Headphones</h5>
          <p class="card-text text-black">Crystal-clear sound with 24h battery life.</p>
          <span class="badge bg-success">৳1999</span>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm">
        <img src="assets/smart watch.jpg" class="card-img-top product-img" alt="Smart Watch">
        <div class="card-body">
          <h5 class="card-title">Smart Watch</h5>
          <p class="card-text text-black">Fitness tracking, call alerts & more.</p>
          <span class="badge bg-success">৳2499</span>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm">
        <img src="assets/Portable_Blender.jpg" class="card-img-top product-img" alt="Portable Mini Blender">
        <div class="card-body">
          <h5 class="card-title">Portable Mini Blender</h5>
          <p class="card-text text-black">Rechargeable USB blender with 400ml capacity for smoothies and juices.</p>
          <span class="badge bg-success">৳1750</span>
        </div>
      </div>
    </div>
  </div>

  <!-- 👕 Fashion -->
  <h4 class="mb-3">👕 Fashion</h4>
  <div class="row g-4 mb-5">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <img src="assets/men's jacket.jpg" class="card-img-top product-img" alt="Men’s Jacket">
        <div class="card-body">
          <h5 class="card-title">Men’s Jacket</h5>
          <p class="card-text text-muted">Premium quality. Winter-ready comfort.</p>
          <span class="badge bg-success">৳1799</span>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm">
        <img src="assets/ladies handbag.jpg" class="card-img-top product-img" alt="Ladies Handbag">
        <div class="card-body">
          <h5 class="card-title">Ladies Handbag</h5>
          <p class="card-text text-muted">Stylish and spacious for everyday use.</p>
          <span class="badge bg-success">৳1299</span>
        </div>
      </div>
    </div>
     <div class="col-md-4">
      <div class="card shadow-sm">
        <img src="assets/kurti.jpg" class="card-img-top product-img" alt="Eleganza Linen Kurti – Summer Breeze Edition">
        <div class="card-body">
          <h5 class="card-title">Eleganza Linen Kurti – Summer Breeze Edition</h5>
          <p class="card-text text-muted">Lightweight floral linen kurti, perfect for summer wear</p>
          <span class="badge bg-success">৳1450</span>
        </div>
      </div>
    </div>
  </div>

  <!-- 🏠 Home Essentials -->
  <h4 class="mb-3">🏠 Home Essentials</h4>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <img src="assets/electric kettle.jpg" class="card-img-top product-img" alt="Electric Kettle">
        <div class="card-body">
          <h5 class="card-title">Electric Kettle</h5>
          <p class="card-text text-muted">Fast boiling with auto shut-off safety.</p>
          <span class="badge bg-success">৳999</span>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm">
        <img src="assets/led light strip.jpg" class="card-img-top product-img" alt="LED Light Strip">
        <div class="card-body">
          <h5 class="card-title">LED Light Strip</h5>
          <p class="card-text text-muted">Decorate your room with vibrant LED glow.</p>
          <span class="badge bg-success">৳499</span>
        </div>
      </div>
    </div>
        <div class="col-md-4">
      <div class="card shadow-sm">
        <img src="assets/diffuser.jpg" class="card-img-top product-img" alt="PureGlow LED Aroma Diffuser & Humidifier">
        <div class="card-body">
          <h5 class="card-title">PureGlow LED Aroma Diffuser & Humidifier</h5>
          <p class="card-text text-muted">300ml ultrasonic humidifier with soothing LED lights.</p>
          <span class="badge bg-success">৳2200</span>
        </div>
      </div>
  </div>
</section>

<!-- 🌐 Footer -->
<footer class="bg-dark text-light pt-5 pb-4 mt-auto">
  <div class="container">
    <div class="row">

      <!-- Brand -->
      <div class="col-md-3 mb-4">
        <h5 class="text-uppercase fw-bold">Qureshi Shop</h5>
        <p>Affordable, fast, and reliable online shopping across Bangladesh.</p>
      </div>

      <!-- Quick Links -->
      <div class="col-md-3 mb-4">
        <h6 class="text-uppercase fw-semibold mb-3">Quick Links</h6>
        <ul class="list-unstyled">
          <li><a href="browse.php" class="text-light text-decoration-none">Browse Products</a></li>
          <li><a href="cart.php" class="text-light text-decoration-none">Cart</a></li>
          <li><a href="checkout.php" class="text-light text-decoration-none">Checkout</a></li>
          <li><a href="my_orders.php" class="text-light text-decoration-none">My Orders</a></li>
        </ul>
      </div>

      <!-- Help -->
      <div class="col-md-3 mb-4">
        <h6 class="text-uppercase fw-semibold mb-3">Support</h6>
        <ul class="list-unstyled">
          <li><a href="#" class="text-light text-decoration-none">Help Center</a></li>
          <li><a href="#" class="text-light text-decoration-none">Returns & Refunds</a></li>
          <li><a href="#" class="text-light text-decoration-none">Privacy Policy</a></li>
          <li><a href="#" class="text-light text-decoration-none">Terms of Use</a></li>
        </ul>
      </div>

     <!-- Contact -->
      <div class="col-md-3 mb-4">
        <h6 class="text-uppercase fw-semibold mb-3">Contact</h6>
        <p class=" mb-1"><i class="bi bi-envelope me-2"></i> support@qureshishop.com</p>
        <p class=" mb-1"><i class="bi bi-telephone me-2"></i> +880 1234 567890</p>
        <div class="mt-2">
          <a href="#" class="text-light me-2"><i class="bi bi-facebook fs-5"></i></a>
          <a href="#" class="text-light me-2"><i class="bi bi-instagram fs-5"></i></a>
          <a href="#" class="text-light"><i class="bi bi-twitter-x fs-5"></i></a>
        </div>
      </div>
    </div>

    <!-- Bottom note -->
    <div class="text-center pt-3 border-top border-secondary mt-4">
      <small>&copy; <?= date('Y') ?> Qureshi Shop. All rights reserved.</small>
    </div>
  </div>
</footer>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>