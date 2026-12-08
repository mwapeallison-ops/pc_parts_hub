<?php
require 'auth.php'; require_role('customer'); require 'database.php'; require 'cart_functions.php'; require 'compatibility.php'; require 'layout.php';
$user = $_SESSION['user_id']; $error = '';
$name=post('name'); $email=post('email'); $method=post('fulfillment') ?: 'pickup'; $address=post('address');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    try {
        if (!$name || strlen($name)>100 || strlen($email)>150 || !filter_var($email,FILTER_VALIDATE_EMAIL) || !in_array($method,['shipping','pickup'],true) || ($method==='shipping' && (!$address || strlen($address)>300))) throw new DomainException('Check your contact and delivery details.');
        $db->beginTransaction(); lock_user($db,$user);
        // Lock inventory before checking prices and stock to prevent overselling.
        $rows=cart_rows($db,$user,true);
        if (!$rows) throw new DomainException('Your build list is empty.');
        $reason=compatibility_error($rows);
        if ($reason) throw new DomainException($reason);
        foreach ($rows as $row) if (!$row['active'] || $row['quantity']>$row['stock']) throw new DomainException('Stock changed for '.$row['name'].'. Update your cart.');
        if (cart_total($rows) > 999999999999) throw new DomainException('Order total exceeds the supported limit. Reduce the cart quantity.');
        $total=decimal_price(cart_total($rows));
        if (post('expected_total') !== $total) throw new DomainException('Your cart total changed. Review the new amount before placing the order.');
        $stmt=$db->prepare('INSERT INTO orders(user_id,customer_name,email,fulfillment,address,total) VALUES (?,?,?,?,?,?)');
        $stmt->execute([$user,$name,$email,$method,$method==='shipping'?$address:'',$total]);
        $order=$db->lastInsertId();
        $line=$db->prepare('INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price) VALUES (?,?,?,?,?)');
        $stock=$db->prepare('UPDATE products SET stock=stock-? WHERE id=? AND stock>=?');
        foreach ($rows as $row) {
            $line->execute([$order,$row['id'],$row['name'],$row['quantity'],$row['price']]);
            $stock->execute([$row['quantity'],$row['id'],$row['quantity']]);
            if ($stock->rowCount()!==1) throw new DomainException('Stock changed. Please try again.');
        }
        $stmt=$db->prepare('DELETE FROM cart_items WHERE user_id=?'); $stmt->execute([$user]);
        $db->commit(); flash('Order #'.$order.' placed successfully. No online payment was collected.'); header('Location: orders.php'); exit;
    } catch (Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        $error=$e instanceof DomainException?$e->getMessage():'Could not place order. Please try again.';
    }
}
$rows=cart_rows($db,$user); $reason=compatibility_error($rows); page_start('Checkout'); ?>
<h2>Checkout</h2><p class="error" role="alert"><?= h($error) ?></p>
<?php if (!$rows): ?><p>Your build list is empty. <a href="index.php">Return to store</a></p><?php elseif ($reason): ?><p class="error"><?= h($reason) ?></p><p><a href="cart.php">Return to build list to fix the issue</a></p><?php else: ?>
<section class="panel"><h3>Order summary</h3><table><thead><tr><th>Product</th><th>Quantity</th><th>Subtotal</th></tr></thead><tbody><?php foreach($rows as $row): ?><tr><td><?= h($row['name']) ?></td><td><?= h($row['quantity']) ?></td><td><?= money($row['price']*$row['quantity']) ?></td></tr><?php endforeach; ?></tbody></table><h3>Total: <?= money(cart_total($rows)/100) ?></h3><p>Class project: no online payment, tax or shipping charge is collected.</p></section>
<form class="panel form" method="post"><?php csrf_field(); ?><input type="hidden" name="expected_total" value="<?= h(decimal_price(cart_total($rows))) ?>">
<label>Full name<input name="name" required maxlength="100" value="<?= h($name) ?>"></label>
<label>Email<input type="email" name="email" required maxlength="150" value="<?= h($email) ?>"></label>
<label>Fulfillment<select id="fulfillment" name="fulfillment"><option value="pickup" <?= $method==='pickup'?'selected':'' ?>>In-store pickup</option><option value="shipping" <?= $method==='shipping'?'selected':'' ?>>Shipping</option></select></label>
<label id="address-label">Shipping address<textarea id="address" name="address" maxlength="300" rows="3"><?= h($address) ?></textarea></label>
<button>Place order</button> <a href="cart.php">Back to build list</a></form>
<script>function delivery(){let shipping=document.getElementById('fulfillment').value==='shipping';document.getElementById('address-label').hidden=!shipping;document.getElementById('address').required=shipping;}document.getElementById('fulfillment').addEventListener('change',delivery);delivery();</script>
<?php endif; page_end(); ?>
