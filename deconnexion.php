<?php
require_once __DIR__ . '/includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

exigerCsrf();
$_SESSION = array();
$parametresCookie = session_get_cookie_params();
setcookie(session_name(), '', array(
    'expires' => time() - 3600,
    'path' => $parametresCookie['path'],
    'domain' => $parametresCookie['domain'],
    'secure' => $parametresCookie['secure'],
    'httponly' => true,
    'samesite' => 'Lax'
));
session_destroy();
header('Location: index.php');
exit;
