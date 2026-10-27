<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT m.*, c.name AS category_name, s.name AS supplier_name FROM medicines m LEFT JOIN categories c ON c.id=m.category_id LEFT JOIN suppliers s ON s.id=m.supplier_id WHERE m.id=? AND m.status='active'");
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) { redirect('products.php'); }
$pageTitle = $product['name'];
include __DIR__ . '/includes/public_header.php';
?>
<section class="section section-soft">
    <div class="container two-col">
        <div class="product-card"><div class="media" style="height:520px"><img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>"></div></div>
        <div class="form-card">
            <span class="pill-label" style="background:#fff1e9;color:#ff5a00;border-color:#ffe1cf"><?= e($product['category_name'] ?? 'Medicine') ?></span>
            <h1 style="font-size:3rem;line-height:1;margin:18px 0 10px"><?= e($product['name']) ?></h1>
            <p><?= e($product['description']) ?></p>
            <div class="product-meta" style="justify-content:flex-start;gap:16px"><span class="price" style="font-size:2rem"><?= money($product['price']) ?></span><span class="stock-badge <?= $product['stock'] <= $product['reorder_level'] ? 'low' : '' ?>"><?= (int)$product['stock'] ?> available</span></div>
            <div class="table-wrap" style="margin:24px 0"><table><tr><th>SKU</th><td><?= e($product['sku']) ?></td></tr><tr><th>Generic</th><td><?= e($product['generic_name']) ?></td></tr><tr><th>Manufacturer</th><td><?= e($product['manufacturer']) ?></td></tr><tr><th>Expiry</th><td><?= e($product['expiry_date']) ?></td></tr></table></div>
            <form action="<?= base_url('cart.php') ?>" method="post" class="form-stack">
                <input type="hidden" name="medicine_id" value="<?= (int)$product['id'] ?>">
                <label>Quantity<input type="number" name="qty" value="1" min="1" max="<?= (int)$product['stock'] ?>"></label>
                <button class="btn btn-primary" type="submit" name="add_to_cart" <?= $product['stock'] <= 0 ? 'disabled' : '' ?>>Add to Cart</button>
            </form>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/public_footer.php'; ?>
