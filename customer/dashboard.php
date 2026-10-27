<?php
$pageTitle = 'Dashboard';
include __DIR__ . '/../includes/customer_header.php';
$uid = current_user()['id'];
$stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE customer_id=?");
$stmt->execute([$uid]);
$orderCount = $stmt->fetchColumn();
$stmt = $pdo->prepare("SELECT COUNT(*) FROM prescriptions WHERE user_id=?");
$stmt->execute([$uid]);
$rxCount = $stmt->fetchColumn();
$stmt = $pdo->prepare("SELECT COALESCE(SUM(total),0) FROM orders WHERE customer_id=?");
$stmt->execute([$uid]);
$totalSpend = $stmt->fetchColumn();
$stmt = $pdo->prepare("SELECT * FROM orders WHERE customer_id=? ORDER BY id DESC LIMIT 5");
$stmt->execute([$uid]);
$orders = $stmt->fetchAll();
?>
<div class="feature-grid">
    <div class="feature-card"><div class="icon-wrap"><?= icon('cart') ?></div><h3><?= (int)$orderCount ?></h3><p>Total Orders</p></div>
    <div class="feature-card"><div class="icon-wrap"><?= icon('file') ?></div><h3><?= (int)$rxCount ?></h3><p>Prescriptions</p></div>
    <div class="feature-card"><div class="icon-wrap"><?= icon('report') ?></div><h3><?= money($totalSpend) ?></h3><p>Total Spend</p></div>
    <div class="feature-card"><div class="icon-wrap"><?= icon('pill') ?></div><h3>24/7</h3><p>Online Access</p></div>
</div>
<h2>Recent Orders</h2>
<?php foreach ($orders as $order): ?>
    <div class="order-card"><div class="product-meta"><strong><?= e($order['invoice_no']) ?></strong><span><?= money($order['total']) ?></span></div><p><?= e($order['created_at']) ?> · <span class="badge <?= $order['status']==='completed'?'done':'warn' ?>"><?= e($order['status']) ?></span></p></div>
<?php endforeach; ?>
<?php if (!$orders): ?><div class="empty-state"><h3>No orders yet</h3><a class="btn btn-primary" href="<?= base_url('products.php') ?>">Start Shopping</a></div><?php endif; ?>
<?php include __DIR__ . '/../includes/customer_footer.php'; ?>
