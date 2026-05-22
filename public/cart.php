<?php
session_start();
$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Cart | MediTrust Pharmacy</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include __DIR__ . '/partials/header.php'; ?>
<br><br><br><br>

<div class="container my-5">
  <h2>Your Cart</h2>
  <?php if (empty($cart)): ?>
    <p>Your cart is empty.</p>
  <?php else: ?>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Product</th>
          <th>Price (LKR)</th>
          <th>Quantity</th>
          <th>Subtotal</th>
          <th>Remove</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($cart as $id => $item): 
          $subtotal = $item['price'] * $item['quantity'];
          $total += $subtotal;
        ?>
          <tr>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= number_format($item['price'], 2) ?></td>
            <td><?= $item['quantity'] ?></td>
            <td><?= number_format($subtotal, 2) ?></td>
            <td>
              <form action="remove_from_cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?= $id ?>">
                <button type="submit" class="btn btn-sm btn-danger">X</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <tr>
          <td colspan="3" class="text-end"><strong>Total:</strong></td>
          <td colspan="2"><strong>LKR <?= number_format($total, 2) ?></strong></td>
        </tr>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<a href="checkout.php" class="btn btn-primary w-100">Checkout</a>
</body>
</html>
