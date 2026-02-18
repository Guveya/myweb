<?php
session_start();
include 'db.php';

// ✅ Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login with a clear message
    header("Location: login.php?message=" . urlencode("Please login or register before adding items to your cart."));
    exit;
}

// ✅ Check if product ID is provided
if (!isset($_GET['id'])) {
    die("No product ID provided.");
}

$product_id = intval($_GET['id']);

// ✅ Fetch product info from database
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    die("Product not found.");
}

// ✅ Initialize cart if not already
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ✅ Add product to cart
if (isset($_SESSION['cart'][$product_id])) {
    // Increase quantity if product already in cart
    $_SESSION['cart'][$product_id]['quantity'] += 1;
} else {
    // Add new product
    $_SESSION['cart'][$product_id] = [
        'name' => $product['name'],
        'price' => $product['price'],
        'image_url' => $product['image_url'],
        'quantity' => 1
    ];
}

// ✅ Redirect back to products page with success message
header("Location: products.php?added=" . urlencode($product['name']));
exit;
?>
