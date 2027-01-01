<?php
// public/register_process.php: receives the Register form (POST)
require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/services/AuthService.php';

$auth = new AuthService($pdo);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Register.php');
    exit;
}

$errors = $auth->register(
    $_POST['username'] ?? '',
    $_POST['email'] ?? '',
    $_POST['password'] ?? '',
    $_POST['confirm_password'] ?? '',
    isset($_POST['terms'])
);

if ($errors) {
    // Back to the form, with the messages and what the visitor typed (never the password)
    $_SESSION['form_errors'] = $errors;
    $_SESSION['old'] = ['username' => trim($_POST['username'] ?? ''), 'email' => trim($_POST['email'] ?? '')];
    header('Location: Register.php');
    exit;
}

$_SESSION['flash'] = 'Account created. Please log in.';
header('Location: login.php');
exit;