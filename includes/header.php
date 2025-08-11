<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MysteryBoxStore</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="icon" href="assets/images/logo.png" type="image/png">
    <style>
        body {
            background-color: #111;
            font-family: 'Segoe UI', sans-serif;
        }
        .navbar {
            background-color: #000;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
        }
        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }
        .navbar-brand span {
            font-size: 1.4rem;
            font-weight: bold;
            color: #fff;
        }
        .nav-link {
            color: #bbb !important;
            margin-right: 15px;
        }
        .nav-link:hover {
            color: #fff !important;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg px-4">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
        <img src="assets/images/logo.png" alt="Logo">
        <span>MysteryBoxStore</span>
    </a>
    <div class="collapse navbar-collapse justify-content-end">
        <ul class="navbar-nav">
            <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
            <li class="nav-item"><a href="contact.php" class="nav-link">Contact</a></li>

            <?php if (!isset($_SESSION['user_id'])): ?>
                <li class="nav-item"><a href="login.php" class="nav-link">Login</a></li>
                <li class="nav-item"><a href="register.php" class="nav-link">Register</a></li>
            <?php else: ?>
                <li class="nav-item"><a href="profile.php" class="nav-link">Profile</a></li>
                <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
            <?php endif; ?>

            <li class="nav-item"><a href="cart.php" class="nav-link">Cart</a></li>
        </ul>
    </div>
</nav>
