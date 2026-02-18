<?php
session_start();
include 'db.php';

// --- REQUIRE LOGIN ---
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

// --- CHECK CART ---
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: products.php");
    exit();
}

$cart = $_SESSION['cart'];
$cart_count = array_sum(array_column($cart, 'quantity'));

// --- CALCULATIONS ---
$subtotal = 0;
foreach ($cart as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$discount = ($subtotal >= 500) ? $subtotal * 0.10 : 0;
$vat = ($subtotal - $discount) * 0.15;

// --- DELIVERY METHOD & COST ---
$delivery_method = $_POST['delivery_method'] ?? $_SESSION['delivery_method'] ?? 'delivery';

if ($delivery_method === 'delivery') {
    if (!isset($_SESSION['delivery_cost'])) {
        $_SESSION['delivery_cost'] = rand(10, 20);
    }
    $delivery_cost = $_SESSION['delivery_cost'];
} else {
    $delivery_cost = 0;
    unset($_SESSION['delivery_cost']);
}

$_SESSION['delivery_method'] = $delivery_method;
$total = $subtotal - $discount + $vat + $delivery_cost;

// --- HANDLE FORM SUBMISSION ---
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $customer_name = trim($_POST['customer_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $payment_method = $_POST['payment_method'];
    $delivery_method = $_POST['delivery_method'];

    $errors = [];

    // --- VALIDATION ---
    if (empty($customer_name)) $errors[] = "Full Name is required.";
    elseif (preg_match('/\d/', $customer_name)) $errors[] = "Full Name cannot contain numbers.";

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if (empty($phone)) $errors[] = "Phone number is required.";
    if (empty($address)) $errors[] = "Address is required.";

    if (!empty($errors)) {
        $message = "⚠️ " . implode(" ", $errors);
    } else {
        // --- INSERT ORDER ---
        $status = 'pending';
        $user_id = $_SESSION['user_id'];
        $quotation_id = NULL;
        $order_number = 'ORD' . strtoupper(uniqid());
        $digital_signature = substr(hash('sha256', $order_number . time()), 0, 16);

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("
                INSERT INTO orders (
                    order_number, digital_signature, user_id, quotation_id,
                    total, delivery, delivery_cost, status, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([
                $order_number,
                $digital_signature,
                $user_id,
                $quotation_id,
                $total,
                $delivery_method,
                $delivery_cost,
                $status
            ]);

            $order_id = $pdo->lastInsertId();

            $stmt_item = $pdo->prepare("
                INSERT INTO order_items (order_id, product_id, quantity, price, subtotal)
                VALUES (?, ?, ?, ?, ?)
            ");
            foreach ($cart as $id => $item) {
                $item_subtotal = $item['price'] * $item['quantity'];
                $stmt_item->execute([
                    $order_id,
                    $id,
                    $item['quantity'],
                    $item['price'],
                    $item_subtotal
                ]);
            }

            $pdo->commit();

            $_SESSION['checkout'] = [
                'order_id' => $order_id,
                'order_number' => $order_number,
                'digital_signature' => $digital_signature,
                'delivery_method' => $delivery_method,
                'payment_method' => $payment_method,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'vat' => $vat,
                'delivery_cost' => $delivery_cost,
                'total' => $total,
                'cart_items' => $cart,
                'customer_name' => $customer_name,
                'email' => $email,
                'phone' => $phone,
                'address' => $address
            ];

            unset($_SESSION['cart']);
            header("Location: order_confirmation.php");
            exit;

        } catch (PDOException $e) {
            $pdo->rollBack();
            die("<pre>❌ SQL Error: " . htmlspecialchars($e->getMessage()) . "</pre>");
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - Murambinda Electro World</title>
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
    top:-10px;
    right:-10px;
    background:#3774b1;
    color:#fff;
    width:20px;
    height:20px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:0.8rem;
    font-weight:700;
}

/* PAGE TITLE */
.page-title { text-align:center; padding:60px 20px; }
.page-title h2 { font-size:2.5rem; margin-bottom:10px; color:#64b5f6; }
.page-title p { font-size:1.1rem; color:#e0e0e0; }

/* CHECKOUT FORM */
.checkout-container {
    width:90%;
    max-width:800px;
    margin:40px auto;
    background:#12305b; /* Dark blue card background */
    color:#e0e0e0;
    padding:30px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.3);
    border:1px solid #3774b1;
}
.checkout-container h3 { margin-bottom:20px; color:#64b5f6; }
.checkout-container label { display:block; margin-top:15px; font-weight:500; }
.checkout-container input,
.checkout-container select,
.checkout-container textarea {
    width:100%;
    padding:10px;
    margin-top:5px;
    border-radius:8px;
    border:1px solid #3774b1;
    background:#0a1f44;
    color:#e0e0e0;
}
.checkout-container textarea { resize:none; height:80px; }
.btn-place {
    margin-top:20px;
    background:#3774b1;
    color:#fff;
    padding:12px 25px;
    font-weight:600;
    border:none;
    border-radius:50px;
    cursor:pointer;
    transition:0.3s;
}
.btn-place:hover { background:#64b5f6; }

/* CART SUMMARY */
.cart-summary {
    margin-top:30px;
    border-top:1px solid #3774b1;
    padding-top:20px;
}
.cart-summary p {
    text-align:right;
    font-size:1.2rem;
}
.cart-summary span {
    color:#64b5f6; /* Bright blue highlight for amounts */
    font-weight:700;
}

/* ALERT / ERROR MESSAGE */
.alert-message {
    background:#264a7a;
    padding:10px;
    border-radius:5px;
    margin-bottom:15px;
    color:#fff;
    border:1px solid #3774b1;
}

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
    .checkout-container{width:95%;}
    nav { flex-direction: column; gap:10px; }
}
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

<div class="page-title">
    <h2>Checkout</h2>
    <p>Provide your details and complete your order</p>
</div>

<div class="checkout-container">
<?php if(!empty($message)): ?>
    <div style="background:#ffe0e0;padding:10px;border-radius:5px;margin-bottom:15px;">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<form method="POST" action="checkout.php" id="checkoutForm">
    <h3>Customer Details</h3>

    <label>Full Name</label>
    <input type="text" name="customer_name" required>

    <label>Email Address</label>
    <input type="email" name="email" required>

    <label>Phone Number</label>
    <input type="text" name="phone" required>

    <label>Address</label>
    <textarea name="address" required></textarea>

    <label>Delivery Method</label>
    <select name="delivery_method" id="deliveryMethod" required>
        <option value="collection" <?= $delivery_method === 'collection' ? 'selected' : '' ?>>Collection</option>
        <option value="delivery" <?= $delivery_method === 'delivery' ? 'selected' : '' ?>>Delivery</option>
    </select>

    <label>Payment Method</label>
    <select name="payment_method" required>
        <option value="cash">Cash</option>
        <option value="bank">Bank Transfer</option>
    </select>

    <div class="cart-summary">
        <p>Subtotal: $<span id="subtotal"><?= number_format($subtotal, 2) ?></span></p>
        <p>Discount: $<span id="discount"><?= number_format($discount, 2) ?></span></p>
        <p>VAT (15%): $<span id="vat"><?= number_format($vat, 2) ?></span></p>
        <p>Delivery: $<span id="deliveryCost"><?= number_format($delivery_cost, 2) ?></span></p>
        <p><strong>Total: $<span id="total"><?= number_format($total, 2) ?></span></strong></p>
    </div>

    <button type="submit" name="place_order" class="btn-place">Place Order</button>
</form>
</div>

<footer>
    &copy; <?= date('Y'); ?> Murambinda Electro World | All Rights Reserved
</footer>

<script>
const deliveryMethod = document.getElementById('deliveryMethod');
const deliveryCostEl = document.getElementById('deliveryCost');
const totalEl = document.getElementById('total');

deliveryMethod.addEventListener('change', () => {
    let subtotal = parseFloat("<?= $subtotal ?>");
    let discount = parseFloat("<?= $discount ?>");
    let vat = parseFloat("<?= $vat ?>");
    let deliveryCost = 0;

    if (deliveryMethod.value === 'delivery') {
        deliveryCost = Math.floor(Math.random() * 11) + 10; // 10-20
    }

    deliveryCostEl.textContent = deliveryCost.toFixed(2);
    totalEl.textContent = (subtotal - discount + vat + deliveryCost).toFixed(2);
});

// Full Name client-side validation
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    const fullName = this.customer_name.value.trim();
    if (/\d/.test(fullName)) {
        alert("❌ Full Name cannot contain numbers.");
        e.preventDefault();
        return false;
    }
});
</script>

</body>
</html>
