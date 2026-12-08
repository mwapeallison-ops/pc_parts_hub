<?php
require 'auth.php'; require_role('customer'); require 'database.php'; require 'layout.php';
$stmt=$db->prepare('SELECT * FROM orders WHERE user_id=? ORDER BY id DESC'); $stmt->execute([$_SESSION['user_id']]); $orders=$stmt->fetchAll();
$lines=$db->prepare('SELECT * FROM order_items WHERE order_id=? ORDER BY product_id');
page_start('My orders'); ?>
<h2>My Orders</h2><?php flash(); ?>
<?php if (!$orders): ?><p>No orders yet. <a href="index.php">Browse products</a></p><?php endif; ?>
<?php foreach($orders as $order): $lines->execute([$order['id']]); ?>
<section class="panel order"><h3>Order #<?= h($order['id']) ?> <span class="status"><?= h(ucfirst($order['status'])) ?></span></h3><p><?= h($order['created_at']) ?> &bull; <?= h(ucfirst($order['fulfillment'])) ?> &bull; <?= money($order['total']) ?></p>
<p><?= h($order['customer_name']) ?><?php if($order['fulfillment']==='shipping'): ?> &mdash; <?= h($order['address']) ?><?php endif; ?></p>
<table><thead><tr><th>Product</th><th>Quantity</th><th>Unit price</th></tr></thead><tbody><?php foreach($lines->fetchAll() as $line): ?><tr><td><?= h($line['product_name']) ?></td><td><?= h($line['quantity']) ?></td><td><?= money($line['unit_price']) ?></td></tr><?php endforeach; ?></tbody></table></section>
<?php endforeach; page_end(); ?>
