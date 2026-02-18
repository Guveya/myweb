<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}
include 'db.php';

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

// Fetch customer orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Orders - Customer Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body { 
    font-family:'Poppins',sans-serif; 
    background:#0a1f44;  /* dark navy background */
    color:#f0f5fb;        /* light text for contrast */
    margin:0; 
}
.banner { 
    background:#1a3d7c; /* slightly lighter navy */ 
    color:white; 
    padding:15px; 
    text-align:center; 
    font-size:1.6rem; 
    font-weight:600; 
}
.container { 
    padding:30px; 
    max-width:1000px; 
    margin:auto; 
}
h2 { 
    text-align:center; 
    margin-bottom:30px; 
    color:#f0f5fb;
}
.orders-grid { 
    display:flex; 
    flex-wrap:wrap; 
    gap:20px; 
    justify-content:center; 
}
.card { 
    border:1px solid #2a5ebf;  /* navy border */ 
    border-radius:10px; 
    padding:20px; 
    text-align:center; 
    box-shadow:0 2px 6px rgba(0,0,0,0.2); 
    width:280px; 
    background:#1a2b5c;  /* dark navy card background */ 
    transition:0.3s;
}
.card:hover { 
    transform:scale(1.05); 
    box-shadow:0 5px 15px rgba(0,0,0,0.3);
}
.card h3 { 
    color:#f0f5fb; 
    margin-bottom:10px; 
}
.card p { 
    margin-bottom:10px; 
    font-size:0.95rem; 
    color:#d0e0ff; 
}
.card a { 
    color:white; 
    text-decoration:none; 
    background:#2a5ebf;  /* navy button */ 
    padding:8px 15px; 
    border-radius:8px; 
    display:inline-block; 
    margin-top:10px; 
    transition:0.3s;
}
.card a:hover { 
    background:#3a70ff;  /* lighter blue hover */ 
}
.no-orders { 
    text-align:center; 
    font-size:1rem; 
    color:#c0cfff; 
    margin-top:20px; 
}
</style>
</head>
<body>

<div class="banner">Customer Dashboard</div>

<div class="container">
    <h2>Welcome, <?= htmlspecialchars($name) ?>! Here are your orders:</h2>

    <?php if(count($orders) > 0): ?>
        <div class="orders-grid">
            <?php foreach($orders as $order): ?>
                <div class="card">
                    <h3>Order #: <?= htmlspecialchars($order['order_number']) ?></h3>
                    <p><strong>Status:</strong> <?= ucfirst($order['status']) ?></p>
                    <p><strong>Total:</strong> $<?= number_format($order['total'], 2) ?></p>
                    <p><strong>Delivery:</strong> <?= ucfirst($order['delivery']) ?></p>
                    <p><strong>Date:</strong> <?= date('d M Y', strtotime($order['created_at'])) ?></p>
                    <a href="order_details.php?order_id=<?= $order['id'] ?>">View Details</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="no-orders">You have not placed any orders yet.</p>
    <?php endif; ?>
</div>

</body>
</html>
