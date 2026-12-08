<?php
function page_start($title, $admin = false) { ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= h($title) ?> | PC Parts Hub</title><link rel="stylesheet" href="style.css"></head><body>
<header><h1>PC Parts Hub</h1><p><?= $admin ? 'Inventory & order management' : 'Computer parts and gaming hardware' ?></p></header>
<?php if (!empty($_SESSION['user_id'])): ?>
<nav><?php if ($admin): ?><a href="admin.php">Dashboard</a><a href="admin_orders.php">Orders</a><?php else: ?><a href="cart.php">Build List</a><a href="index.php">Browse Parts</a><a href="orders.php">My Orders</a><?php endif; ?>
<span>Signed in: <?= h($_SESSION['username']) ?></span><form method="post" action="logout.php"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><button>Logout</button></form></nav>
<?php endif; ?><main>
<?php }
function page_end() { ?></main><footer>PC Parts Hub &bull; CS 3311 semester project</footer></body></html><?php }
function csrf_field() { ?><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><?php }
function flash($message = null) {
    if ($message !== null) { $_SESSION['flash'] = $message; return; }
    if (isset($_SESSION['flash'])) { echo '<p class="notice">'.h($_SESSION['flash']).'</p>'; unset($_SESSION['flash']); }
}
