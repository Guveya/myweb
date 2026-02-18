<?php
session_start();
include 'db.php'; // PDO connection

// Fetch featured products
$stmt = $pdo->query("SELECT * FROM products LIMIT 8");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Murambinda Electro World</title>

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css"/>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

<style>
/* ===== GENERAL STYLES ===== */
body {
    margin: 0;
    font-family: 'Roboto', sans-serif;
    background: #0a1f44;  /* Dark navy */
    color: #e0e0e0;        /* Light text */
}

/* ===== HEADER ===== */
header {
    background: #08284a; 
    color: #ffffff;
    padding: 25px 20px;
    text-align: center;
    font-size: 2.4rem;
    font-weight: 800; /* Strong bold */
    letter-spacing: 1px;
    font-family: 'Roboto', sans-serif; /* Straight font */
    text-transform: uppercase;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.4);
}

/* ===== NAVBAR ===== */
nav {
    display: flex;
    justify-content: center;
    gap: 25px;
    padding: 15px 0;
    background: #12305b;
}
nav a {
    text-decoration: none;
    color: #ffffff;
    font-weight: 700;
    transition: 0.3s;
}
nav a:hover { color: #38bdf8; }

/* ===== HERO SECTION ===== */
.hero-section {
    display: flex;
    flex-wrap: wrap;
    gap: 25px;
    padding: 40px 20px;
}
.hero-left, .hero-center, .hero-right {
    flex: 1;
    min-width: 280px;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.4);
    transition: transform 0.3s ease;
}
.hero-left { background: #0c2c59; }
.hero-left h2 { 
    font-size: 2.8rem; 
    margin-bottom: 15px; 
    color: #38bdf8; 
    font-weight: 700;
}
.hero-left p { font-size: 1.15rem; line-height: 1.7; color: #e0e0e0; }
.hero-left:hover { transform: translateY(-5px); }

/* Buttons */
.btn {
    display: inline-block;
    padding: 12px 25px;
    border-radius: 50px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: 0.3s ease, transform 0.3s ease;
}
.btn-primary {
    background: #1a3f7c;
    color: #fff;
}
.btn-primary:hover { background: #3774b1; transform: scale(1.05); }
.btn-success {
    background: #38bdf8;
    color: #0a1f44;
}
.btn-success:hover { transform: scale(1.05); }

/* Hero center (slider) */
.hero-center { background: #12305b; border-radius:15px; }
.hero-right { background: #0c2c59; color: #e0e0e0; }
.hero-right h3 { font-size:1.6rem; margin-bottom:15px; color:#38bdf8; }
.hero-right ul { list-style:none; padding-left:0; line-height:1.8; }
.hero-right li { margin-bottom:10px; }

/* Swiper */
.swiper { width: 100%; height: 320px; border-radius: 15px; overflow: hidden; }
.swiper-slide img { width: 100%; height: 100%; object-fit: cover; border-radius: 15px; }

/* Featured Products */
.card { padding: 40px; text-align: center; }
.product-grid { display: flex; flex-wrap: wrap; justify-content: center; gap: 25px; }
.product-card { 
    background: #12305b; 
    padding: 15px; 
    border-radius: 15px; 
    width: 210px; 
    box-shadow: 0 5px 15px rgba(0,0,0,0.4); 
    transition: 0.3s; 
    color: #e0e0e0;
    text-align:center;
}
.product-card:hover { transform: scale(1.05); }
.product-card img { width: 100%; height: 180px; object-fit: cover; border-radius: 10px; }
.product-card h4, .product-card p { margin: 12px 0; }

/* Footer */
footer { text-align: center; padding: 20px; background: #08284a; color: #ffffff; font-weight:600; }

/* Responsive */
@media(max-width:900px){ .hero-section { flex-direction: column; } }
</style>
</head>
<body>

<!-- Header -->
<header>Murambinda Electro World</header>

<!-- Navbar -->
<nav>
    <a href="index.php">Home</a>
    <a href="products.php">Products</a>
    <a href="cart.php">Cart</a>
    <a href="login.php">Login</a>
</nav>

<!-- Hero Section -->
<div class="hero-section">
    <div class="hero-left">
        <h2>Power Your World</h2>
        <p>Durable appliances, innovative tools, and trusted electrical devices for homes and businesses.</p>
        <a href="products.php" class="btn btn-primary">Shop Now</a>
    </div>
    <div class="hero-center">
        <div class="swiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide"><img src="images/slider1.jpg" alt="Slide 1"></div>
                <div class="swiper-slide"><img src="images/slider2.jpg" alt="Slide 2"></div>
                <div class="swiper-slide"><img src="images/slider3.jpg" alt="Slide 3"></div>
                <div class="swiper-slide"><img src="images/slider4.jpg" alt="Slide 4"></div>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
    <div class="hero-right">
        <h3>Why Choose Us?</h3>
        <ul>
            <li>✅ High-quality appliances</li>
            <li>✅ Fast delivery nationwide</li>
            <li>✅ Trusted electrical hardware</li>
            <li>✅ Durable power tools</li>
        </ul>
        <a href="#contact" class="btn btn-success">Contact Us</a>
    </div>
</div>

<!-- Featured Products -->
<div class="card">
    <h3>Featured Products</h3>
    <div class="container product-grid">
        <?php foreach($products as $row) { ?>
            <div class="product-card">
                <img src="<?= $row['image_url']; ?>" alt="<?= $row['name']; ?>">
                <h4><?= $row['name']; ?></h4>
                <p>$<?= number_format($row['price'], 2); ?></p>
                <a href="product-details.php?id=<?= $row['id']; ?>" class="btn btn-primary">View</a>
            </div>
        <?php } ?>
    </div>
</div>

<!-- Footer -->
<footer>
    &copy; <?= date('Y'); ?> Murambinda Electro World. All Rights Reserved.
</footer>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
<script>
const swiper = new Swiper('.swiper', {
    loop: true,
    pagination: { el: '.swiper-pagination', clickable: true },
    navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
    autoplay: { delay: 4000, disableOnInteraction: false }
});
</script>

</body>
</html>
