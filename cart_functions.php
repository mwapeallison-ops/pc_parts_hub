<?php
function cart_rows($db, $user, $lock = false) {
    $stmt = $db->prepare('SELECT p.id,p.name,p.price,p.stock,p.active,p.specifications,c.quantity,cat.name AS category FROM cart_items c JOIN products p ON p.id=c.product_id JOIN categories cat ON cat.id=p.category_id WHERE c.user_id=? ORDER BY p.id'.($lock ? ' FOR UPDATE' : ''));
    $stmt->execute([$user]);
    return $stmt->fetchAll();
}
function cart_total($rows) {
    $total = 0;
    foreach ($rows as $row) $total += cents($row['price']) * (int)$row['quantity'];
    return $total;
}
function lock_user($db, $user) {
    $stmt = $db->prepare('SELECT id FROM users WHERE id=? FOR UPDATE'); $stmt->execute([$user]); $stmt->fetch();
}
