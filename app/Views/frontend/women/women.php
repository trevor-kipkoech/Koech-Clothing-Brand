<!DOCTYPE html>
<html lang="en">
<head>
  <title>Koech Brand - Men Collection</title>

  <!-- Bootstrap & Font Awesome -->
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <style>
    body { font-family: 'Poppins', sans-serif; background:#fafafa; }

    .navbar { background: linear-gradient(90deg, #1c1c1c, #2e2e2e); }
    .navbar .nav-link, .navbar-brand { color: #f8f9fa !important; }
    .navbar .nav-link i { margin-right: 8px; color: #ff7a00; }
    .navbar .nav-link:hover { color:#ff7a00 !important; transition:0.3s; }

    .sidebar {
      margin-top: 20px; background:#f4f4f4; padding:20px;
      height:100%; border-right:2px solid #ddd; position:fixed; top:70px;
      left:0; width:230px; overflow-y:auto;
    }

    .shared-heading {
      font-weight:600; color:#333; text-transform:uppercase;
      margin-bottom:25px; position:relative;
    }
    .shared-heading::after {
      content:""; width:50px; height:3px; background:#ff7a00;
      position:absolute; bottom:-5px; left:0; border-radius:2px;
    }

    .sidebar a { display:block; color:#222; padding:8px 15px; margin-bottom:6px; border-radius:6px; text-decoration:none; transition:0.3s; }
    .sidebar a:hover { background:#ff7a00; color:#fff; transform:translateX(3px); }

    .content { margin-left:250px; padding:40px; }

    .card { border:none; transition:0.3s; background:#fff; border-radius:10px; }
    .card:hover { transform:translateY(-5px); box-shadow:0 8px 18px rgba(0,0,0,0.12); }
    .card-img-top { height:250px; object-fit:cover; border-radius:10px 10px 0 0; }
  </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <img src="<?= base_url('assets/images/koech logo.png'); ?>" alt="Koech Logo" width="120" class="mr-2">
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item"><a class="nav-link" href="<?= base_url('home'); ?>"><i class="fas fa-home"></i> Home</a></li>
      <li class="nav-item"><a class="nav-link" href="<?= base_url('shop'); ?>"><i class="fas fa-store"></i> Shop</a></li>
      <li class="nav-item"><a class="nav-link" href="<?= base_url('cart'); ?>"><i class="fas fa-shopping-cart"></i> Cart</a></li>
      <li class="nav-item"><a class="nav-link" href="<?= base_url('login'); ?>"><i class="fas fa-user"></i> Login</a></li>
    </ul>
  </div>
</nav>

<div class="sidebar">
  <h4 class="shared-heading">Categories</h4>

  <!-- Men Dropdown -->
  <a data-toggle="collapse" href="#menMenu"><i class="fas fa-mars"></i> Men</a>
  <a href="<?= base_url('women/women'); ?>"><i class="fas fa-venus"></i> Women</a>
  <div id="menMenu" class="collapse show" style="margin-left:15px;">
    <a href="<?= base_url('women/sneakers'); ?>">Sneakers</a>
    <a href="<?= base_url('women/jackets'); ?>">Coats</a>
    <a href="<?= base_url('women/t-shirts'); ?>">T-Shirts</a>
    <a href="<?= base_url('women/hoodies'); ?>">Hoodies</a>
    <a href="<?= base_url('women/caps'); ?>">Caps</a>
    <a href="<?= base_url('women/handbags'); ?>">Handbags</a>
    <a href="<?= base_url('women/dresses'); ?>">Dresses</a>
  </div>
  <a href="<?= base_url('kids/kids'); ?>"><i class="fas fa-child"></i> Kids</a>
  <a href="<?= base_url('offers/offers'); ?>"><i class="fas fa-tags"></i> Offers</a>
</div>

<div class="content">
  <h2 class="shared-heading">Men Collection<?php if(isset($selected_sub) && $selected_sub){ echo " - ".ucwords(str_replace("-", " ", $selected_sub)); } ?></h2>

  <div class="row">
    <?php if(!empty($products)): foreach($products as $product): ?>
      <div class="col-md-4 mb-4">
        <div class="card">
          <img src="<?= base_url('uploads/'.$product->image); ?>" class="card-img-top" alt="<?= $product->name; ?>">
          <div class="card-body">
            <h5 class="card-title"><?= $product->name; ?></h5>
            <p class="card-text">Ksh <?= number_format($product->price); ?></p>
            <a href="<?= base_url('shop/product_detail/'.$product->id); ?>" class="btn btn-dark">View Details</a>
          </div>
        </div>
      </div>
    <?php endforeach; else: ?>
      <div class="col-12 text-center"><p>No products found here yet.</p></div>
    <?php endif; ?>
  </div>
</div>


<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
 