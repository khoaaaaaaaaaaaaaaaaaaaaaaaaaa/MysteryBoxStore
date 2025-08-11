<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

// Kiểm tra ID sản phẩm hợp lệ
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("❌ Invalid product ID.");
}

$id = (int) $_GET['id'];

// Kiểm tra sản phẩm tồn tại
$check = $conn->prepare("SELECT id FROM products WHERE id = ?");
$check->bind_param("i", $id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows === 0) {
    die("❌ Product not found.");
}

// Tiến hành xoá
$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // Thành công → quay về trang danh sách và hiển thị thông báo
    header("Location: products.php?deleted=1");
    exit;
} else {
    echo "❌ Failed to delete product.";
}
?>
