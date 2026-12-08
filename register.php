<?php
require 'auth.php';
require 'database.php';
if (!empty($_SESSION['user_id'])) { header('Location: ' . ($_SESSION['role'] === 'admin' ? 'admin.php' : 'cart.php')); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $username = post('username');
    $password = (is_string($_POST['password'] ?? null) ? $_POST['password'] : '');
    if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username) || (strlen($password) < 12 || strlen($password) > 72 || strpos($password, "\0") !== false)) {
        $error = 'Username must be 3+ letters/numbers; password must be 12–72 bytes.';
    } else {
        try {
            $stmt = $db->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, 'customer')");
            $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
            header('Location: login.php'); exit;
        } catch (PDOException $e) {
            $error = 'Username already in use or unable to create account.';
        }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Register</title><link rel="stylesheet" href="style.css"></head><body>
<header><h1>PC Parts Hub</h1></header><main><section class="login-container"><h2>Create Customer Account</h2>
<p class="login-message"><?= h($error) ?></p><form method="post">
<input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
<label>Username</label><input type="text" name="username" required minlength="3" maxlength="50">
<label>Password (12+ characters)</label><input type="password" name="password" required minlength="12" maxlength="72" autocomplete="new-password">
<button type="submit">Register</button></form><p><a href="login.php">Back to login</a></p>
</section></main></body></html>
