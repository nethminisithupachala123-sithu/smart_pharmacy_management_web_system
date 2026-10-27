<?php
$pageTitle = 'My Orders';
include __DIR__ . '/../includes/customer_header.php';
$stmt = $pdo->prepare("SELECT * FROM orders WHERE customer_id=? ORDER BY id DESC");
$stmt->execute([current_user()['id']]);
$orders = $stmt->fetchAll();
?>
<?php foreach ($orders as $order): ?>
    <?php $itemsStmt=$pdo->prepare("SELECT * FROM order_items WHERE order_id=?"); $itemsStmt->execute([$order['id']]); $items=$itemsStmt->fetchAll(); ?>
    <div class="order-card">
        <div class="product-meta"><strong><?= e($order['invoice_no']) ?></strong><span><?= money($order['total']) ?></span></div>
        <p><?= e($order['created_at']) ?> · <span class="badge <?= $order['status']==='completed'?'done':'warn' ?>"><?= e($order['status']) ?></span> · Payment <?= e($order['payment_status']) ?></p>
        <div class="table-wrap"><table><thead><tr><th>Medicine</th><th>Qty</th><th>Total</th></tr></thead><tbody><?php foreach ($items as $item): ?><tr><td><?= e($item['medicine_name']) ?></td><td><?= (int)$item['qty'] ?></td><td><?= money($item['total']) ?></td></tr><?php endforeach; ?></tbody></table></div>
    </div>
<?php endforeach; ?>
<?php if (!$orders): ?><div class="empty-state"><h3>No orders yet</h3><a class="btn btn-primary" href="<?= base_url('products.php') ?>">Browse Medicines</a></div><?php endif; ?>
<?php include __DIR__ . '/../includes/customer_footer.php'; ?>
