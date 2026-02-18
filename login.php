<?php
session_start();
include 'db.php'; // PDO connection

$error = "";
$success = "";

// Redirect logged-in users
if (isset($_SESSION['role'])) {
    switch ($_SESSION['role']) {
        case 'admin': header("Location: admin/dashboard.php"); exit();
        case 'dispatch': header("Location: dispatch_dashboard.php"); exit();
        case 'sales_admin': header("Location: sales/dashboard.php"); exit();
        case 'customer': header("Location: customer_dashboard.php"); exit();
    }
}

// Handle Login
if (isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $stmt = $pdo->prepare("SELECT id, name, email, password, role FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            switch ($user['role']) {
                case 'admin': header("Location: admin/dashboard.php"); exit();
                case 'dispatch': header("Location: dispatch_dashboard.php"); exit();
                case 'sales_admin': header("Location: sales/dashboard.php"); exit();
                case 'customer': header("Location: customer_dashboard.php"); exit();
            }
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "Please enter both email and password.";
    }
}

// Handle Registration
if (isset($_POST['register'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    if ($name && $email && $password && $confirm_password) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email address.";
        } elseif ($password !== $confirm_password) {
            $error = "Passwords do not match.";
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
            $stmt->execute(['email' => $email]);
            if ($stmt->rowCount() > 0) {
                $error = "Email already registered.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, created_at) VALUES (:name, :email, :password, 'customer', NOW())");
                $stmt->execute([
                    'name' => $name,
                    'email' => $email,
                    'password' => $password
                ]);
                $success = "Registration successful! You can now log in.";
            }
        }
    } else {
        $error = "All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login / Register</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
* {margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif;}
body {
    background: #fff;
    color: #8B0000;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    flex-direction: column;
}

/* Banner at top */
.banner {
    width: 100%;
    background: #8B0000;
    color: white;
    text-align: center;
    padding: 15px 0;
    font-size: 1.8rem;
    font-weight: 600;
    letter-spacing: 1px;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 10;
}

/* Main container */
.container {
    margin-top: 120px;
    width: 100%;
    max-width: 400px;
}

/* Form boxes */
.box {
    background: #ffffff;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    border: 1px solid #ddd;
}

/* Headings */
h2 {
    font-size: 1.8rem;
    color: #8B0000;
    margin-bottom: 20px;
    text-align: center;
}

/* Inputs */
input[type=text],
input[type=email],
input[type=password] {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: 1px solid #8B0000;
    border-radius: 8px;
    outline: none;
    color: #8B0000;
    font-size: 14px;
    background-color: #fff;
}
input::placeholder {
    color: #a05252;
}

/* Buttons */
button {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    background: #8B0000;
    border: none;
    color: white;
    font-size: 16px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}
button:hover {
    background: #600000;
    transform: scale(1.05);
}

/* Messages */
.error {
    color: #b22222;
    font-size: 0.9rem;
    margin-bottom: 15px;
    text-align: center;
}
.success {
    color: #006400;
    font-size: 0.9rem;
    margin-bottom: 15px;
    text-align: center;
}

/* Toggle link */
.toggle-link {
    color: #8B0000;
    text-decoration: none;
    cursor: pointer;
    text-align: center;
    display: block;
    margin-top: 15px;
    font-weight: 500;
}
.toggle-link:hover {
    text-decoration: underline;
}

/* Hide register form by default */
#registerForm {display:none;}
</style>
</head>
<body>

<div class="banner">ELECTRICAL SUPPLIES STORE</div>

<div class="container">
    <!-- Login Form -->
    <div class="box" id="loginForm">
        <h2>Login</h2>
        <?php if($error && !isset($_POST['register'])): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <?php if($success): ?><p class="success"><?= htmlspecialchars($success) ?></p><?php endif; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
        <span class="toggle-link" onclick="toggleForms()">Don't have an account? Register</span>
    </div>

    <!-- Register Form -->
    <div class="box" id="registerForm">
        <h2>Register</h2>
        <?php if($error && isset($_POST['register'])): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <button type="submit" name="register">Register</button>
        </form>
        <span class="toggle-link" onclick="toggleForms()">Already have an account? Login</span>
    </div>
</div>

<script>
function toggleForms() {
    const login = document.getElementById('loginForm');
    const register = document.getElementById('registerForm');
    if (login.style.display === 'none') {
        login.style.display = 'block';
        register.style.display = 'none';
    } else {
        login.style.display = 'none';
        register.style.display = 'block';
    }
}
</script>

</body>
</html>
