<?php
include 'includes/db.php';
include 'includes/header.php';

// Lấy sản phẩm từ DB (giới hạn 3)
$sql = "SELECT p.id, p.name, p.descriptions AS description, p.price, i.image_url
        FROM products p
        LEFT JOIN product_images i ON p.id = i.product_id
        LIMIT 3";

$result = $conn->query($sql);
?>

<!-- Banner Section -->
<div class="container-fluid p-5 text-white text-center banner">
    <h1 class="display-4 fw-bold">Mystery Box Store</h1>
    <p class="lead">Discover your surprise in style</p>
</div>

<!-- Product Boxes -->
<div class="container py-5">
    <div class="row g-4 text-white">
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="col-md-4">
                <div class="card bg-dark text-white border-0 shadow h-100">
                    <div class="ratio ratio-4x3">
                        <img src="/MysteryBoxStore/<?= $row['image_url'] ?>" 
                             class="card-img-top img-fluid" 
                             alt="<?= htmlspecialchars($row['name']) ?>" 
                             style="object-fit: cover;">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
                        <p class="card-text"><?= htmlspecialchars($row['description']) ?></p>
                        <p class="card-text fw-bold">$<?= number_format($row['price'], 2) ?></p>
                        <a href="add_to_cart.php?id=<?= $row['id'] ?>" class="btn btn-outline-light mt-auto w-100">
                            Buy Now
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
