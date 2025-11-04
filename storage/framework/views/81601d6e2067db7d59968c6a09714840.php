<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Toko Mini Laravel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8fafc;
      font-family: 'Poppins', sans-serif;
    }
    .navbar {
      background-color: #0d6efd;
    }
    .navbar-brand {
      color: white !important;
      font-weight: bold;
    }
    .card {
      border: none;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      border-radius: 15px;
      transition: transform .2s;
      background-color: white;
    }
    .card:hover {
      transform: scale(1.03);
    }
    footer {
      margin-top: 40px;
      background: #0d6efd;
      color: white;
      text-align: center;
      padding: 15px;
    }
    .no-img {
      background-color: #e9ecef;
      height: 180px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 40px;
      color: #6c757d;
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
    }
  </style>
</head>
<body>

<nav class="navbar">
  <div class="container">
    <a class="navbar-brand" href="#">Toko Mini Laravel</a>
  </div>
</nav>

<div class="container mt-5">
  <div class="row justify-content-center">

    <?php
      $produkList = [
        ['nama' => 'Sepatu Olahraga', 'harga' => 'Rp 250.000'],
        ['nama' => 'Topi Keren', 'harga' => 'Rp 80.000'],
        ['nama' => 'Tas Ransel', 'harga' => 'Rp 180.000'],
        ['nama' => 'Jaket Sport', 'harga' => 'Rp 200.000'],
        ['nama' => 'Kacamata Fashion', 'harga' => 'Rp 90.000'],
        ['nama' => 'Celana Training', 'harga' => 'Rp 150.000'],
      ];
    ?>

    <?php $__currentLoopData = $produkList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-md-4 mb-4">
      <div class="card text-center">
        <div class="no-img">🛍️</div>
        <div class="card-body">
          <h5 class="card-title"><?php echo e($produk['nama']); ?></h5>
          <p class="card-text text-muted"><?php echo e($produk['harga']); ?></p>
          <a href="#" class="btn btn-primary">Beli Sekarang</a>
        </div>
      </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

  </div>
</div>

<footer>
  <p>© 2025 Toko Mini Laravel </p>
</footer>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\blog-pertamaa\resources\views/home.blade.php ENDPATH**/ ?>