<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';
$pageTitle = 'Cart';
$_SESSION['cart'] = $_SESSION['cart'] ?? [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_to_cart'])) {
        $id = (int)($_POST['medicine_id'] ?? 0);
        $qty = max(1, (int)($_POST['qty'] ?? 1));
        $stmt = $pdo->prepare("SELECT stock FROM medicines WHERE id=? AND status='active'");
        $stmt->execute([$id]);
        $stock = (int)$stmt->fetchColumn();
        if ($stock > 0) {
            $_SESSION['cart'][$id] = min($stock, ($_SESSION['cart'][$id] ?? 0) + $qty);
            flash('success','Product added to cart.');
        } else {
            flash('error','This product is out of stock.');
        }
        redirect('cart.php');
    }
    if (isset($_POST['update_cart'])) {
        foreach ($_POST['qty'] ?? [] as $id => $qty) {
            $qty = max(0, (int)$qty);
            if ($qty === 0) { unset($_SESSION['cart'][$id]); } else { $_SESSION['cart'][(int)$id] = $qty; }
        }
        flash('success','Cart updated.');
        redirect('cart.php');
    }
    if (isset($_POST['clear_cart'])) {
        $_SESSION['cart'] = [];
        flash('success','Cart cleared.');
        redirect('cart.php');
    }
}
$items = [];
$subtotal = 0;
if ($_SESSION['cart']) {
    $ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM medicines WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    foreach ($stmt->fetchAll() as $product) {
        $qty = min((int)$_SESSION['cart'][$product['id']], (int)$product['stock']);
        $total = $qty * (float)$product['price'];
        $subtotal += $total;
        $items[] = ['product'=>$product,'qty'=>$qty,'total'=>$total];
    }
}
include __DIR__ . '/includes/public_header.php';
?>
<section class="page-hero"><div class="container"><h1>Shopping cart</h1><p>Review medicine items before checkout.</p></div></section>
<section class="section section-soft">
    <div class="container">
        <?php show_flash(); ?>
        <?php if (!$items): ?>
            <div class="empty-state"><h3>Your cart is empty</h3><p>Add products from the medicine shop.</p><a class="btn btn-primary" href="<?= base_url('products.php') ?>">Browse Medicines</a></div>
        <?php else: ?>
            <form method="post" class="cart-grid">
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Medicine</th><th>Price</th><th>Qty</th><th>Total</th></tr></thead>
                        <tbody><?php foreach ($items as $item): $p=$item['product']; ?><tr><td><strong><?= e($p['name']) ?></strong><br><small><?= e($p['sku']) ?></small></td><td><?= money($p['price']) ?></td><td><input class="qty-input" data-qty type="number" name="qty[<?= (int)$p['id'] ?>]" value="<?= (int)$item['qty'] ?>" min="0" max="<?= (int)$p['stock'] ?>"></td><td><?= money($item['total']) ?></td></tr><?php endforeach; ?></tbody>
                    </table>
                </div>
                <aside class="cart-summary">
                    <h3>Order summary</h3>
                    <div class="product-meta"><span>Subtotal</span><strong><?= money($subtotal) ?></strong></div>
                    <div class="product-meta"><span>Delivery</span><strong>Calculated by pharmacy</strong></div>
                    <hr>
                    <button class="btn btn-ghost" type="submit" name="update_cart">Update Cart</button>
                    <button class="btn btn-ghost" type="submit" name="clear_cart" data-confirm="Clear all cart items?">Clear Cart</button>
                    <a class="btn btn-primary" href="<?= base_url('checkout.php') ?>">Checkout</a>
                </aside>
            </form>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/includes/public_footer.php'; ?>
