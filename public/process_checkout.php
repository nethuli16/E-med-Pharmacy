<?php
session_start();
require_once __DIR__ . '/backend/db.php';

if (!isset($_SESSION['customer_id'])) {
    header('Location: login.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    header('Location: cart.php');
    exit;
}

$customerId = (int) $_SESSION['customer_id'];
$paymentMethod = $_POST['payment_method'] ?? 'cod';
$allowedMethods = ['cod', 'card'];
if (!in_array($paymentMethod, $allowedMethods, true)) {
    $paymentMethod = 'cod';
}

$total = 0;
foreach ($cart as $item) {
    $total += ((float) $item['price']) * ((int) $item['quantity']);
}

try {
    $conn->beginTransaction();

    $orderStmt = $conn->prepare("INSERT INTO orders (customer_id, total_amount, payment_method, delivery_method, status) VALUES (?, ?, ?, 'standard', 'pending')");
    $orderStmt->execute([$customerId, $total, $paymentMethod]);
    $orderId = (int) $conn->lastInsertId();

    $itemStmt = $conn->prepare('INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES (?, ?, ?, ?)');
    $stockStmt = $conn->prepare('UPDATE products SET quantity_in_stock = GREATEST(quantity_in_stock - ?, 0) WHERE product_id = ?');

    foreach ($cart as $productId => $item) {
        $quantity = (int) $item['quantity'];
        $price = (float) $item['price'];
        $itemStmt->execute([$orderId, (int) $productId, $quantity, $price]);
        $stockStmt->execute([$quantity, (int) $productId]);
    }

    $conn->commit();
    unset($_SESSION['cart']);
    header('Location: order_success.php?order_id=' . $orderId);
    exit;
} catch (Throwable $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    http_response_code(500);
    echo 'Order could not be placed. Please try again.';
}
?>
