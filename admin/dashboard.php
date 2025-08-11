<?php
require_once '../includes/db.php';
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Truy vấn số lượng
$userCount = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$productCount = $conn->query("SELECT COUNT(*) FROM products")->fetch_row()[0];
$orderCount = $conn->query("SELECT COUNT(*) FROM orders")->fetch_row()[0];
?>

<?php include 'includes/admin_header.php'; ?>

<div class="container my-5 text-white">
    <h2 class="mb-4">👋 Welcome, <?= htmlspecialchars($_SESSION['admin_name']) ?></h2>

    <div class="row g-4">
        <!-- Users -->
        <div class="col-md-4">
            <div class="card bg-dark border border-secondary shadow h-100">
                <div class="card-body text-center"style="color: #f5f5f5;>
                    <h5 class="card-title">👥 Users</h5>
                    <p class="display-6"><?= $userCount ?></p>
                    <a href="users.php" class="btn btn-outline-light btn-sm">Manage Users</a>
                </div>
            </div>
        </div>
        <!-- Products -->
        <div class="col-md-4">
            <div class="card bg-dark border border-secondary shadow h-100">
            <div class="card-body text-center" style="color: #f5f5f5;">
                <h5 class="card-title">🎁 Products</h5>
                <p class="display-6"><?= $productCount ?></p>
                <a href="products.php" class="btn btn-outline-light btn-sm">Manage Products</a>
            </div>
            </div>
        </div>
        <!-- Orders -->
        <div class="col-md-4">
            <div class="card bg-dark border border-secondary shadow h-100">
                <div class="card-body text-center" style="color: #f5f5f5;>
                    <h5 class="card-title">📦 Orders</h5>
                    <p class="display-6"><?= $orderCount ?></p>
                    <a href="orders.php" class="btn btn-outline-light btn-sm">View Orders</a>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5 text-end">
        <a href="logout.php" class="btn btn-danger btn-sm">🔓 Logout</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
