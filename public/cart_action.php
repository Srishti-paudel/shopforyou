<?php
// public/cart_action.php: receives the cart buttons (add, update, remove).
// It shows nothing: it changes the cart, then sends the visitor back.
require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/services/CartService.php';

$cart = new CartService($pdo);

// Only act on a form sent with POST (typing the address does nothing)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action    = $_POST['action'] ?? '';
    $productId = (int)($_POST['product_id'] ?? 0);
    $quantity  = (int)($_POST['quantity'] ?? 1);

    if ($action === 'add') {
        $cart->add($productId, 1);
        $_SESSION['flash'] = 'Item added to cart.';
    } elseif ($action === 'update') {
        $cart->update($productId, $quantity);
        $_SESSION['flash'] = 'Cart updated.';
    } elseif ($action === 'remove') {
        $cart->remove($productId);
        $_SESSION['flash'] = 'Item removed from cart.';
    }
}

// Go back where the visitor came from. Only our own pages are allowed,
// so nobody can use this to send a visitor to another site.
$back = $_POST['back'] ?? 'cart.php';
if (!preg_match('/^(products|product|cart)\.php(\?[A-Za-z0-9_=&%.+-]*)?$/', $back)) {
    $back = 'cart.php';
}
header('Location: ' . $back);
exit;