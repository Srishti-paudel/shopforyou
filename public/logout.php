<?php
// public/logout.php: ends the session (POST from the Logout button)
require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/services/AuthService.php';

$auth = new AuthService($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth->logout();
}
header('Location: login.php');
exit;