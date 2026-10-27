<?php
$pageTitle = 'Invoice';
include __DIR__ . '/../includes/admin_header.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id=?");
$stmt->execute([$id]);
$order = $stmt->fetch();
if (!$order) { echo '<section class="panel"><h2>Invoice not found</h2></section>'; include __DIR__ . '/../includes/admin_footer.php'; exit; }
$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id=?");
$stmt->execute([$id]);
$items = $stmt->fetchAll();
?>
<div class="no-print actions" style="margin-bottom:18px"><button class="btn btn-primary" data-print>Print Invoice</button><a class="btn btn-soft" href="sales.php">Back to Sales</a></div>
<section class="invoice-box">
    <div class="invoice-head">
        <div><a class="brand" style="color:#07162b"><span>GO</span>-Pharma</a><p>No 18, Main Street, Kegalle, Sri Lanka<br>Phone: +94 77 250 8114</p></div>
        <div><h2>Invoice</h2><p><strong><?= e($order['invoice_no']) ?></strong><br><?= e($order['created_at']) ?></p></div>
    </div>
    <div class="grid-2" style="grid-template-columns:1fr 1fr">
        <div><h3>Customer</h3><p><?= e($order['customer_name'] ?: 'Walk-in Customer') ?><br><?= e($order['customer_phone']) ?><br><?= e($order['customer_address']) ?></p></div>
        <div><h3>Status</h3><p>Order: <?= e($order['status']) ?><br>Payment: <?= e($order['payment_status']) ?><br>Method: <?= e($order['payment_method']) ?></p></div>
    </div>
    <div class="table-wrap"><table><thead><tr><th>Medicine</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead><tbody><?php foreach ($items as $item): ?><tr><td><?= e($item['medicine_name']) ?></td><td><?= (int)$item['qty'] ?></td><td><?= money($item['price']) ?></td><td><?= money($item['total']) ?></td></tr><?php endforeach; ?></tbody></table></div>
    <div style="max-width:360px;margin:24px 0 0 auto" class="mini-list">
        <div class="mini-item"><span>Subtotal</span><strong><?= money($order['subtotal']) ?></strong></div>
        <div class="mini-item"><span>Discount</span><strong><?= money($order['discount']) ?></strong></div>
        <div class="mini-item"><span>Total</span><strong><?= money($order['total']) ?></strong></div>
    </div>
</section>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
