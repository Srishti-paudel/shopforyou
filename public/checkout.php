<?php
// public/checkout.php: Lab 5 order checkout
require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/services/AuthService.php';
require_once __DIR__ . '/../src/services/CartService.php';
require_once __DIR__ . '/../src/services/OrderService.php';

$auth = new AuthService($pdo);
$auth->requireLogin();                 // only logged-in users can order

$cart   = new CartService($pdo);
$orders = new OrderService($pdo);
$userId = $auth->user()['id'];

// "Place order" button
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $_SESSION['last_order'] = $orders->placeOrder($userId, $_SESSION['cart']);
        $cart->clear();                // only after the order is saved
        header('Location: checkout.php?done=1');
    } catch (RuntimeException $e) {
        // PDOException is also a RuntimeException: do not show database details
        $_SESSION['flash_error'] = 'Checkout cancelled. ' .
            ($e instanceof PDOException ? 'Please try again.' : $e->getMessage());
        header('Location: cart.php');
    }
    exit;
}

$orderId = isset($_GET['done']) ? (int)($_SESSION['last_order'] ?? 0) : 0;
$receipt = $orderId ? $orders->getOrderLines($orderId, $userId) : [];
$items   = $receipt ? [] : $cart->getItems();

if (!$receipt && !$items) {
    header('Location: cart.php');
    exit;
}

include_once __DIR__ . '/../src/views/Navbar.php';
?>
<div class="page">
<h1><?= $receipt ? 'Order placed' : 'Checkout' ?></h1>
<p>Name: Srishti Paudel | Lab No. 5 | Roll No. 05</p>

<?php if ($receipt): ?>
    <p class="flash">Order #<?= $orderId ?> saved. Status: <?= htmlspecialchars($receipt[0]['status']) ?></p>
<?php endif; ?>

<table class="cart_table">
    <thead><tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th></tr></thead>
    <tbody>
    <?php $total = 0; ?>
    <?php foreach ($receipt ?: $items as $row): ?>
        <?php
        $price = $row['unit_price'] ?? $row['price'];
        $total += $price * $row['quantity'];
        ?>
        <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td>$<?= number_format($price, 2) ?></td>
            <td><?= (int)$row['quantity'] ?></td>
            <td>$<?= number_format($price * $row['quantity'], 2) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot><tr><td colspan="3" class="cart_total_label">Total</td>
        <td class="cart_total">$<?= number_format($total, 2) ?></td></tr></tfoot>
</table>

<?php if ($receipt): ?>
    <p class="note"><a href="products.php">Continue shopping</a></p>
<?php else: ?>
    <form method="post" action="checkout.php" class="qty_form note">
        <button type="submit">Place order</button>
        <a href="cart.php">Back to cart</a>
    </form>
<?php endif; ?>
</div>
<?php
include_once __DIR__ . '/../src/views/footer.php';