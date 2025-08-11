<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

// Khởi tạo cart nếu chưa có
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
$cart = $_SESSION['cart'];

// Cập nhật số lượng sản phẩm
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $id => $qty) {
        $qty = (int)$qty;
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id]['quantity'] = $qty;
        }
    }
    // Cập nhật lại biến $cart sau khi thay đổi session
    $cart = $_SESSION['cart'];
    header("Location: cart.php");
    exit;
}
?>

<div class="container my-5 text-white">
    <h2 class="text-center mb-4">🛒 My Cart</h2>

    <?php if (empty($cart)): ?>
        <div class="text-center">
            <p class="lead">Your cart is currently empty.</p>
            <a href="index.php" class="btn btn-outline-light mt-3">← Continue Shopping</a>
        </div>
    <?php else: ?>
        <form method="POST">
            <div class="table-responsive">
                <table class="table table-dark table-bordered align-middle text-center">
                    <thead class="table-light text-dark">
                        <tr>
                            <th>Product</th>
                            <th>Thumbnail</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $grandTotal = 0;
                        foreach ($cart as $productId => $item):
                            $name = htmlspecialchars($item['name']);
                            $price = floatval($item['price']);
                            $quantity = intval($item['quantity']);
                            $thumbnail = !empty($item['thumbnail']) ? htmlspecialchars($item['thumbnail']) : 'assets/images/default.jpg';

                            $subtotal = $price * $quantity;
                            $grandTotal += $subtotal;
                        ?>
                        <tr>
                            <td><?= $name ?></td>
                            <td>
                                <img src="<?= $thumbnail ?>" alt="thumb" width="80" class="rounded shadow">
                            </td>
                            <td>$<?= number_format($price, 2) ?></td>
                            <td>
                                <input type="number" name="quantity[<?= $productId ?>]"
                                       value="<?= $quantity ?>" min="1" class="form-control text-center">
                            </td>
                            <td>$<?= number_format($subtotal, 2) ?></td>
                            <td>
                                <a href="remove_from_cart.php?id=<?= $productId ?>" class="btn btn-sm btn-danger">Remove</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-secondary text-dark fw-bold">
                            <td colspan="4" class="text-end">Grand Total</td>
                            <td colspan="2">$<?= number_format($grandTotal, 2) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="index.php" class="btn btn-outline-light">← Continue Shopping</a>
                <div>
                    <button type="submit" name="update_cart" class="btn btn-info me-2">Update Cart</button>
                    <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
