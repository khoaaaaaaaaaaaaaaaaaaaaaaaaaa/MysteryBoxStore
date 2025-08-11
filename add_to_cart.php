<?php
session_start();
include 'includes/db.php';

$id = $_GET['id'] ?? 0;

$query = $conn->prepare("SELECT p.id, p.name, p.price, i.image_url
                         FROM products p
                         LEFT JOIN product_images i ON p.id = i.product_id
                         WHERE p.id = ?");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 1) {
    $product = $result->fetch_assoc();

    $thumbnail = !empty($product['image_url']) ? 'MysteryBoxStore/' . $product['image_url'] : 'assets/images/default.jpg';

    if (!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = [
            'name' => $product['name'],
            'price' => floatval($product['price']),
            'quantity' => 1,
            'thumbnail' => $thumbnail
        ];
    } else {
        $_SESSION['cart'][$id]['quantity'] += 1;
    }
}

header("Location: cart.php");
exit;
