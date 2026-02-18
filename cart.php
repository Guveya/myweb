<?php 
// cart.php
session_start();
include 'db.php';

// Handle quantity updates
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach($_POST['quantities'] as $id => $qty) {
        if(isset($_SESSION['cart'][$id])) {
            $qty = intval($qty);
            if($qty > 0) {
                $_SESSION['cart'][$id]['quantity'] = $qty;
            } else {
                unset($_SESSION['cart'][$id]);
            }
        }
    }
    header("Location: cart.php");
    exit;
}

// Calculate total
$total = 0;
if(isset($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
}

// Count total items
$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your Cart - Murambinda Electro World</title>
<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto+Slab:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* ===== GENERAL STYLES ===== */
body {
    margin:0;
    font-family:'Roboto Slab', serif;
    background:#0a1f44; /* Dark blue background */
    color:#e0e0e0;      /* Light grey text */
}

/* HEADER / BANNER */
header {
    background:#08284a; 
    color:#fff;
    padding:20px;
    text-align:center;
    font-family:'Pacifico', cursive;
    font-size:2rem;
    font-weight:bold;
}

/* NAVBAR */
nav {
    display:flex;
    justify-content:center;
    gap:20px;
    padding:15px 0;
    background:#12305b;
    flex-wrap: wrap;
}
nav a {
    text-decoration:none;
    color:#ffffff;
    font-weight:600;
    transition:0.3s;
}
nav a:hover { color:#64b5f6; }

.cart-icon { position:relative; font-size:1.5rem; cursor:pointer; }
.cart-count {
    position:absolute;
    top:-10px; right:-10px;
    background:#3774b1;
    color:#fff;
    width:20px; height:20px;
    border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    font-size:0.8rem; font-weight:700;
}

/* PAGE TITLE */
.page-title { text-align:center; padding:60px 20px; }
.page-title h2 { font-size:2.5rem; margin-bottom:10px; color:#64b5f6; }
.page-title p { font-size:1.1rem; color:#e0e0e0; }

/* CART TABLE */
.cart-container { width:90%; max-width:1000px; margin:40px auto; }
table { width:100%; border-collapse:collapse; }
th, td { padding:15px; text-align:center; border-bottom:1px solid #3774b1; }
th { font-weight:600; color:#64b5f6; }
td img { width:80px; height:80px; object-fit:cover; border-radius:8px; }
input[type=number] { width:60px; padding:5px; border-radius:8px; border:1px solid #3774b1; text-align:center; background:#12305b; color:#e0e0e0; }

.btn-update, .btn-quote {
    padding:10px 20px; border-radius:50px; border:none; font-weight:600; cursor:pointer; transition:0.3s;
}
.btn-update { background:#3774b1; color:#fff; }
.btn-update:hover { background:#64b5f6; }
.btn-quote { background:#facc15; color:#0f172a; margin-left:10px; }
.btn-quote:hover { background:#eab308; }

/* TOTAL */
.total { text-align:right; font-size:1.2rem; margin-top:20px; font-weight:bold; color:#64b5f6; }

/* FOOTER */
footer {
    text-align:center; padding:20px; background:#08284a; color:#ffffff; margin-top:40px;
}

/* RESPONSIVE */
@media(max-width:768px){
    .cart-container{width:95%;}
    nav { flex-direction: column; gap:10px; }
    table th, table td { padding:10px; font-size:0.9rem; }
    input[type=number]{ width:50px; }
}
</style>
</head>
<body>

<!-- HEADER -->
<header>Murambinda Electro World</header>

<!-- NAVBAR -->
<nav>
    <a href="index.php">Home</a>
    <a href="products.php">Products</a>
    <a href="#contact">Contact</a>
    <a href="login.php">Login</a>
    <a href="cart.php" class="cart-icon">
        <i class="fas fa-shopping-cart"></i>
        <?php if($cart_count > 0): ?>
            <span class="cart-count"><?= $cart_count ?></span>
        <?php endif; ?>
    </a>
</nav>

<!-- PAGE TITLE -->
<div class="page-title">
    <h2>Your Shopping Cart</h2>
    <p>Review your selected items</p>
</div>

<!-- CART TABLE -->
<div class="cart-container">
<?php if($cart_count > 0): ?>
    <form method="POST" action="">
        <table>
            <tr>
                <th>Product</th>
                <th>Name</th>
                <th>Price (USD)</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
            <?php foreach($_SESSION['cart'] as $id => $item): ?>
            <tr>
                <td><img src="<?= $item['image_url'] ?: 'https://via.placeholder.com/80x80?text=No+Image' ?>" alt="<?= htmlspecialchars($item['name']) ?>"></td>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td>$<?= number_format($item['price'], 2) ?></td>
                <td><input type="number" name="quantities[<?= $id ?>]" value="<?= $item['quantity'] ?>" min="0"></td>
                <td>$<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <div class="total">
            Total: $<?= number_format($total, 2) ?>
        </div>

        <div style="margin-top:20px; text-align:right;">
            <button type="submit" name="update_cart" class="btn-update">Update Cart</button>
            <a href="generate_quotation.php" class="btn-quote">Generate Quotation</a>
            <a href="checkout.php" class="btn-quote" style="background:#10b981;">Checkout</a>
        </div>
    </form>
<?php else: ?>
    <p style="text-align:center;">Your cart is empty. <a href="products.php" style="color:#64b5f6;">Shop now!</a></p>
<?php endif; ?>
</div>

<!-- FOOTER -->
<footer>
    &copy; <?= date('Y'); ?> Murambinda Electro World | All Rights Reserved
</footer>

</body>
</html>
