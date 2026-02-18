<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}
include 'db.php';
$name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Customer Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body { 
    font-family:'Poppins',sans-serif; 
    background:#e6f0fa;  /* light navy background */ 
    color:#0a1f44;       /* navy text */ 
    margin:0; 
}
.banner { 
    background:#0a1f44; /* navy banner */ 
    color:white; 
    padding:15px; 
    text-align:center; 
    font-size:1.6rem; 
    font-weight:600; 
    letter-spacing:1px;
}
.container { 
    padding:30px; 
}
h2 { 
    text-align:center; 
    margin-bottom:30px; 
}
.dashboard {
    display: flex;
    flex-wrap: wrap;       
    gap: 20px;
    justify-content: center;
    max-width: 1000px;
    margin: auto;
}
.card {
    border:1px solid #1a3d7c;   /* navy border */
    border-radius:10px;
    padding:20px;
    text-align:center;
    box-shadow:0 2px 6px rgba(0,0,0,0.1);
    flex: 1 1 200px;      
    max-width: 220px;
    background:#f0f5fb;        /* light navy background for cards */
    transition:0.3s;
}
.card:hover {
    transform:scale(1.05);
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
}
.card a {
    color:white;
    text-decoration:none;
    background:#1a3d7c;       /* navy button */
    padding:10px 20px;
    border-radius:8px;
    display:inline-block;
    margin-top:10px;
    transition:0.3s;
}
.card a:hover { 
    background:#2a5ebf;       /* lighter navy hover */
}

/* Optional: Responsive adjustment */
@media(max-width:600px){
    .card { flex: 1 1 100%; max-width: 100%; }
}
</style>

</head>
<body>

<div class="banner">ELECTRICAL SUPPLIES STORE</div>

<div class="container">
    <h2>Welcome, <?= htmlspecialchars($name) ?>!</h2>
    <div class="dashboard">
        <div class="card">
            <h3>🛍️ View Products</h3>
            <p>Browse all available electrical products.</p>
            <a href="products.php">Go to Products</a>
        </div>
        <div class="card">
            <h3>🛒 My Cart</h3>
            <p>View or edit your shopping cart.</p>
            <a href="cart.php">View Cart</a>
        </div>
        <div class="card">
            <h3>📦 My Orders</h3>
            <p>Check your past and current orders.</p>
            <a href="orders.php">View Orders</a>
        </div>
        <div class="card">
            <h3>⚙️ Profile</h3>
            <p>Edit your personal information.</p>
            <a href="profile.php">Edit Profile</a>
        </div>
        <div class="card">
            <h3>🚪 Logout</h3>
            <p>End your session safely.</p>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</div>

</body>
</html>
