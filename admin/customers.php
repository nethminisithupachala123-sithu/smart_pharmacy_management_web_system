<?php
$pageTitle = 'Customers';
include __DIR__ . '/../includes/admin_header.php';
$q = trim($_GET['q'] ?? '');
if ($q) {
    $stmt = $pdo->prepare("SELECT u.*, COALESCE(o.order_count,0) order_count, COALESCE(o.spend,0) spend FROM users u LEFT JOIN (SELECT customer_id, COUNT(*) order_count, SUM(total) spend FROM orders GROUP BY customer_id) o ON o.customer_id=u.id WHERE u.role='customer' AND (u.name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?) ORDER BY u.id DESC");
    $like = "%$q%";
    $stmt->execute([$like,$like,$like]);
    $customers = $stmt->fetchAll();
} else {
    $customers = $pdo->query("SELECT u.*, COALESCE(o.order_count,0) order_count, COALESCE(o.spend,0) spend FROM users u LEFT JOIN (SELECT customer_id, COUNT(*) order_count, SUM(total) spend FROM orders GROUP BY customer_id) o ON o.customer_id=u.id WHERE u.role='customer' ORDER BY u.id DESC")->fetchAll();
}
?>
<section class="panel">
    <div class="panel-head"><h2>Customer Records</h2><form method="get" class="search-row"><input name="q" value="<?= e($q) ?>" placeholder="Search customer"><button class="btn btn-dark">Search</button></form></div>
    <div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Address</th><th>Orders</th><th>Total Spend</th><th>Status</th></tr></thead><tbody><?php foreach ($customers as $c): ?><tr><td><?= e($c['name']) ?></td><td><?= e($c['email']) ?></td><td><?= e($c['phone']) ?></td><td><?= e($c['address']) ?></td><td><?= (int)$c['order_count'] ?></td><td><?= money($c['spend']) ?></td><td><span class="badge <?= $c['status']==='active'?'done':'warn' ?>"><?= e($c['status']) ?></span></td></tr><?php endforeach; ?></tbody></table></div>
</section>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
