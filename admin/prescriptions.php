<?php
$pageTitle = 'Prescriptions';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
require_role(['admin','staff']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? 'pending';
    $id = (int)($_POST['id'] ?? 0);
    $pdo->prepare("UPDATE prescriptions SET status=? WHERE id=?")->execute([$status,$id]);
    flash('success','Prescription status updated.');
    redirect('admin/prescriptions.php');
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM prescriptions WHERE id=?")->execute([(int)$_GET['delete']]);
    flash('success','Prescription deleted.');
    redirect('admin/prescriptions.php');
}
$rows = $pdo->query("SELECT p.*, u.email FROM prescriptions p LEFT JOIN users u ON u.id=p.user_id ORDER BY p.id DESC")->fetchAll();
include __DIR__ . '/../includes/admin_header.php';
?>
<section class="panel">
    <div class="panel-head"><h2>Prescription Review Queue</h2></div>
    <div class="table-wrap"><table><thead><tr><th>Customer</th><th>Phone</th><th>Note</th><th>File</th><th>Status</th><th>Date</th><th>Action</th></tr></thead><tbody><?php foreach ($rows as $row): ?><tr><td><strong><?= e($row['customer_name']) ?></strong><br><small><?= e($row['email']) ?></small></td><td><?= e($row['phone']) ?></td><td><?= e($row['note']) ?></td><td><a class="btn btn-soft btn-sm" target="_blank" href="<?= base_url($row['file_path']) ?>">Open File</a></td><td><span class="badge <?= $row['status']==='approved'?'done':($row['status']==='rejected'?'danger':'warn') ?>"><?= e($row['status']) ?></span></td><td><?= e($row['created_at']) ?></td><td class="actions"><form method="post" class="actions"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><select name="status"><option <?= $row['status']==='pending'?'selected':'' ?>>pending</option><option <?= $row['status']==='reviewed'?'selected':'' ?>>reviewed</option><option <?= $row['status']==='approved'?'selected':'' ?>>approved</option><option <?= $row['status']==='rejected'?'selected':'' ?>>rejected</option></select><button class="btn btn-primary btn-sm">Save</button></form><a data-confirm="Delete prescription?" class="btn btn-danger btn-sm" href="?delete=<?= (int)$row['id'] ?>">Delete</a></td></tr><?php endforeach; ?></tbody></table></div>
</section>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
