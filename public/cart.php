<?php
// ============================================================
// public/cart.php: Lab 3 shopping cart page
// Shows what is in the cart, lets the visitor change quantities,
// remove items, and shows the total price.
// ============================================================
require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/services/cartService.php';

// ---- Logic: ask the cart for its items (this also starts the session) ----
$cart  = new cartService($pdo);
$items = $cart->getItems();

// Total = sum of every line's subtotal (quantity x price)
$total = array_sum(array_column($items, 'subtotal'));

// ---- Page ----
include_once __DIR__ . '/../src/views/Navbar.php';
?>
<link rel="stylesheet" href="assets/cart.css">

<?php include __DIR__ . '/../src/views/flash.php'; ?>

<h1>Shopping Cart</h1>
<p>Name: Srishti Paudel | Lab No. 3 | Roll No. 05</p>

<?php if (empty($items)): ?>

    <p class="cart_empty">Your cart is empty.</p>
    <p class="cart_empty"><a href="products.php">Continue shopping</a></p>

<?php else: ?>

    <table class="cart_table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <?php $img = !empty($item['image']) ? $item['image'] : 'assets/images/logo.png'; ?>
            <tr>
                <td class="cart_product">
                    <img src="<?= htmlspecialchars($img) ?>" alt="" width="60" height="70">
                    <span><?= htmlspecialchars($item['name']) ?></span>
                </td>
                <td>$<?= number_format($item['price'], 2) ?></td>
                <td>
                    <!-- Change quantity: sent with POST to cart_action.php -->
                    <form method="post" action="cart_action.php" class="qty_form">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="product_id" value="<?= (int)$item['product_id'] ?>">
                        <input type="hidden" name="back" value="cart.php">
                        <input type="number" name="quantity" value="<?= (int)$item['quantity'] ?>"
                               min="1" max="<?= (int)$item['stock'] ?>">
                        <button type="submit">Update</button>
                    </form>
                </td>
                <td>$<?= number_format($item['subtotal'], 2) ?></td>
                <td>
                    <!-- Remove this item -->
                    <form method="post" action="cart_action.php">
                        <input type="hidden" name="action" value="remove">
                        <input type="hidden" name="product_id" value="<?= (int)$item['product_id'] ?>">
                        <input type="hidden" name="back" value="cart.php">
                        <button type="submit" class="remove_btn">Remove</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="cart_total_label">Total</td>
                <td colspan="2" class="cart_total">$<?= number_format($total, 2) ?></td>
            </tr>
        </tfoot>
    </table>

    <p class="cart_links"><a href="products.php">Continue shopping</a></p>

<?php endif; ?>

<?php
include_once __DIR__ . '/../src/views/footer.php';
?>