<?php
$pageTitle = 'Dashboard';
include __DIR__ . '/../includes/admin_header.php';
$medicineCount = $pdo->query("SELECT COUNT(*) FROM medicines WHERE status='active'")->fetchColumn();
$salesTotal = $pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status='completed'")->fetchColumn();
$lowStock = $pdo->query("SELECT COUNT(*) FROM medicines WHERE stock <= reorder_level AND status='active'")->fetchColumn();
$expired = $pdo->query("SELECT COUNT(*) FROM medicines WHERE expiry_date < CURDATE() AND status='active'")->fetchColumn();
$recentOrders = $pdo->query("SELECT * FROM orders ORDER BY id DESC LIMIT 6")->fetchAll();
$alerts = $pdo->query("SELECT name, stock, reorder_level, expiry_date FROM medicines WHERE status='active' AND (stock <= reorder_level OR expiry_date <= DATE_ADD(CURDATE(), INTERVAL 60 DAY)) ORDER BY expiry_date ASC, stock ASC LIMIT 8")->fetchAll();
$months = $pdo->query("SELECT DATE_FORMAT(created_at,'%b') m, SUM(total) total FROM orders WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) GROUP BY DATE_FORMAT(created_at,'%Y-%m'), DATE_FORMAT(created_at,'%b') ORDER BY MIN(created_at)")->fetchAll();
$max = max(array_column($months ?: [['total'=>1]], 'total')) ?: 1;
?>
<div class="cards">
    <div class="metric-card"><div class="icon-wrap"><?= icon('pill') ?></div><h3>Stock Medicine</h3><strong><?= (int)$medicineCount ?></strong></div>
    <div class="metric-card"><div class="icon-wrap"><?= icon('cart') ?></div><h3>Total Sales</h3><strong><?= money($salesTotal) ?></strong></div>
    <div class="metric-card"><div class="icon-wrap"><?= icon('alert') ?></div><h3>Stock Out Alert</h3><strong><?= (int)$lowStock ?></strong></div>
    <div class="metric-card"><div class="icon-wrap"><?= icon('report') ?></div><h3>Expired Medicine</h3><strong><?= (int)$expired ?></strong></div>
</div>
<div class="grid-2">
    <section class="panel">
        <div class="panel-head"><h2>Purchase & Sales Overview</h2><a class="btn btn-soft btn-sm" href="reports.php">Open Reports</a></div>
        <div class="chart-bars">
            <?php foreach ($months as $row): $height = max(8, ((float)$row['total'] / $max) * 180); ?>
                <div class="chart-bar"><span style="height:<?= (int)$height ?>px"></span><small><?= e($row['m']) ?></small></div>
            <?php endforeach; ?>
            <?php if (!$months): ?><p>No sales data yet.</p><?php endif; ?>
        </div>
    </section>
    <section class="panel">
        <div class="panel-head"><h2>Smart Alerts</h2><a class="btn btn-soft btn-sm" href="medicines.php">Manage Stock</a></div>
        <div class="mini-list">
            <?php foreach ($alerts as $a): ?>
                <div class="mini-item"><div><strong><?= e($a['name']) ?></strong><small>Stock <?= (int)$a['stock'] ?> / Reorder <?= (int)$a['reorder_level'] ?></small></div><span class="badge <?= is_expired($a['expiry_date']) ? 'danger' : 'warn' ?>"><?= e($a['expiry_date']) ?></span></div>
            <?php endforeach; ?>
            <?php if (!$alerts): ?><div class="mini-item"><strong>No urgent stock alerts.</strong></div><?php endif; ?>
        </div>
    </section>
</div>
<section class="panel">
    <div class="panel-head"><h2>Recent Orders</h2><a class="btn btn-primary btn-sm" href="sales.php">Create Sale</a></div>
    <div class="table-wrap">
        <table><thead><tr><th>Invoice</th><th>Customer</th><th>Total</th><th>Status</th><th>Payment</th><th>Date</th></tr></thead><tbody>
        <?php foreach ($recentOrders as $order): ?>
            <tr><td><?= e($order['invoice_no']) ?></td><td><?= e($order['customer_name'] ?: 'Walk-in Customer') ?></td><td><?= money($order['total']) ?></td><td><span class="badge <?= $order['status']==='completed'?'done':'warn' ?>"><?= e($order['status']) ?></span></td><td><?= e($order['payment_status']) ?></td><td><?= e(date('Y-m-d', strtotime($order['created_at']))) ?></td></tr>
        <?php endforeach; ?>
        </tbody></table>
    </div>
</section>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
