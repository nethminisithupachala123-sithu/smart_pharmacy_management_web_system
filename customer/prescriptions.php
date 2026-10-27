<?php
$pageTitle = 'My Prescriptions';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
require_role('customer');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $path = upload_prescription($_FILES['prescription'] ?? []);
    if ($path === false || $path === null) {
        flash('error','Please upload a JPG, PNG or PDF file.');
    } else {
        $user = current_user();
        $stmt = $pdo->prepare("INSERT INTO prescriptions (user_id,customer_name,phone,note,file_path,status) VALUES (?,?,?,?,?,'pending')");
        $stmt->execute([$user['id'],$user['name'],$user['phone'],trim($_POST['note'] ?? ''),$path]);
        flash('success','Prescription uploaded.');
        redirect('customer/prescriptions.php');
    }
}
$stmt = $pdo->prepare("SELECT * FROM prescriptions WHERE user_id=? ORDER BY id DESC");
$stmt->execute([current_user()['id']]);
$rows = $stmt->fetchAll();
include __DIR__ . '/../includes/customer_header.php';
?>
<form method="post" enctype="multipart/form-data" class="form-card form-stack" style="margin-bottom:24px">
    <?php show_flash(); ?>
    <h3>Upload new prescription</h3>
    <label>Prescription file<input type="file" name="prescription" accept=".jpg,.jpeg,.png,.pdf" required></label>
    <label>Note<textarea name="note"></textarea></label>
    <button class="btn btn-primary" type="submit">Upload</button>
</form>
<div class="table-wrap"><table><thead><tr><th>File</th><th>Note</th><th>Status</th><th>Date</th></tr></thead><tbody><?php foreach ($rows as $row): ?><tr><td><a class="btn btn-ghost btn-sm" target="_blank" href="<?= base_url($row['file_path']) ?>">Open</a></td><td><?= e($row['note']) ?></td><td><span class="badge <?= $row['status']==='approved'?'done':($row['status']==='rejected'?'danger':'warn') ?>"><?= e($row['status']) ?></span></td><td><?= e($row['created_at']) ?></td></tr><?php endforeach; ?></tbody></table></div>
<?php include __DIR__ . '/../includes/customer_footer.php'; ?>
