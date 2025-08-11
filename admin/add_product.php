<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

$success = '';
$error = '';

// Lấy danh sách danh mục (nếu có bảng categories)
$categories = $conn->query("SELECT id, name FROM categories");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = (float) $_POST['price'];
    $category_id = $_POST['category_id'];
    $description = trim($_POST['description']);

    if (empty($name) || $price <= 0 || empty($category_id)) {
        $error = "Please fill in all required fields.";
    } else {
        $stmt = $conn->prepare("INSERT INTO products (name, price, category_id, description, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("sdis", $name, $price, $category_id, $description);

        if ($stmt->execute()) {
            $success = "✅ Product added successfully!";
        } else {
            $error = "❌ Error adding product.";
        }
    }
}
?>

<?php include 'includes/admin_header.php'; ?>

<div class="container text-white my-5">
    <h2>➕ Add Product</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control bg-dark text-white" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Price (₫)</label>
            <input type="number" step="0.01" name="price" class="form-control bg-dark text-white" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select bg-dark text-white" required>
                <option value="">-- Select Category --</option>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control bg-dark text-white"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Add Product</button>
        <a href="products.php" class="btn btn-secondary ms-2">← Back</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
