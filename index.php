<?php
require 'auth.php';
require_role('customer');
require 'database.php';
require 'layout.php';
require 'cart_functions.php';
require 'compatibility.php';
$build = cart_rows($db, $_SESSION['user_id']);
$products = $db->query('SELECT p.*, c.name AS category FROM products p JOIN categories c ON p.category_id=c.id WHERE p.active=1 ORDER BY p.id')->fetchAll();
$categories = $db->query('SELECT name FROM categories ORDER BY id')->fetchAll();
$selected = is_string($_GET['category'] ?? null) ? $_GET['category'] : '';
if (!in_array($selected, array_column($categories, 'name'), true)) $selected = '';
page_start('Browse Parts');
?>
<div class="page-heading">
    <div><h2>Browse Parts</h2><p>Choose components for your build.</p></div>
    <a class="button secondary" href="cart.php">View Build List</a>
</div>
<?php flash(); ?>
<div class="catalog">
    <aside class="sidebar">
        <h3>Components</h3>
        <a class="category-link <?= $selected === '' ? 'active' : '' ?>" href="index.php">All parts</a>
        <?php foreach ($categories as $category): ?>
            <a class="category-link <?= $selected === $category['name'] ? 'active' : '' ?>" href="index.php?category=<?= urlencode($category['name']) ?>"><?= h($category['name']) ?></a>
        <?php endforeach; ?>
    </aside>
    <section class="catalog-main">
        <div class="filters">
            <input type="search" id="search" placeholder="Search parts" aria-label="Search parts">
            <select id="category" aria-label="Category">
                <option value="">All categories</option>
                <?php foreach ($categories as $category): ?>
                    <option <?= $selected === $category['name'] ? 'selected' : '' ?>><?= h($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <select id="sort" aria-label="Sort by price">
                <option value="default">Default order</option>
                <option value="low">Price: low to high</option>
                <option value="high">Price: high to low</option>
            </select>
        </div>
        <p><label><input type="checkbox" id="compatible-only" checked> Show compatible parts only</label></p>
        <p class="muted">Checks CPU socket, RAM type and motherboard size against your build.</p>
        <p class="result-count" id="result-count" aria-live="polite"></p>
        <div class="table-scroll">
            <table class="parts-table">
                <thead><tr><th>Product</th><th>Specifications</th><th>Stock</th><th>Price</th><th></th></tr></thead>
                <tbody id="products">
                <?php foreach ($products as $p):
                    $reason = compatibility_error(array_merge($build, [$p]));
                ?>
                    <tr data-compatible="<?= $reason ? 'no' : 'yes' ?>" data-id="<?= h($p['id']) ?>" data-name="<?= h($p['name'].' '.$p['brand'].' '.$p['compatibility'].' '.$p['specifications']) ?>" data-category="<?= h($p['category']) ?>" data-price="<?= h($p['price']) ?>" <?= $reason || ($selected && $selected !== $p['category']) ? 'hidden' : '' ?>>
                        <td><strong><?= h($p['name']) ?></strong><small><?= h($p['brand'].' / '.$p['category']) ?></small>
                            <details><summary>More info</summary><p><?= h($p['description']) ?></p><p><?= h($p['compatibility']) ?></p></details>
                        </td>
                        <td class="specs"><?= nl2br(h($p['specifications'])) ?></td>
                        <td class="<?= $p['stock'] > 0 ? 'in-stock' : 'error' ?>"><?= $p['stock'] > 0 ? h($p['stock']).' in stock' : 'Out of stock' ?></td>
                        <td class="price"><?= money($p['price']) ?></td>
                        <td><form action="cart.php" method="post">
                            <?php csrf_field(); ?>
                            <input type="hidden" name="id" value="<?= h($p['id']) ?>">
                            <button name="action" value="add" <?= $p['stock'] <= 0 || $reason ? 'disabled' : '' ?>>+ Add</button>
                        </form><?php if ($reason): ?><small class="error"><?= h($reason) ?></small><?php endif; ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p id="no-results" hidden>No matching products. Uncheck compatible parts only to see blocked options.</p>
    </section>
</div>
<script src="script.js"></script>
<?php page_end(); ?>
