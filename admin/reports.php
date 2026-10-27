<?php
$pageTitle = 'Reports';
include __DIR__ . '/../includes/admin_header.php';
$totalSales = $pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status='completed'")->fetchColumn();
$totalInvoices = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$lowStock = $pdo->query("SELECT * FROM medicines WHERE status='active' AND stock <= reorder_level ORDER BY stock ASC")->fetchAll();
$expired = $pdo->query("SELECT * FROM medicines WHERE status='active' AND expiry_date <= DATE_ADD(CURDATE(), INTERVAL 60 DAY) ORDER BY expiry_date ASC")->fetchAll();
$daily = $pdo->query("SELECT DATE(created_at) day, COUNT(*) orders_count, COALESCE(SUM(total),0) total FROM orders GROUP BY DATE(created_at) ORDER BY day DESC LIMIT 14")->fetchAll();
$categoryStock = $pdo->query("SELECT c.name, COUNT(m.id) items, COALESCE(SUM(m.stock),0) stock FROM categories c LEFT JOIN medicines m ON m.category_id=c.id GROUP BY c.id ORDER BY stock DESC")->fetchAll();
?>
<div class="cards">
    <div class="metric-card"><div class="icon-wrap"><?= icon('cart') ?></div><h3>Total Revenue</h3><strong><?= money($totalSales) ?></strong></div>
    <div class="metric-card alt"><div class="icon-wrap"><?= icon('file') ?></div><h3>Total Invoices</h3><strong><?= (int)$totalInvoices ?></strong></div>
    <div class="metric-card alt"><div class="icon-wrap"><?= icon('alert') ?></div><h3>Low Stock</h3><strong><?= count($lowStock) ?></strong></div>
    <div class="metric-card alt"><div class="icon-wrap"><?= icon('report') ?></div><h3>Expiry Alerts</h3><strong><?= count($expired) ?></strong></div>
</div>
<div class="grid-2">
    <section class="panel"><div class="panel-head"><h2>Daily Sales</h2><button class="btn btn-soft btn-sm" data-print>Print</button></div><div class="table-wrap"><table><thead><tr><th>Date</th><th>Invoices</th><th>Total</th></tr></thead><tbody><?php foreach ($daily as $d): ?><tr><td><?= e($d['day']) ?></td><td><?= (int)$d['orders_count'] ?></td><td><?= money($d['total']) ?></td></tr><?php endforeach; ?></tbody></table></div></section>
    <section class="panel"><div class="panel-head"><h2>Category Stock</h2></div><div class="mini-list"><?php foreach ($categoryStock as $cat): $width = min(100, (int)$cat['stock']); ?><div><div class="mini-item"><span><?= e($cat['name']) ?> <small>(<?= (int)$cat['items'] ?> items)</small></span><strong><?= (int)$cat['stock'] ?></strong></div><div class="progress"><span style="width:<?= $width ?>%"></span></div></div><?php endforeach; ?></div></section>
</div>
<section class="panel"><div class="panel-head"><h2>Low Stock Report</h2></div><div class="table-wrap"><table><thead><tr><th>Medicine</th><th>SKU</th><th>Stock</th><th>Reorder Level</th><th>Supplier</th></tr></thead><tbody><?php foreach ($lowStock as $m): ?><tr><td><?= e($m['name']) ?></td><td><?= e($m['sku']) ?></td><td><span class="badge warn"><?= (int)$m['stock'] ?></span></td><td><?= (int)$m['reorder_level'] ?></td><td><?= (int)$m['supplier_id'] ?></td></tr><?php endforeach; ?></tbody></table></div></section>
<section class="panel"><div class="panel-head"><h2>Expiry Alert Report</h2></div><div class="table-wrap"><table><thead><tr><th>Medicine</th><th>SKU</th><th>Batch</th><th>Expiry Date</th><th>Stock</th></tr></thead><tbody><?php foreach ($expired as $m): ?><tr><td><?= e($m['name']) ?></td><td><?= e($m['sku']) ?></td><td><?= e($m['batch_no']) ?></td><td><span class="badge <?= is_expired($m['expiry_date']) ? 'danger' : 'warn' ?>"><?= e($m['expiry_date']) ?></span></td><td><?= (int)$m['stock'] ?></td></tr><?php endforeach; ?></tbody></table></div></section>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
