<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';
$pageTitle = 'Medicines';
$where = ["m.status='active'"];
$params = [];
if (!empty($_GET['q'])) {
    $where[] = "(m.name LIKE ? OR m.generic_name LIKE ? OR m.sku LIKE ?)";
    $term = '%' . $_GET['q'] . '%';
    $params = array_merge($params, [$term,$term,$term]);
}
if (!empty($_GET['category'])) {
    $where[] = "m.category_id = ?";
    $params[] = (int)$_GET['category'];
}
$sql = "SELECT m.*, c.name AS category_name FROM medicines m LEFT JOIN categories c ON c.id=m.category_id WHERE " . implode(' AND ', $where) . " ORDER BY m.name";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
$categories = $pdo->query("SELECT * FROM categories WHERE status='active' ORDER BY name")->fetchAll();
include __DIR__ . '/includes/public_header.php';
?>
<section class="page-hero">
    <div class="container">
        <h1>Medicines & pharmacy products</h1>
        <p>Search medicines, filter categories, add products to cart and create customer orders.</p>
    </div>
</section>
<section class="section section-soft">
    <div class="container shop-layout">
        <aside class="filter-card">
            <h3>Filter products</h3>
            <form method="get" class="form-stack">
                <label>Search<input type="search" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Medicine name or SKU"></label>
                <label>Category<select name="category"><option value="">All categories</option><?php foreach ($categories as $cat): ?><option value="<?= (int)$cat['id'] ?>" <?= (string)($_GET['category'] ?? '') === (string)$cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option><?php endforeach; ?></select></label>
                <button class="btn btn-primary" type="submit">Apply Filter</button>
                <a class="btn btn-ghost" href="<?= base_url('products.php') ?>">Reset</a>
            </form>
        </aside>
        <div>
            <?php if (!$products): ?>
                <div class="empty-state"><h3>No products found</h3><p>Try a different keyword or category.</p></div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                        <article class="product-card">
                            <a class="media" href="<?= base_url('product.php?id='.$product['id']) ?>"><img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>"></a>
                            <div class="product-body">
                                <h3><?= e($product['name']) ?></h3>
                                <p><?= e($product['generic_name'] ?: ($product['category_name'] ?? 'Medicine')) ?></p>
                                <div class="product-meta"><span class="price"><?= money($product['price']) ?></span><span class="stock-badge <?= $product['stock'] <= $product['reorder_level'] ? 'low' : '' ?>"><?= (int)$product['stock'] ?> stock</span></div>
                            </div>
                            <div class="card-actions">
                                <form action="<?= base_url('cart.php') ?>" method="post" class="form-stack">
                                    <input type="hidden" name="medicine_id" value="<?= (int)$product['id'] ?>">
                                    <input type="number" name="qty" value="1" min="1" max="<?= (int)$product['stock'] ?>">
                                    <button class="btn btn-dark" type="submit" name="add_to_cart" <?= $product['stock'] <= 0 ? 'disabled' : '' ?>>Add to Cart</button>
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/public_footer.php'; ?>
