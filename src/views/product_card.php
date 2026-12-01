<?php

$img = !empty($p['image']) ? $p['image'] : '../../public/assets/images/logo.png';
?>
<div class="products">
    <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($p['name']) ?>" width="220" height="260">
    <p class="product_title"><?= htmlspecialchars($p['name']) ?></p>
    <p class="product_category"><?= htmlspecialchars($p['category_name']) ?></p>
    <p class="product_price">$<?= number_format($p['price'], 2) ?></p>
    <p class="product_stock"><?= (int)$p['stock'] ?> in stock</p>
</div>