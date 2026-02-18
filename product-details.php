<?php
session_start();
include 'db.php'; // Ensure this defines $pdo

// --- Get product ID from URL ---
if (!isset($_GET['id'])) {
    die("No product specified.");
}

$product_id = intval($_GET['id']);

// --- Fetch product from DB ---
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    die("Product not found.");
}

// --- Count items in cart ---
$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($product['name']) ?> - Murambinda Electro World</title>
<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto+Slab:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body { margin:0; font-family:'Roboto Slab', serif; background:#fff; color:#8B0000; }

/* HEADER */
header { background:#8B0000; color:#fff; padding:20px; text-align:center; font-family:'Pacifico', cursive; font-size:2rem; font-weight:bold; }

/* NAVBAR */
nav { display:flex; justify-content:center; gap:20px; padding:15px 0; background:#f7f7f7; }
nav a { text-decoration:none; color:#8B0000; font-weight:600; transition:0.3s; }
nav a:hover { color:#d00000; }
.cart-icon { position:relative; font-size:1.5rem; cursor:pointer; }
.cart-count { position:absolute; top:-10px; right:-10px; background:#8B0000; color:#fff; width:20px; height:20px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:0.8rem; font-weight:700; }

/* PRODUCT DETAILS */
.container { width:90%; max-width:900px; margin:40px auto; display:flex; flex-wrap:wrap; gap:30px; }
.product-image { flex:1; min-width:280px; }
.product-image img { width:100%; border-radius:12px; }
.product-info { flex:1; min-width:280px; }
.product-info h2 { font-size:2rem; margin-bottom:15px; color:#38bdf8; }
.product-info p { font-size:1.1rem; margin-bottom:10px; }
.product-info .price { font-size:1.5rem; font-weight:600; margin-bottom:20px; }
.btn-add { background:#8B0000; color:#fff; padding:12px 25px; font-weight:600; border:none; border-radius:50px; cursor:pointer; text-decoration:none; transition:0.3s; display:inline-block; }
.btn-add:hover { background:#d00000; transform:scale(1.05); }

/* FOOTER */
footer { text-align:center; padding:20px; background:#f7f7f7; color:#8B0000; margin-top:40px; }

/* RESPONSIVE */
@media(max-width:768px){ .container{flex-direction:column;} }
</style>
</head>
<body>

<header>Murambinda Electro World</header>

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

<div class="container">
    <div class="product-image">
        <img src="<?= $product['image_url'] ?: 'https://via.placeholder.com/400x400?text=No+Image' ?>" alt="<?= htmlspecialchars($product['name']) ?>">
    </div>
    <div class="product-info">
        <h2><?= htmlspecialchars($product['name']) ?></h2>
        <p class="price">$<?= number_format($product['price'],2) ?></p>
        <?php if(!empty($product['description'])): ?>
            <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
        <?php endif; ?>
        <a href="add_to_cart.php?id=<?= $product['id'] ?>" class="btn-add">Add to Cart</a>
    </div>
</div>

<footer>
    &copy; <?= date('Y'); ?> Murambinda Electro World | All Rights Reserved
</footer>

</body>
</html>
