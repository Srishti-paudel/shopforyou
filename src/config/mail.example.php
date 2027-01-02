<?php
// TEMPLATE for the email settings. To use real sending:
// 1. Copy this file to src/config/mail.php (mail.php is NOT committed, it holds your password).
// 2. Fill in the values from Mailtrap: Inbox -> SMTP Settings -> PHPMailer.
//
// driver 'log'  : no email is sent. Each email is written to src/storage/mail.log.
//                 Also used when mail.php does not exist.
// driver 'smtp' : real sending through the SMTP server below (Mailtrap sandbox).
return [
    'driver'     => 'log',

    'host'       => 'sandbox.smtp.mailtrap.io',   // copy from Mailtrap
    'port'       => 2525,
    'username'   => 'PASTE_MAILTRAP_USERNAME',
    'password'   => 'PASTE_MAILTRAP_PASSWORD',

    'from_email' => 'hello@myshop.test',
    'from_name'  => 'MyShop',
];