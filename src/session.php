<?php

function start_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        session_set_cookie_params([
            'lifetime' => 0,          // forgotten when the browser closes
            'path'     => '/',
            'secure'   => $secure,
            'httponly' => true,       // JavaScript cannot read the cookie
            'samesite' => 'Lax',      // not sent with requests from other sites
        ]);
        session_start();
    }
}