<?php
// products.php
session_start();
include 'db.php'; // database connection

// Count cart items
$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;

// Fetch all products
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Our Products - Murambinda Electro World</title>

<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto+Slab:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* ===== GENERAL STYLES ===== */
body {
    margin:0;
    font-family:'Roboto Slab', serif;
    background:#0a1f44; /* Dark blue background */
    color:#e0e0e0;       /* Light grey text */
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

/* PRODUCTS GRID */
.products-container {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:30px;
    padding:40px 60px;
}

/* Individual Card */
.card {
    background:#12305b;      /* Dark card */
    border-radius:12px;
    padding:20px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.3);
    transition:0.3s;
    color:#e0e0e0;
}
.card:hover { transform:scale(1.05); }
.card img { width:100%; height:200px; object-fit:cover; border-radius:10px; margin-bottom:15px; }
.card h4 { margin-bottom:10px; font-size:1.2rem; color:#64b5f6; }
.card p { margin-bottom:15px; }

/* Buttons */
.btn-add {
    background:#3774b1; 
    color:#fff; 
    padding:10px 20px; 
    border-radius:50px;
    text-decoration:none; 
    font-weight:600; 
    transition:0.3s;
}
.btn-add:hover { background:#64b5f6; transform:scale(1.05); }

/* FOOTER */
footer {
    text-align:center; 
    padding:20px; 
    background:#08284a; 
    color:#ffffff; 
    margin-top:40px;
}

/* RESPONSIVE */
@media(max-width:768px){
    .products-container{padding:20px;}
    nav { flex-direction: column; gap:10px; }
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
    <?php if ($is_logged_in): ?>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    <?php endif; ?>
    <a href="cart.php" class="cart-icon">
        <i class="fas fa-shopping-cart"></i>
        <?php if($cart_count > 0): ?>
            <span class="cart-count"><?= $cart_count ?></span>
        <?php endif; ?>
    </a>
</nav>

<!-- PAGE TITLE -->
<div class="page-title">
    <h2>Our Products</h2>
    <p>Explore our wide range of electrical appliances and hardware</p>
</div>

<!-- PRODUCTS GRID -->
<div class="products-container">
<?php if(count($products) > 0): ?>
    <?php foreach($products as $product): ?>
        <div class="card">
            <img src="<?= $product['image_url'] ?: 'https://via.placeholder.com/250x200?text=No+Image' ?>" alt="<?= htmlspecialchars($product['name']) ?>">
            <h4><?= htmlspecialchars($product['name']) ?></h4>
            <p>$<?= htmlspecialchars($product['price']) ?></p>

            <?php if ($is_logged_in): ?>
                <a href="add_to_cart.php?id=<?= $product['id'] ?>" class="btn-add">Add to Cart</a>
            <?php else: ?>
                <a href="login.php" class="btn-add" onclick="alert('Please login or register to add items to your cart.');">Login to Add</a>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p style="text-align:center;">No products available at the moment.</p>
<?php endif; ?>
</div>

<!-- FOOTER -->
<footer>
    &copy; <?= date('Y'); ?> Murambinda Electro World | All Rights Reserved
</footer>

</body>
</html>
