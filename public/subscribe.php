<?php
// public/subscribe.php: receives the newsletter box (POST)
require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/session.php';
require_once __DIR__ . '/../src/services/NewsletterService.php';

start_session();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = (new NewsletterService($pdo, make_mailer()))->subscribe($_POST['email'] ?? '');

    $messages = [
        'subscribed'  => ['ok',  'Thank you for subscribing! A welcome email is on its way.'],
        'exists'      => ['err', 'This email is already subscribed.'],
        'invalid'     => ['err', 'Please enter a valid email address.'],
        'mail_failed' => ['ok',  'You are subscribed, but the welcome email could not be sent right now.'],
    ];
    $_SESSION['newsletter_msg'] = $messages[$result];
}

// Back to the page the visitor came from (only our own public pages are allowed)
$back = $_POST['back'] ?? 'index.php';
if (!preg_match('/^(index|products|cart|login|Register|orders)\.php$/', $back)) {
    $back = 'index.php';
}
header('Location: ' . $back . '#newsletter');
exit;