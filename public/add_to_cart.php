<?php
session_start();
require_once 'backend/db.php';
require_once 'backend/Product.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);

    $productObj = new Product($conn);
    $products = $productObj->getAll();
    $product = null;

    foreach ($products as $p) {
        if ($p['product_id'] == $productId) {
            $product = $p;
            break;
        }
    }

    if (!$product) {
        die("Product not found.");
    }

    // Store in session
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // If product already in cart, update quantity
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = [
            'name' => $product['name'],
            'price' => $product['price'],
            'quantity' => $quantity
        ];
    }

    header("Location: cart.php");
    exit;
}
?>
