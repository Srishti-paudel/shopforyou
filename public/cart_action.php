<?php
// HTML for ONE product card. Expects the variable $p (one product row).
$img = !empty($p['image']) ? $p['image'] : 'assets/images/logo.png';

// Where to return after adding: this same page, with its category/search kept
$back = 'products.php' . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '');
?>
<div class="products">
    <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($p['name']) ?>" width="220" height="260">
    <p class="product_title"><?= htmlspecialchars($p['name']) ?></p>
    <p class="product_category"><?= htmlspecialchars($p['category_name']) ?></p>
    <p class="product_price">$<?= number_format($p['price'], 2) ?></p>
    <p class="product_stock"><?= (int)$p['stock'] ?> in stock</p>

    <!-- Add to cart: a small form sent with POST to cart_action.php -->
    <form method="post" action="cart_action.php" class="add_form">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="product_id" value="<?= (int)$p['product_id'] ?>">
        <input type="hidden" name="back" value="<?= htmlspecialchars($back) ?>">
        <?php if ((int)$p['stock'] > 0): ?>
            <button type="submit">Add to cart</button>
        <?php else: ?>
            <button type="button" disabled>Out of stock</button>
        <?php endif; ?>
    </form>
</div>
