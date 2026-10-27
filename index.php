<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';
$pageTitle = 'Smart Pharmacy Management Web System';
$categories = $pdo->query("SELECT * FROM categories WHERE status='active' ORDER BY id LIMIT 5")->fetchAll();
$products = $pdo->query("SELECT m.*, c.name AS category_name FROM medicines m LEFT JOIN categories c ON c.id=m.category_id WHERE m.status='active' ORDER BY m.id DESC LIMIT 8")->fetchAll();
$stats = [
    'medicines' => $pdo->query("SELECT COUNT(*) FROM medicines WHERE status='active'")->fetchColumn(),
    'orders' => $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
    'suppliers' => $pdo->query("SELECT COUNT(*) FROM suppliers WHERE status='active'")->fetchColumn()
];
include __DIR__ . '/includes/public_header.php';
?>
<section class="hero">
    <div class="container hero-content">
        <span class="pill-label">Sri Lanka Smart Pharmacy Platform</span>
        <h1>Premium pharmacy care with smart stock and fast ordering.</h1>
        <p>GO-Pharma connects online medicine ordering, prescription upload, billing, supplier records, stock alerts and pharmacy reports in one clean web system.</p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="<?= base_url('products.php') ?>">Shop Medicines</a>
            <a class="btn btn-light" href="<?= base_url('upload_prescription.php') ?>">Upload Prescription</a>
        </div>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <h2>Built for daily pharmacy operations.</h2>
                <p>Manage stock, customers, suppliers, sales, prescriptions and reports from a modern responsive dashboard.</p>
            </div>
        </div>
        <div class="feature-grid">
            <div class="feature-card"><div class="icon-wrap"><?= icon('pill') ?></div><h3>Medicine Management</h3><p>Add, update, delete and monitor medicines with expiry dates and reorder levels.</p></div>
            <div class="feature-card"><div class="icon-wrap"><?= icon('cart') ?></div><h3>Sales & Billing</h3><p>Create invoices, process customer orders and update stock automatically.</p></div>
            <div class="feature-card"><div class="icon-wrap"><?= icon('alert') ?></div><h3>Smart Alerts</h3><p>Low stock and expiry signals help staff avoid common manual system errors.</p></div>
            <div class="feature-card"><div class="icon-wrap"><?= icon('report') ?></div><h3>Reports</h3><p>View sales, stock, supplier and prescription summaries inside the admin panel.</p></div>
        </div>
    </div>
</section>
<section class="section section-soft">
    <div class="container">
        <div class="section-head">
            <div>
                <h2>Categories</h2>
                <p>Browse Sri Lankan retail pharmacy categories with real product-style imagery.</p>
            </div>
            <a class="btn btn-ghost" href="<?= base_url('products.php') ?>">All Categories</a>
        </div>
        <div class="category-row">
            <?php foreach ($categories as $cat): ?>
                <a class="category-card" href="<?= base_url('products.php?category='.$cat['id']) ?>">
                    <img src="<?= e($cat['image_url']) ?>" alt="<?= e($cat['name']) ?>">
                    <strong><?= e($cat['name']) ?></strong>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <h2>Popular medicines</h2>
                <p>Sample stock items are included so the system can be tested immediately after database import.</p>
            </div>
            <a class="btn btn-primary" href="<?= base_url('products.php') ?>">View Shop</a>
        </div>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <article class="product-card">
                    <a class="media" href="<?= base_url('product.php?id='.$product['id']) ?>"><img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>"></a>
                    <div class="product-body">
                        <h3><?= e($product['name']) ?></h3>
                        <p><?= e($product['category_name'] ?? 'Medicine') ?></p>
                        <div class="product-meta">
                            <span class="price"><?= money($product['price']) ?></span>
                            <span class="stock-badge <?= $product['stock'] <= $product['reorder_level'] ? 'low' : '' ?>"><?= (int)$product['stock'] ?> in stock</span>
                        </div>
                    </div>
                    <div class="card-actions">
                        <form action="<?= base_url('cart.php') ?>" method="post">
                            <input type="hidden" name="medicine_id" value="<?= (int)$product['id'] ?>">
                            <input type="hidden" name="qty" value="1">
                            <button class="btn btn-dark" type="submit" name="add_to_cart">Add to Cart</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="section section-soft">
    <div class="container">
        <div class="banner">
            <div>
                <span class="pill-label">Prescription Upload</span>
                <h2>Send prescriptions to the pharmacy team.</h2>
                <p>Customers can upload JPG, PNG or PDF prescriptions. Admin and staff can review, approve or reject them from the dashboard.</p>
                <a class="btn btn-primary" href="<?= base_url('upload_prescription.php') ?>">Upload Now</a>
            </div>
            <div class="stats">
                <div class="stat-box"><strong><?= (int)$stats['medicines'] ?></strong><span>Medicines</span></div>
                <div class="stat-box"><strong><?= (int)$stats['orders'] ?></strong><span>Orders</span></div>
                <div class="stat-box"><strong><?= (int)$stats['suppliers'] ?></strong><span>Suppliers</span></div>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/public_footer.php'; ?>
