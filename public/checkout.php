<?php
session_start();
require_once __DIR__ . '/backend/db.php';

if (!isset($_SESSION['customer_id'])) {
    header('Location: login.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += ((float) $item['price']) * ((int) $item['quantity']);
}
$discount = 0;
$final_total = $total - $discount;
include __DIR__ . '/partials/header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - MediTrust Pharmacy</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="assets/css/main.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5 pt-5">
    <h2 class="mb-4">Checkout</h2>

    <?php if (empty($cart)): ?>
        <div class="alert alert-info">Your cart is empty. <a href="products.php">Continue shopping</a>.</div>
    <?php else: ?>
        <h4>Order Summary</h4>
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Unit Price (LKR)</th>
                <th>Subtotal (LKR)</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($cart as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= (int) $item['quantity'] ?></td>
                    <td><?= number_format((float) $item['price'], 2) ?></td>
                    <td><?= number_format(((float) $item['price']) * ((int) $item['quantity']), 2) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
            <tr>
                <td colspan="3" class="text-end">Total</td>
                <td><?= number_format($total, 2) ?> LKR</td>
            </tr>
            <tr>
                <td colspan="3" class="text-end">Discount</td>
                <td><?= number_format($discount, 2) ?> LKR</td>
            </tr>
            <tr>
                <td colspan="3" class="text-end fw-bold">Final Total</td>
                <td><strong><?= number_format($final_total, 2) ?> LKR</strong></td>
            </tr>
            </tfoot>
        </table>

        <h4>Payment Method</h4>
        <form action="process_checkout.php" method="post">
            <input type="hidden" name="final_total" value="<?= htmlspecialchars((string) $final_total) ?>">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="payment_method" value="cod" id="cod" checked>
                <label class="form-check-label" for="cod">Cash on Delivery</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="payment_method" value="card" id="card">
                <label class="form-check-label" for="card">Credit/Debit Card</label>
            </div>

            <div id="cardDetails" class="mt-3" style="display:none;">
                <div class="alert alert-warning">Demo only: do not enter real card details.</div>
                <div class="mb-2"><label>Cardholder Name</label><input type="text" class="form-control" name="card_name"></div>
                <div class="mb-2"><label>Card Number</label><input type="text" class="form-control" name="card_number"></div>
                <div class="row">
                    <div class="col-md-4"><label>Expiry Month</label><input type="text" class="form-control" name="expiry_month"></div>
                    <div class="col-md-4"><label>Expiry Year</label><input type="text" class="form-control" name="expiry_year"></div>
                    <div class="col-md-4"><label>CVV</label><input type="password" class="form-control" name="cvv"></div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-4">Place Order</button>
        </form>
    <?php endif; ?>
</div>

<script>
    const cardRadio = document.getElementById('card');
    const codRadio = document.getElementById('cod');
    const cardDetails = document.getElementById('cardDetails');
    if (cardRadio && codRadio && cardDetails) {
        cardRadio.addEventListener('change', () => cardDetails.style.display = 'block');
        codRadio.addEventListener('change', () => cardDetails.style.display = 'none');
    }
</script>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
