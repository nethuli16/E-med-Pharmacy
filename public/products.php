<?php
require_once 'backend/db.php';
require_once 'backend/Product.php';

$productObj = new Product($conn); //OOP used 

// Get all categories
$categories = [];
$allProducts = $productObj->getAll();
foreach ($allProducts as $prod) {
  $categories[$prod['category']] = true;
}

// Check for category filter
$selectedCategory = $_GET['category'] ?? null;
$products = $selectedCategory ? array_filter($allProducts, fn($p) => $p['category'] == $selectedCategory) : $allProducts;
?>





<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Products | MediTrust Pharmacy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="assets/css/products.css">
    <!-- Main CSS File -->
    <link href="assets/css/main.css" rel="stylesheet">
    <?php include __DIR__ . '/partials/header.php'; ?> <br><br><br><br><br><br>
</head>
<body class="bg-light">

<div class="container-fluid mt-5">
  <div class="row">

    <!-- Sidebar -->
    <div class="col-md-3">
      <div class="list-group">
        <h5 class="mb-3">Categories</h5>
        <a href="products.php" class="list-group-item list-group-item-action <?= !$selectedCategory ? 'active' : '' ?>">All</a>
        <?php foreach (array_keys($categories) as $cat): ?>
          <a href="products.php?category=<?= urlencode($cat) ?>" class="list-group-item list-group-item-action <?= $selectedCategory === $cat ? 'active' : '' ?>">
            <?= htmlspecialchars($cat) ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Products Section -->
    <div class="col-md-9">
      <div class="row g-4">
        <?php foreach ($products as $product): ?>
          <div class="col-md-4">
            <div class="card h-100 shadow-sm">
              <img src="<?= htmlspecialchars($product['image']) ?>" 
                  class="card-img-top" 
                  alt="<?= htmlspecialchars($product['name']) ?>"
                  onerror="this.src='assets/img/logo.webp'">

              <div class="card-body">
                <h5 class="card-title"><?= $product['name'] ?></h5>
                <p class="card-text"><?= substr($product['description'], 0, 60) ?>...</p>
                <p class="fw-bold">LKR <?= number_format($product['price'], 2) ?></p>
                <form action="cart.php" method="POST">
                  <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
                  <a href="product-details.php?id=<?= $product['product_id'] ?>" class="btn btn-sm btn-outline-secondary mb-2 w-100">View Details</a>
                </form>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
        <?php if (empty($products)): ?>
          <p class="text-muted">No products found in this category.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

</body>
</html>
