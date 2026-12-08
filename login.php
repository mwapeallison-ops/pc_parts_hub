<?php
require 'auth.php';
require 'database.php';
if (!empty($_SESSION['user_id'])) {
    header('Location: ' . (($_SESSION['role'] ?? '') === 'admin' ? 'admin.php' : 'cart.php')); exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $username = post('username');
    $password = (is_string($_POST['password'] ?? null) ? $_POST['password'] : '');
    $stmt = $db->prepare('SELECT id, username, password_hash, role FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && strlen($password) <= 72 && strpos($password, "\0") === false && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        unset($_SESSION['csrf']);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header('Location: ' . ($user['role'] === 'admin' ? 'admin.php' : 'cart.php')); exit;
    }
    $error = 'Invalid username or password.';
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login - PC Parts Hub</title><link rel="stylesheet" href="style.css"></head><body>
<header><h1>PC Parts Hub</h1><p>Sign in to access the store</p></header>
<main><section class="login-container"><h2>Login</h2>
<p class="login-message"><?= h($error) ?></p>
<form method="post"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
<label for="username">Username</label><input id="username" type="text" maxlength="50" name="username" required autocomplete="username">
<label for="password">Password</label><input id="password" type="password" name="password" maxlength="72" required autocomplete="current-password">
<button type="submit">Login</button></form>
<p>New customer? <a href="register.php">Create an account</a></p>
</section></main></body></html>
