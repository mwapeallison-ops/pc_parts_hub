<?php
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_set_cookie_params([
    'httponly' => true, 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax', 'path' => '/'
]);
session_start();
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function require_role($role) {
    if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
    if (($_SESSION['role'] ?? '') !== $role) { http_response_code(403); exit('Access denied. <a href="login.php">Return to your account</a>'); }
}
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function check_csrf() {
    if (!is_string($_POST['csrf'] ?? null) || !hash_equals(csrf_token(), $_POST['csrf'])) {
        http_response_code(403); exit('Invalid form request. Reload the page.');
    }
}
function post($key) { return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : ''; }
function positive_id($value) { return filter_var($value, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]); }
function money($amount) { return '$' . number_format((float)$amount, 2); }
function cents($price) { return (int)round((float)$price * 100); }
function decimal_price($cents) { return sprintf('%d.%02d', intdiv($cents,100), $cents % 100); }
