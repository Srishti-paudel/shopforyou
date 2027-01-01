<?php
// public/login_process.php: receives the Login form (POST)
require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/services/AuthService.php';

$auth = new AuthService($pdo);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '' || !$auth->login($email, $password)) {
    // One message for "no such email" and "wrong password", so nobody can find out which emails exist
    $_SESSION['flash_error'] = 'Invalid email or password.';
    header('Location: login.php');
    exit;
}

header('Location: ' . $auth->afterLoginPage());
exit;