<?php
// public/admin/dashboard.php: administrators only (Lab 4)
require_once __DIR__ . '/../../src/config/db.php';
require_once __DIR__ . '/../../src/services/AuthService.php';
require_once __DIR__ . '/../../src/repositories/AdminRepository.php';

$auth = new AuthService($pdo);
$auth->requireAdmin();                    // customers and visitors never get past this line

$admin  = new AdminRepository($pdo);
$counts = $admin->counts();
$orders = $admin->recentOrders(10);
$users  = $admin->allUsers();

$base = '../';                            // this page is one folder deeper than the others
include_once __DIR__ . '/../../src/views/Navbar.php';
?>
<div class="page">
<?php include __DIR__ . '/../../src/views/flash.php'; ?>

<h1>Admin Dashboard</h1>
<p>Name: Srishti Paudel | Lab No. 4 | Roll No. 05</p>

<div class="stat_row">
    <div class="stat"><span><?= $counts['users'] ?></span> users</div>
    <div class="stat"><span><?= $counts['products'] ?></span> products</div>
    <div class="stat"><span><?= $counts['orders'] ?></span> orders</div>
    <div class="stat"><span>$<?= number_format($counts['revenue'], 2) ?></span> order total</div>
</div>

<h2>Recent orders</h2>
<table class="cart_table">
    <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($orders as $o): ?>
        <tr>
            <td>#<?= (int)$o['order_id'] ?></td>
            <td><?= htmlspecialchars($o['username']) ?></td>
            <td>$<?= number_format($o['total_amount'], 2) ?></td>
            <td><?= htmlspecialchars($o['status']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h2>Users</h2>
<table class="cart_table">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr></thead>
    <tbody>
    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= (int)$u['user_id'] ?></td>
            <td><?= htmlspecialchars($u['username']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['role']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php
include_once __DIR__ . '/../../src/views/footer.php';