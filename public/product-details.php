<?php
require_once 'backend/db.php';
require_once 'backend/Product.php';

$productObj = new Product($conn);

// Get product ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  die("Invalid Product ID");
}

$productId = intval($_GET['id']);
$product = $productObj->getById($productId);

if (!$product) {
  die("Product not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($product['name']) ?> | e-Med Pharmacy</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
  <style>
    .product-image {
      max-height: 350px;
      object-fit: cover;
    }
  </style>
</head>
<body class="bg-light">
<?php include __DIR__ . '/partials/header.php'; ?>
<br><br><br><br>

<div class="container my-5">
  <div class="row">
    <!-- Product Image -->
    <div class="col-md-6">
      <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid product-image rounded shadow-sm" onerror="this.src='assets/img/logo.webp'" />
    </div>

    <!-- Product Info -->
    <div class="col-md-6">
      <h2><?= $product['name'] ?></h2>
      <p class="text-muted"><?= $product['category'] ?></p>
      <p><?= $product['description'] ?></p>
      <h4 class="text-primary">LKR <?= number_format($product['price'], 2) ?></h4>
      <p class="text-success">In Stock: <?= $product['quantity_in_stock'] ?></p>

      <form action="add_to_cart.php" method="POST">
    <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
    <input type="number" name="quantity" value="1" min="1" max="<?= $product['quantity_in_stock'] ?>">
    <button type="submit" class="btn btn-primary">Add to Cart</button>
    </form>
    </div>
  </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
