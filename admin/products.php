<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

// Lấy danh sách sản phẩm
$sql = "SELECT p.id, p.name, p.price, c.name AS category, p.created_at
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        ORDER BY p.id DESC";
$products = $conn->query($sql);
?>

<?php include 'includes/admin_header.php'; ?>

<div class="container text-white my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📦 Product Management</h2>
        <a href="add_product.php" class="btn btn-success">➕ Add Product</a>
    </div>

    <table class="table table-dark table-bordered table-hover">
        <thead class="table-secondary text-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price (₫)</th>
                <th>Category</th>
                <th>Added At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $products->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= number_format($row['price']) ?>₫</td>
                    <td><?= htmlspecialchars($row['category']) ?></td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <a href="edit_product.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">✏️ Edit</a>
                        <a href="delete_product.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')">🗑️ Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
