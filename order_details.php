<?php
session_start();
include 'db.php';

// --- Ensure customer is logged in ---
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// --- Get order_id from URL ---
if (!isset($_GET['order_id'])) {
    die("No order specified.");
}

$order_id = intval($_GET['order_id']);

// --- Fetch order and verify it belongs to this user ---
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch();

if (!$order) {
    die("Order not found or access denied.");
}

// --- Fetch order items ---
$stmt_items = $pdo->prepare("
    SELECT oi.*, p.name, p.image_url
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
");
$stmt_items->execute([$order_id]);
$items = $stmt_items->fetchAll();

// --- Calculate totals ---
$total_amount = 0;
foreach ($items as $item) {
    $total_amount += $item['subtotal'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Details #<?= htmlspecialchars($order['order_number']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body { 
    font-family:'Poppins',sans-serif; 
    background:#0a1f44; /* dark navy */ 
    color:#f0f5fb; /* light text */ 
    margin:0; 
}
header { 
    background:#1a3d7c; 
    color:white; 
    padding:15px; 
    text-align:center; 
    font-size:1.6rem; 
    font-weight:600; 
}
.container { 
    width:90%; 
    max-width:900px; 
    margin:30px auto; 
    background:#1a2b5c; /* card-like dark container */ 
    padding:20px; 
    border-radius:10px; 
    box-shadow:0 4px 10px rgba(0,0,0,0.3);
}
h2 { 
    text-align:center; 
    color:#38bdf8; 
    margin-bottom:20px; 
}
table { 
    width:100%; 
    border-collapse:collapse; 
    margin-bottom:20px; 
}
th, td { 
    padding:12px; 
    border-bottom:1px solid #2a5ebf; /* navy border */ 
    text-align:center; 
}
th { 
    background:#1a3d7c; 
    color:#f0f5fb; 
}
td { 
    color:#d0e0ff; 
}
img { 
    width:80px; 
    height:80px; 
    object-fit:cover; 
    border-radius:8px; 
}
.total { 
    text-align:right; 
    font-size:1.2rem; 
    font-weight:600; 
    margin-top:10px; 
    color:#38bdf8;
}
.back { 
    display:inline-block; 
    margin-bottom:20px; 
    color:#fff; 
    background:#2a5ebf; 
    padding:10px 20px; 
    border-radius:8px; 
    text-decoration:none; 
    transition:0.3s;
}
.back:hover { 
    background:#3a70ff; 
}
</style>
</head>
<body>

<header>Murambinda Electro World</header>

<div class="container">
    <a href="orders.php" class="back">← Back to My Orders</a>
    <h2>Order Details #<?= htmlspecialchars($order['order_number']) ?></h2>

    <p><strong>Delivery Method:</strong> <?= htmlspecialchars($order['delivery']) ?></p>
    <p><strong>Status:</strong> <?= ucfirst($order['status']) ?></p>
    <p><strong>Total Amount:</strong> $<?= number_format($order['total'], 2) ?></p>

    <table>
        <tr>
            <th>Product</th>
            <th>Name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
        </tr>
        <?php foreach ($items as $item): ?>
        <tr>
            <td><img src="<?= $item['image_url'] ?: 'https://via.placeholder.com/80x80?text=No+Image' ?>" alt="<?= htmlspecialchars($item['name']) ?>"></td>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td>$<?= number_format($item['price'],2) ?></td>
            <td><?= $item['quantity'] ?></td>
            <td>$<?= number_format($item['subtotal'],2) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p class="total">Total Amount: $<?= number_format($order['total'],2) ?></p>
</div>

</body>
</html>
