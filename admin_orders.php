<?php
require 'auth.php'; require_role('admin'); require 'database.php'; require 'layout.php';
$next=['shipping'=>['pending'=>'shipped','shipped'=>'delivered'],'pickup'=>['pending'=>'ready for pickup','ready for pickup'=>'picked up']]; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    check_csrf();$id=positive_id(post('id'));$status=post('status');
    $stmt=$db->prepare('SELECT status,fulfillment FROM orders WHERE id=?');$stmt->execute([$id?:0]);$order=$stmt->fetch();
    if($order && ($next[$order['fulfillment']][$order['status']]??null)===$status){
        $stmt=$db->prepare('UPDATE orders SET status=? WHERE id=? AND status=?');$stmt->execute([$status,$id,$order['status']]);flash($stmt->rowCount()?'Order status updated.':'Order already changed.');header('Location: admin_orders.php');exit;
    }else $error='Invalid status change.';
}
$orders=$db->query('SELECT o.*,u.username FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC')->fetchAll();$lines=$db->prepare('SELECT * FROM order_items WHERE order_id=? ORDER BY product_id');
page_start('Admin orders',true); ?>
<h2>Manage Orders</h2><?php flash(); ?><p class="error"><?= h($error) ?></p><?php if(!$orders): ?><p>No orders yet.</p><?php endif; ?>
<?php foreach($orders as $o):$lines->execute([$o['id']]);$status=$next[$o['fulfillment']][$o['status']]??null; ?><section class="panel order"><h3>Order #<?= h($o['id']) ?> <span class="status"><?= h(ucfirst($o['status'])) ?></span></h3><p><?= h($o['created_at']) ?> &bull; <?= h($o['username']) ?> &bull; <?= money($o['total']) ?></p><p><?= h($o['customer_name']) ?> / <?= h($o['email']) ?> / <?= h(ucfirst($o['fulfillment'])) ?></p><?php if($o['address']): ?><p><?= h($o['address']) ?></p><?php endif; ?><table><thead><tr><th>Product</th><th>Quantity</th><th>Unit price</th></tr></thead><tbody><?php foreach($lines->fetchAll() as $line): ?><tr><td><?= h($line['product_name']) ?></td><td><?= h($line['quantity']) ?></td><td><?= money($line['unit_price']) ?></td></tr><?php endforeach; ?></tbody></table><?php if($status): ?><form method="post"><?php csrf_field(); ?><input type="hidden" name="id" value="<?= h($o['id']) ?>"><button name="status" value="<?= h($status) ?>">Mark <?= h($status) ?></button></form><?php endif; ?></section><?php endforeach; page_end(); ?>
