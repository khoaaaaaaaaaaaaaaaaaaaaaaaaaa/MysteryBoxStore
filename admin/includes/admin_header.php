<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Panel - MysteryBoxStore</title>
  <link rel="icon" href="../assets/images/logo.png" type="image/png" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
  <style>
    body {
      background-color: #111;
      font-family: 'Segoe UI', sans-serif;
      color: #fff;
    }

    .navbar {
      background-color: #000;
      box-shadow: 0 4px 6px rgba(0,0,0,0.3);
    }

    .navbar-brand {
      font-weight: bold;
      color: #fff !important;
      font-size: 1.4rem;
    }

    .nav-link {
      color: #ccc !important;
      margin-right: 15px;
    }

    .nav-link:hover {
      color: #fff !important;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg px-4">
  <a class="navbar-brand" href="dashboard.php">MysteryBoxStore Admin</a>
  <div class="collapse navbar-collapse justify-content-end">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
      <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
      <li class="nav-item"><a class="nav-link" href="users.php">Users</a></li>
      <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
    </ul>
  </div>
</nav>
