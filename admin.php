<?php
require 'auth.php';
require_role('admin');
require 'database.php';
require 'layout.php';
$error = '';
$edit = positive_id($_GET['edit'] ?? null);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = positive_id(post('id'));
    $action = post('action');
    try {
        if ($action === 'hide' || $action === 'show') {
            if (!$id) throw new DomainException('Invalid product.');
            $stmt = $db->prepare('UPDATE products SET active=? WHERE id=?');
            $stmt->execute([$action === 'show' ? 1 : 0, $id]);
        } elseif ($action === 'save') {
            $name = post('name');
            $brand = post('brand');
            $category = positive_id(post('category'));
            $price = post('price');
            $stock = filter_var(post('stock'), FILTER_VALIDATE_INT);
            if (!$name || strlen($name)>100 || !$brand || strlen($brand)>60 || !$category || !preg_match('/^\d{1,8}(\.\d{1,2})?$/', $price) || $price <= 0 || $stock === false || $stock < 0 || $stock > 1000000 || strlen(post('compatibility')) > 200 || strlen(post('description')) > 5000 || strlen(post('specifications')) > 5000) {
                throw new DomainException('Check the product information.');
            }
            $values = [$name, $brand, $category, $price, $stock, post('description'), post('specifications'), post('compatibility')];
            if ($id) {
                $stmt = $db->prepare('UPDATE products SET name=?,brand=?,category_id=?,price=?,stock=?,description=?,specifications=?,compatibility=? WHERE id=?');
                $values[] = $id;
            } else {
                $stmt = $db->prepare('INSERT INTO products(name,brand,category_id,price,stock,description,specifications,compatibility) VALUES (?,?,?,?,?,?,?,?)');
            }
            $stmt->execute($values);
        } else {
            throw new DomainException('Invalid action.');
        }
        flash('Inventory updated.');
        header('Location: admin.php');
        exit;
    } catch (Throwable $e) {
        $error = $e instanceof DomainException ? $e->getMessage() : 'Unable to save product.';
        $edit = $id;
    }
}
$product = [];
if ($edit) {
    $stmt = $db->prepare('SELECT * FROM products WHERE id=?');
    $stmt->execute([$edit]);
    $product = $stmt->fetch() ?: [];
}
$products = $db->query('SELECT p.*,c.name AS category FROM products p JOIN categories c ON p.category_id=c.id ORDER BY p.id')->fetchAll();
$categories = $db->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$stats = $db->query('SELECT COUNT(*) AS orders, COALESCE(SUM(total),0) AS total FROM orders')->fetch();
page_start('Admin', true);
?>
<h2>Admin Dashboard</h2>
<?php flash(); ?>
<p class="error"><?= h($error) ?></p>
<p>Orders: <?= h($stats['orders']) ?> | Total order value: <?= money($stats['total']) ?></p>
<section class="panel">
    <h3><?= $product ? 'Edit product' : 'Add product' ?></h3>
    <form method="post" class="form">
        <?php csrf_field(); ?>
        <input type="hidden" name="id" value="<?= h($product['id'] ?? '') ?>">
        <label>Name<input name="name" required maxlength="100" value="<?= h($product['name'] ?? '') ?>"></label>
        <label>Brand<input name="brand" required maxlength="60" value="<?= h($product['brand'] ?? '') ?>"></label>
        <label>Category<select name="category">
            <?php foreach ($categories as $c): ?>
                <option value="<?= h($c['id']) ?>" <?= ($product['category_id'] ?? null) == $c['id'] ? 'selected' : '' ?>><?= h($c['name']) ?></option>
            <?php endforeach; ?>
        </select></label>
        <label>Price<input name="price" type="number" min="0.01" max="99999999.99" step="0.01" required value="<?= h($product['price'] ?? '') ?>"></label>
        <label>Stock<input name="stock" type="number" min="0" max="1000000" required value="<?= h($product['stock'] ?? 0) ?>"></label>
        <label>Description<textarea name="description" maxlength="5000"><?= h($product['description'] ?? '') ?></textarea></label>
        <p class="muted">For automatic checks, use one specification per line:<br>CPU: Socket: AM5<br>Motherboard: Socket: AM5, Memory: DDR5, Form factor: ATX (each on its own line)<br>RAM: Type: DDR5<br>Case: Supported motherboards: ATX, Micro-ATX, Mini-ITX<br>Use the exact same socket, memory and size names for matching parts.</p>
        <label>Specifications<textarea name="specifications" maxlength="5000"><?= h($product['specifications'] ?? '') ?></textarea></label>
        <label>Compatibility<input name="compatibility" maxlength="200" value="<?= h($product['compatibility'] ?? '') ?>"></label>
        <button name="action" value="save">Save product</button>
        <?php if ($product): ?><a href="admin.php">Cancel</a><?php endif; ?>
    </form>
</section>
<section class="panel table-scroll">
    <h3>Inventory</h3>
    <table><thead><tr><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($products as $p): ?>
            <tr><td><?= h($p['name']) ?><?= $p['active'] ? '' : ' (hidden)' ?></td><td><?= h($p['category']) ?></td><td><?= money($p['price']) ?></td><td class="<?= $p['stock'] <= 5 ? 'error' : '' ?>"><?= h($p['stock']) ?></td>
                <td><a href="admin.php?edit=<?= h($p['id']) ?>">Edit</a>
                    <form class="inline" method="post"><?php csrf_field(); ?><input type="hidden" name="id" value="<?= h($p['id']) ?>"><button name="action" value="<?= $p['active'] ? 'hide' : 'show' ?>"><?= $p['active'] ? 'Hide' : 'Show' ?></button></form>
                </td></tr>
        <?php endforeach; ?>
    </tbody></table>
</section>
<?php page_end(); ?>
