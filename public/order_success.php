<?php
session_start();
$orderId = isset($_GET['order_id']) ? (int) $_GET['order_id'] : 0;
include __DIR__ . '/partials/header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Placed - MediTrust Pharmacy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link href="assets/css/main.css" rel="stylesheet">
</head>
<body>
  <div class="container py-5 mt-5">
    <div class="alert alert-success shadow-sm">
      <h3 class="mb-2">Order placed successfully!</h3>
      <p class="mb-0">Your order number is <strong>#<?= htmlspecialchars((string) $orderId) ?></strong>.</p>
    </div>
    <a href="products.php" class="btn btn-primary">Continue Shopping</a>
  </div>
  <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
