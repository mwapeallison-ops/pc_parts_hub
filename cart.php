<?php
require 'auth.php';
require_role('customer');
require 'database.php';
require 'cart_functions.php';
require 'compatibility.php';
require 'layout.php';
$user = $_SESSION['user_id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = positive_id(post('id'));
    $action = post('action');
    try {
        $db->beginTransaction();
        lock_user($db, $user);
        if (!$id) throw new DomainException('Invalid product.');
        if ($action === 'remove') {
            $stmt = $db->prepare('DELETE FROM cart_items WHERE user_id=? AND product_id=?');
            $stmt->execute([$user, $id]);
        } elseif ($action === 'add' || $action === 'update') {
            $stmt = $db->prepare('SELECT stock,active FROM products WHERE id=? FOR UPDATE');
            $stmt->execute([$id]);
            $product = $stmt->fetch();
            $quantity = positive_id(post('quantity'));
            if ($action === 'add') {
                $stmt = $db->prepare('SELECT quantity FROM cart_items WHERE user_id=? AND product_id=?');
                $stmt->execute([$user, $id]);
                $quantity = (int)$stmt->fetchColumn() + 1;
            }
            if (!$product || !$product['active'] || !$quantity || $quantity > $product['stock'] || $quantity > 999) {
                throw new DomainException('Not enough stock or invalid quantity.');
            }
            $stmt = $db->prepare('INSERT INTO cart_items(user_id,product_id,quantity) VALUES (?,?,?) ON DUPLICATE KEY UPDATE quantity=VALUES(quantity)');
            $stmt->execute([$user, $id, $quantity]);
            $reason = compatibility_error(cart_rows($db, $user, true));
            if ($reason) throw new DomainException($reason);
        } else {
            throw new DomainException('Invalid action.');
        }
        $db->commit();
        if ($action === 'add') {
            flash('Part added to your build.');
            header('Location: cart.php');
        } else {
            header('Location: cart.php');
        }
        exit;
    } catch (Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        $error = $e instanceof DomainException ? $e->getMessage() : 'Unable to update cart.';
    }
}
$items = cart_rows($db, $user);
$categories = $db->query('SELECT name FROM categories ORDER BY id')->fetchAll();
$reason = compatibility_error($items);
$valid = !$reason;
page_start('Build List');
?>
<div class="page-heading">
    <div><h2>My Build List</h2><p>Select your parts and keep track of the total cost.</p></div>
    <a class="button secondary" href="index.php">Browse All Parts</a>
</div>
<?php flash(); ?>
<p class="error"><?= h($error) ?></p>
<?php if ($reason): ?>
    <p class="notice">Compatibility issue: <?= h($reason) ?> Remove the conflicting part before checkout.</p>
<?php elseif ($items): ?>
    <p class="notice">No conflicts found in the basic compatibility checks.</p>
<?php endif; ?>
<div class="table-scroll">
    <table class="build-table">
        <thead><tr><th>Component</th><th>Selection</th><th>Price</th><th>Quantity</th><th>Subtotal</th></tr></thead>
        <tbody>
        <?php foreach ($categories as $category):
            $name = $category['name'];
            $found = false;
            // Keep consoles and games in the list only when selected.
            foreach ($items as $item):
                if ($item['category'] !== $name) continue;
                $found = true;
        ?>
            <tr>
                <td class="component"><?= h($name) ?></td>
                <td><strong><?= h($item['name']) ?></strong>
                    <a class="choose-link" href="index.php?category=<?= urlencode($name) ?>"><?= in_array($name, ['CPU','Motherboard','RAM','Case'], true) ? 'Browse options' : 'Add another' ?></a>
                    <?php if (!$item['active'] || $item['quantity'] > $item['stock']): $valid = false; ?>
                        <p class="error">Stock changed. Update or remove item.</p>
                    <?php endif; ?>
                </td>
                <td class="price"><?= money($item['price']) ?></td>
                <td><form method="post" class="quantity-form">
                    <?php csrf_field(); ?>
                    <input type="hidden" name="id" value="<?= h($item['id']) ?>">
                    <input type="number" name="quantity" min="1" max="999" value="<?= h($item['quantity']) ?>" aria-label="Quantity for <?= h($item['name']) ?>">
                    <button name="action" value="update" class="secondary">Update</button>
                    <button name="action" value="remove" class="remove" formnovalidate>Remove</button>
                </form></td>
                <td class="price"><?= money($item['price'] * $item['quantity']) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$found && !in_array($name, ['Console', 'Games'], true)): ?>
                <tr><td class="component"><?= h($name) ?></td><td><a class="button secondary" href="index.php?category=<?= urlencode($name) ?>">+ Choose <?= h($name) ?></a></td><td class="muted">—</td><td>—</td><td>—</td></tr>
            <?php endif; ?>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<div class="build-total">
    <span><?= count($items) ?> selected product(s)</span>
    <div><strong>Total: <?= money(cart_total($items)/100) ?></strong>
    <?php if ($items && $valid): ?><a class="button" href="checkout.php">Checkout</a><?php endif; ?></div>
</div>
<p class="muted">Basic checks: CPU socket, RAM type and motherboard size. Other checks (GPU clearance, power, BIOS, storage and cooling) are not automatic. You can still buy individual parts.</p>
<?php page_end(); ?>
