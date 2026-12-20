<?php
session_start();

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $cookieOptions = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $cookieOptions['path'], $cookieOptions['domain'], $cookieOptions['secure'], $cookieOptions['httponly']);
}

session_destroy();
header('Location: index.php');
exit;
