<?php
// Run from the command line only, after importing schema.sql.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Command line only.');
}

require __DIR__ . '/database.php';

$adminName = $argv[1] ?? 'storeowner';
if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $adminName)) {
    exit("Use a username with 3-50 letters, numbers or underscores.\n");
}

$stmt = $db->prepare('SELECT id FROM users WHERE username = ?');
$stmt->execute([$adminName]);
if ($stmt->fetch()) {
    exit("Username already exists. No account was changed.\n");
}

echo 'Enter a password (12-72 bytes; visible in terminal): ';
$adminPassword = rtrim(fgets(STDIN) ?: '', "\r\n");
if (strlen($adminPassword) < 12 || strlen($adminPassword) > 72) {
    exit("Password must be 12-72 bytes.\n");
}
echo 'Confirm password: ';
$confirmation = rtrim(fgets(STDIN) ?: '', "\r\n");
if ($adminPassword !== $confirmation) {
    exit("Passwords do not match. No account was created.\n");
}

$stmt = $db->prepare('INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)');
$stmt->execute([$adminName, password_hash($adminPassword, PASSWORD_DEFAULT), 'admin']);
echo "Administrator created. Log in as $adminName.\n";
