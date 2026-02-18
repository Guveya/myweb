<?php
session_start();
include 'db.php';
include 'includes/phpqrcode/qrlib.php';

// Sample order data (replace with your real order/session data)
$order_number = $_SESSION['order_number'] ?? 'ORD' . strtoupper(uniqid());
$digital_signature = hash('sha256', $order_number . time());
$short_signature = substr($digital_signature, 0, 16); // shortened for display
$customer_name = $_SESSION['customer_name'] ?? 'Valued Customer';
$total_amount = $_SESSION['total_amount'] ?? 125.50;

// --- Generate local QR code ---
$qr_dir = 'qr_codes';
if (!is_dir($qr_dir)) mkdir($qr_dir, 0777, true);

$qr_file = $qr_dir . '/order_' . $order_number . '.png';
if (!file_exists($qr_file)) {
    QRcode::png($digital_signature, $qr_file, QR_ECLEVEL_L, 5);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Confirmation - Murambinda Electro World</title>
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #e6f0fa;
    color: #0a1f44;
    margin: 0;
    padding: 0;
}
header {
    background-color: #0a1f44;
    color: #ffffff;
    text-align: center;
    padding: 20px 0;
    font-size: 28px;
    letter-spacing: 1px;
    font-weight: bold;
}
.container {
    max-width: 800px;
    margin: 40px auto;
    background: #f0f5fb;
    border: 1px solid #a3c0e0;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    border-radius: 10px;
    padding: 30px;
}
h2 {
    text-align: center;
    color: #0a1f44;
}
.order-info {
    margin-top: 20px;
    line-height: 1.8;
}
.order-info strong {
    color: #1a3d7c;
}
.qr-section {
    text-align: center;
    margin-top: 30px;
}
.qr-section img {
    width: 180px;
    height: 180px;
    border: 3px solid #1a3d7c;
    padding: 10px;
    border-radius: 10px;
}
.qr-section p {
    color: #0a1f44;
    margin-top: 10px;
    font-weight: 500;
}
.footer {
    text-align: center;
    margin-top: 40px;
    padding: 15px;
    font-size: 14px;
    color: #0a1f44;
    border-top: 1px solid #a3c0e0;
}
.btn {
    display: inline-block;
    margin-top: 25px;
    background-color: #1a3d7c;
    color: #fff;
    padding: 10px 25px;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s ease;
}
.btn:hover {
    background-color: #2a5ebf;
}
</style>
</head>

<body>

<header>
    Murambinda Electro World
</header>

<div class="container">
    <h2>✅ Order Confirmation</h2>

    <div class="order-info">
        <p><strong>Order Number:</strong> <?= htmlspecialchars($order_number) ?></p>
        <p><strong>Customer Name:</strong> <?= htmlspecialchars($customer_name) ?></p>
        <p><strong>Total Amount:</strong> $<?= number_format($total_amount, 2) ?></p>
        <p><strong>Digital Signature:</strong> <?= htmlspecialchars($short_signature) ?>...</p>
    </div>

    <div class="qr-section">
        <img src="<?= $qr_file . '?t=' . time(); ?>" alt="QR Code">
        <p>Scan this code to verify your order</p>
    </div>

    <div style="text-align:center;">
        <a href="index.php" class="btn">Return to Home</a>
    </div>
</div>

<div class="footer">
    &copy; <?= date('Y'); ?> Murambinda Electro World | All Rights Reserved
</div>

</body>
</html>
