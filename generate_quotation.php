<?php
session_start();
include 'db.php';

// Ensure customer is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

// Customer info from session
$customer_name = $_SESSION['name'] ?? "Customer Name";
$customer_phone = $_SESSION['phone'] ?? "N/A";
$customer_vat = $_SESSION['vat_number'] ?? "N/A";
$customer_address = $_SESSION['address'] ?? "N/A";

// Ensure cart exists
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    die("Your cart is empty. Please select products first.");
}

$cart = $_SESSION['cart'];
$total = 0;
$product_ids = array_keys($cart);

// Fetch product details
$placeholders = implode(',', array_fill(0, count($product_ids), '?'));
$stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
$stmt->execute($product_ids);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate totals
foreach ($products as $product) {
    $qty = $cart[$product['id']]['quantity'];
    $subtotal = $product['price'] * $qty;
    $total += $subtotal;
}

// Apply discount
$discount = 0;
if ($total >= 500) {
    $discount = $total * 0.10;
    $total_after_discount = $total - $discount;
} else {
    $total_after_discount = $total;
}

// Generate unique quotation ID
$quotation_id = "Q" . time();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quotation - Murambinda Electro World</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
body { background: linear-gradient(135deg,#0f172a,#1e293b); color:white; scroll-behavior:smooth; }
.container { width:90%; max-width:1000px; margin:40px auto; background: rgba(0,0,0,0.7); padding:20px; border-radius:15px; }
h2 { color:#38bdf8; text-align:center; margin-bottom:20px; }
.customer-info p { margin:5px 0; color:#cbd5e1; }
table { width:100%; border-collapse:collapse; margin-top:20px; }
th, td { padding:15px; text-align:center; border-bottom:1px solid rgba(255,255,255,0.1); }
th { color:#38bdf8; font-weight:600; }
td img { width:80px; height:80px; object-fit:cover; border-radius:8px; }
.total { text-align:right; font-size:1.2rem; margin-top:20px; color:#38bdf8; }
button.print { padding:10px 20px; border:none; border-radius:50px; background:#facc15; color:#0f172a; font-weight:600; cursor:pointer; margin-top:20px; float:right; }
button.print:hover { background:#eab308; }
footer { background: rgba(255,255,255,0.05); text-align:center; padding:20px; font-size:0.9rem; color:#94a3b8; margin-top:40px; clear:both;}
</style>
</head>
<body>

<div class="container">
    <h2>Quotation</h2>
    <div class="customer-info">
        <p><strong>Quotation ID:</strong> <?= htmlspecialchars($quotation_id) ?></p>
        <p><strong>Customer Name:</strong> <?= htmlspecialchars($customer_name) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($customer_phone) ?></p>
        <p><strong>VAT Number:</strong> <?= htmlspecialchars($customer_vat) ?></p>
        <p><strong>Address:</strong> <?= htmlspecialchars($customer_address) ?></p>
    </div>

    <table>
        <tr>
            <th>Product</th>
            <th>Name</th>
            <th>Price (USD)</th>
            <th>Quantity</th>
            <th>Subtotal</th>
        </tr>
        <?php foreach($products as $product):
            $qty = $cart[$product['id']]['quantity'];
            $subtotal = $product['price'] * $qty;
        ?>
        <tr>
            <td><img src="<?= $product['image_url'] ?: 'https://via.placeholder.com/80x80?text=No+Image' ?>" alt="<?= htmlspecialchars($product['name']) ?>"></td>
            <td><?= htmlspecialchars($product['name']) ?></td>
            <td>$<?= number_format($product['price'],2) ?></td>
            <td><?= $qty ?></td>
            <td>$<?= number_format($subtotal,2) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="total">
        <p><strong>Total: $<?= number_format($total,2) ?></strong></p>
        <?php if($discount > 0): ?>
            <p><strong>Discount (10%): $<?= number_format($discount,2) ?></strong></p>
            <p><strong>Total After Discount: $<?= number_format($total_after_discount,2) ?></strong></p>
        <?php endif; ?>
    </div>

    <button class="print" onclick="window.print()">Print Quotation</button>
</div>

<footer>
  &copy; 2025 Murambinda Electro World | All Rights Reserved
</footer>

</body>
</html>
