<?php
// src/views/Navbar.php: the top of every page (head + menu)
require_once __DIR__ . '/../session.php';
start_session();                                   // before any HTML is printed

$base      = $base ?? '';                          // '' for pages in public/
$cartCount = array_sum($_SESSION['cart'] ?? []);   // the number shown next to "Cart"
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>shopforyou</title>
    <link rel="stylesheet" href="<?= $base ?>assets/style.css">
    <link rel="stylesheet" href="<?= $base ?>assets/register.css">
    <link rel="stylesheet" href="<?= $base ?>assets/shop.css">
</head>

<body>

    <div class="navbar">
        <div class="logo">
            <img src="<?= $base ?>assets/images/logo.png" alt="shopforyou"/>
        </div>

        <div class="menu">
            <a href="<?= $base ?>index.php">Home</a>
            <a href="<?= $base ?>about.html">About</a>
            <a href="<?= $base ?>contact.html">Contact</a>
            <a href="<?= $base ?>products.php">Products</a>
            <a href="<?= $base ?>cart.php">Cart (<?= (int)$cartCount ?>)</a>
        </div>

             <div class="auth">
            <?php if (!empty($_SESSION['user'])): ?>
                <span class="hello">Hello, <?= htmlspecialchars($_SESSION['user']['username']) ?></span>
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <a href="<?= $base ?>admin/dashboard.php">Admin</a>
                <?php endif; ?>
                <form method="post" action="<?= $base ?>logout.php" class="logout_form">
                    <button type="submit">Logout</button>
                </form>
            <?php else: ?>
                <a href="<?= $base ?>login.php">Login</a>
                <a href="<?= $base ?>Register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>