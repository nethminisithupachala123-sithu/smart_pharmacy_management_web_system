<?php
$pageTitle = 'Suppliers';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
require_role(['admin','staff']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $data = [trim($_POST['name'] ?? ''), trim($_POST['contact_person'] ?? ''), trim($_POST['phone'] ?? ''), trim($_POST['email'] ?? ''), trim($_POST['address'] ?? ''), $_POST['status'] ?? 'active'];
    if (!$data[0]) { flash('error','Supplier name is required.'); }
    else {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE suppliers SET name=?, contact_person=?, phone=?, email=?, address=?, status=? WHERE id=?");
            $stmt->execute([...$data,$id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO suppliers (name,contact_person,phone,email,address,status) VALUES (?,?,?,?,?,?)");
            $stmt->execute($data);
        }
        flash('success','Supplier saved.');
        redirect('admin/suppliers.php');
    }
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM suppliers WHERE id=?")->execute([(int)$_GET['delete']]);
    flash('success','Supplier deleted.');
    redirect('admin/suppliers.php');
}
$edit = null;
if (isset($_GET['edit'])) { $stmt=$pdo->prepare("SELECT * FROM suppliers WHERE id=?"); $stmt->execute([(int)$_GET['edit']]); $edit=$stmt->fetch(); }
$rows = $pdo->query("SELECT * FROM suppliers ORDER BY id DESC")->fetchAll();
include __DIR__ . '/../includes/admin_header.php';
?>
<section class="panel">
    <div class="panel-head"><h2><?= $edit ? 'Update Supplier' : 'Add Supplier' ?></h2></div>
    <form method="post" class="form-grid">
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <label>Name<input name="name" value="<?= e($edit['name'] ?? '') ?>" required></label>
        <label>Contact Person<input name="contact_person" value="<?= e($edit['contact_person'] ?? '') ?>"></label>
        <label>Phone<input name="phone" value="<?= e($edit['phone'] ?? '') ?>"></label>
        <label>Email<input type="email" name="email" value="<?= e($edit['email'] ?? '') ?>"></label>
        <label>Status<select name="status"><option value="active" <?= ($edit['status'] ?? '')==='active'?'selected':'' ?>>Active</option><option value="inactive" <?= ($edit['status'] ?? '')==='inactive'?'selected':'' ?>>Inactive</option></select></label>
        <label class="field-full">Address<textarea name="address"><?= e($edit['address'] ?? '') ?></textarea></label>
        <div class="field-full actions"><button class="btn btn-primary" type="submit">Save Supplier</button><a class="btn btn-soft" href="suppliers.php">Clear</a></div>
    </form>
</section>
<section class="panel">
    <div class="panel-head"><h2>Supplier List</h2></div>
    <div class="table-wrap"><table><thead><tr><th>Name</th><th>Phone</th><th>Email</th><th>Status</th><th>Action</th></tr></thead><tbody><?php foreach ($rows as $row): ?><tr><td><strong><?= e($row['name']) ?></strong><br><small><?= e($row['contact_person']) ?></small></td><td><?= e($row['phone']) ?></td><td><?= e($row['email']) ?></td><td><span class="badge <?= $row['status']==='active'?'done':'warn' ?>"><?= e($row['status']) ?></span></td><td class="actions"><a class="btn btn-soft btn-sm" href="?edit=<?= (int)$row['id'] ?>">Edit</a><a class="btn btn-danger btn-sm" data-confirm="Delete this supplier?" href="?delete=<?= (int)$row['id'] ?>">Delete</a></td></tr><?php endforeach; ?></tbody></table></div>
</section>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
