<?php
// Shows one-time messages (like "Item added to cart."), then forgets them.
if (!empty($_SESSION['flash'])): ?>
    <p class="flash"><?= htmlspecialchars($_SESSION['flash']) ?></p>
<?php
    unset($_SESSION['flash']);
endif;

if (!empty($_SESSION['flash_error'])): ?>
    <p class="flash flash_error"><?= htmlspecialchars($_SESSION['flash_error']) ?></p>
<?php
    unset($_SESSION['flash_error']);
endif;