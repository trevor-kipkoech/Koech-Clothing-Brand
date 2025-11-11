<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Koech Brand - Home</title>

  <!-- Bootstrap & Font Awesome -->
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <style>
    /* General font */
    body {
      font-family: 'Poppins', sans-serif;
    }

    /* Navbar */
    .navbar {
      background: linear-gradient(90deg, #1c1c1c, #2e2e2e);
    }

    .navbar .nav-link, .navbar-brand {
      color: #f8f9fa !important;
    }

    .navbar .nav-link i {
      margin-right: 8px;
      color: #ff7a00;
    }

    .navbar .nav-link:hover {
      color: #ff7a00 !important;
      transform: translateY(-3px);
      transition: 0.3s;
    }

    /* Sidebar */
    .sidebar {
      margin-top: 20px;
      background: #f4f4f4;
      padding: 20px;
      height: 100%;
      border-right: 2px solid #ddd;
      position: fixed;
      top: 70px;
      left: 0;
      width: 230px;
      overflow-y: auto;
    }

    .shared-heading {
      font-family: 'Poppins', sans-serif;
      font-weight: 600;
      color: #333;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      position: relative;
      margin-bottom: 25px;
    }

    .shared-heading::after {
      content: "";
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 50px;
      height: 3px;
      background: #ff7a00;
      border-radius: 2px;
    }

    .sidebar a {
      display: block;
      color: #222;
      padding: 10px 15px;
      margin-bottom: 8px;
      border-radius: 8px;
      font-weight: 500;
      text-decoration: none;
      transition: 0.3s;
    }

    .sidebar a:hover {
      background: #ff7a00;
      color: white;
      transform: translateX(4px);
    }

    /* Content area */
    .content {
      margin-left: 250px;
      padding: 40px;
      background: #fafafa;
    }
    .carousel-fade .carousel-item {
      opacity: 0;
      transition: opacity 1.5s ease-in-out; /* Smooth fade */
    }
    .carousel-fade .carousel-item.active {
      opacity: 1;
    }

    .carousel-item img {
      margin-top: 20px;
      height: 400px;
      object-fit: cover;
      width: 50%;
      border-radius: 10px;
      transition: transform 2s ease-in-out; /* Smooth zoom motion */
    }
    .carousel-item.active img {
      transform: scale(1.05); /* Subtle zoom */
    }
    .card {
      border: none;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    .card-title {
      font-family: 'Poppins', sans-serif;
      font-weight: 500;
      color: #222;
    }

    footer {
      background: #222;
      color: #fff;
      text-align: center;
      padding: 15px 0;
      margin-top: 40px;
    }

    @media (max-width: 992px) {
      .sidebar {
        position: relative;
        width: 100%;
        height: auto;
        border-right: none;
      }

      .content {
        margin-left: 0;
      }
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <img src="<?= base_url('assets/images/koech logo.png'); ?>" alt="Koech Logo" width="120" class="mr-2">
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a class="nav-link" href="home"><i class="fas fa-home"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link" href="shop"><i class="fas fa-store"></i> Shop</a></li>
        <li class="nav-item"><a class="nav-link" href="cart"><i class="fas fa-shopping-cart"></i> Cart</a></li>
        <li class="nav-item"><a class="nav-link" href="login"><i class="fas fa-user"></i> Login</a></li>
      </ul>
    </div>
  </nav>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4 class="shared-heading">Categories</h4>
    <a href="men/men"><i class="fas fa-mars"></i> Men</a>
    <a href="women/women"><i class="fas fa-venus"></i> Women</a>
    <a href="kids/kids"><i class="fas fa-child"></i> Kids</a>
    <a href="offers/offers"><i class="fas fa-tags"></i> Offers</a>
  </div>

  <!-- Main Content -->
  <div class="content">
        <!-- Carousel Hero Section -->
        <div id="heroCarousel" class="carousel slide mb-5" data-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="<?= base_url('assets/images/shoe 1.png'); ?>" class="d-block w-100" alt="Slide 1">
        </div>
        <div class="carousel-item">
          <img src="<?= base_url('assets/images/family picture.png'); ?>" class="d-block w-100" alt="Slide 2">
        </div>
        <div class="carousel-item">
          <img src="<?= base_url('assets/images/CAP Woman.png'); ?>" class="d-block w-100" alt="Slide 3">
        </div>
      </div>
      <a class="carousel-control-prev" href="#heroCarousel" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      </a>
      <a class="carousel-control-next" href="#heroCarousel" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
      </a>
    </div>


    <div class="container mt-5">
      <h2 class="shared-heading">Featured Products</h2>
      <div class="row">
        <!-- Product 1 -->
        <div class="col-md-4 mb-4">
          <div class="card">
            <img src="<?= base_url('assets/images/shoe 1.png'); ?>" class="card-img-top" alt="Product 1">
            <div class="card-body">
              <h5 class="card-title">Product 1</h5>
              <p class="card-text">$19.99</p>
              <a href="product_detail" class="btn btn-primary">View Details</a>
            </div>
          </div>
        </div>

        <!-- Product 2 -->
        <div class="col-md-4 mb-4">
          <div class="card">
            <img src="<?= base_url('assets/images/shoe 2.png'); ?>" class="card-img-top" alt="Product 2">
            <div class="card-body">
              <h5 class="card-title">Product 2</h5>
              <p class="card-text">$29.99</p>
              <a href="product_detail" class="btn btn-primary">View Details</a>
            </div>
          </div>
        </div>

        <!-- Product 3 -->
        <div class="col-md-4 mb-4">
          <div class="card">
            <img src="<?= base_url('assets/images/jerseys.jpg'); ?>" class="card-img-top" alt="Product 3">
            <div class="card-body">
              <h5 class="card-title">Product 3</h5>
              <p class="card-text">$49.99</p>
              <a href="product_detail" class="btn btn-primary">View Details</a>
            </div>
          </div>
        </div>

        <!-- Product 4 -->
        <div class="col-md-4 mb-4">
          <div class="card">
            <img src="<?= base_url('assets/images/cap 1.png'); ?>" class="card-img-top" alt="Product 4">
            <div class="card-body">
              <h5 class="card-title">Product 4</h5>
              <p class="card-text">$49.99</p>
              <a href="product_detail" class="btn btn-primary">View Details</a>
            </div>
          </div>
        </div>

        <!-- Product 5 -->
        <div class="col-md-4 mb-4">
          <div class="card">
            <img src="<?= base_url('assets/images/hoodie 1.png'); ?>" class="card-img-top" alt="Product 5">
            <div class="card-body">
              <h5 class="card-title">Product 5</h5>
              <p class="card-text">$59.99</p>
              <a href="product_detail" class="btn btn-primary">View Details</a>
            </div>
          </div>
        </div>

        <!-- Product 6 -->
        <div class="col-md-4 mb-4">
          <div class="card">
            <img src="<?= base_url('assets/images/hoodie 2.png'); ?>" class="card-img-top" alt="Product 6">
            <div class="card-body">
              <h5 class="card-title">Product 6</h5>
              <p class="card-text">$69.99</p>
              <a href="product_detail" class="btn btn-primary">View Details</a>
            </div>
          </div>
        </div>

        <!-- Product 7 -->
        <div class="col-md-4 mb-4">
          <div class="card">
            <img src="<?= base_url('assets/images/hoodie 3.png'); ?>" class="card-img-top" alt="Product 7">
            <div class="card-body">
              <h5 class="card-title">Product 7</h5>
              <p class="card-text">$79.99</p>
              <a href="product_detail" class="btn btn-primary">View Details</a>
            </div>
          </div>
        </div>

        <!-- Product 8 -->
        <div class="col-md-4 mb-4">
          <div class="card">
            <img src="<?= base_url('assets/images/hand bag.png'); ?>" class="card-img-top" alt="Product 8">
            <div class="card-body">
              <h5 class="card-title">Product 8</h5>
              <p class="card-text">$89.99</p>
              <a href="product_detail" class="btn btn-primary">View Details</a>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="card">
            <img src="<?= base_url('assets/images/hand bag.png'); ?>" class="card-img-top" alt="Product 8">
            <div class="card-body">
              <h5 class="card-title">Product 8</h5>
              <p class="card-text">$89.99</p>
              <a href="product_detail" class="btn btn-primary">View Details</a>
            </div>
          </div>
        </div>
      </div>

      <div class="text-center mt-4">
        <a href="shop" class="btn btn-success btn-lg">Shop All Products</a>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Koech Brand. All Rights Reserved.</p>
  </footer>

  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.7/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script>
    // Smooth automatic sliding
    $('#heroCarousel').carousel({
      interval: 5000, // Slide every 5 seconds
      ride: 'carousel',
      pause: false
    });
  </script>

</body>
</html>
