<?php
$pageTitle = 'Medicine Stock';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
require_role(['admin','staff']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $fields = [
        trim($_POST['sku'] ?? ''), trim($_POST['name'] ?? ''), trim($_POST['generic_name'] ?? ''), (int)($_POST['category_id'] ?? 0) ?: null, (int)($_POST['supplier_id'] ?? 0) ?: null,
        trim($_POST['manufacturer'] ?? ''), trim($_POST['description'] ?? ''), trim($_POST['image_url'] ?? ''), trim($_POST['batch_no'] ?? ''),
        (float)($_POST['cost_price'] ?? 0), (float)($_POST['price'] ?? 0), (int)($_POST['stock'] ?? 0), (int)($_POST['reorder_level'] ?? 0), trim($_POST['expiry_date'] ?? '') ?: null, $_POST['status'] ?? 'active'
    ];
    if (!$fields[0] || !$fields[1]) {
        flash('error','SKU and medicine name are required.');
    } else {
        try {
            if ($id) {
                $stmt = $pdo->prepare("UPDATE medicines SET sku=?, name=?, generic_name=?, category_id=?, supplier_id=?, manufacturer=?, description=?, image_url=?, batch_no=?, cost_price=?, price=?, stock=?, reorder_level=?, expiry_date=?, status=? WHERE id=?");
                $stmt->execute([...$fields,$id]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO medicines (sku,name,generic_name,category_id,supplier_id,manufacturer,description,image_url,batch_no,cost_price,price,stock,reorder_level,expiry_date,status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
                $stmt->execute($fields);
                $medicineId = $pdo->lastInsertId();
                $pdo->prepare("INSERT INTO stock_movements (medicine_id,type,qty,reference,created_by) VALUES (?,?,?,?,?)")->execute([$medicineId,'in',$fields[11],'Opening stock',current_user()['id']]);
            }
            flash('success','Medicine saved successfully.');
            redirect('admin/medicines.php');
        } catch (Exception $e) {
            flash('error','SKU already exists or data could not be saved.');
        }
    }
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM medicines WHERE id=?")->execute([(int)$_GET['delete']]);
    flash('success','Medicine deleted.');
    redirect('admin/medicines.php');
}
$edit = null;
if (isset($_GET['edit'])) { $stmt=$pdo->prepare("SELECT * FROM medicines WHERE id=?"); $stmt->execute([(int)$_GET['edit']]); $edit=$stmt->fetch(); }
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$suppliers = $pdo->query("SELECT * FROM suppliers ORDER BY name")->fetchAll();
$q = trim($_GET['q'] ?? '');
if ($q) {
    $stmt = $pdo->prepare("SELECT m.*, c.name category_name, s.name supplier_name FROM medicines m LEFT JOIN categories c ON c.id=m.category_id LEFT JOIN suppliers s ON s.id=m.supplier_id WHERE m.name LIKE ? OR m.sku LIKE ? OR m.generic_name LIKE ? ORDER BY m.id DESC");
    $like = "%$q%";
    $stmt->execute([$like,$like,$like]);
    $rows = $stmt->fetchAll();
} else {
    $rows = $pdo->query("SELECT m.*, c.name category_name, s.name supplier_name FROM medicines m LEFT JOIN categories c ON c.id=m.category_id LEFT JOIN suppliers s ON s.id=m.supplier_id ORDER BY m.id DESC")->fetchAll();
}
include __DIR__ . '/../includes/admin_header.php';
?>
<section class="panel">
    <div class="panel-head"><h2><?= $edit ? 'Update Medicine' : 'Add Medicine' ?></h2><a class="btn btn-soft btn-sm" href="reports.php">Stock Report</a></div>
    <form method="post" class="form-grid">
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <label>SKU<input name="sku" value="<?= e($edit['sku'] ?? '') ?>" required></label>
        <label>Name<input name="name" value="<?= e($edit['name'] ?? '') ?>" required></label>
        <label>Generic Name<input name="generic_name" value="<?= e($edit['generic_name'] ?? '') ?>"></label>
        <label>Category<select name="category_id"><option value="">Select</option><?php foreach ($categories as $cat): ?><option value="<?= (int)$cat['id'] ?>" <?= (int)($edit['category_id'] ?? 0)===(int)$cat['id']?'selected':'' ?>><?= e($cat['name']) ?></option><?php endforeach; ?></select></label>
        <label>Supplier<select name="supplier_id"><option value="">Select</option><?php foreach ($suppliers as $supplier): ?><option value="<?= (int)$supplier['id'] ?>" <?= (int)($edit['supplier_id'] ?? 0)===(int)$supplier['id']?'selected':'' ?>><?= e($supplier['name']) ?></option><?php endforeach; ?></select></label>
        <label>Manufacturer<input name="manufacturer" value="<?= e($edit['manufacturer'] ?? '') ?>"></label>
        <label>Batch No<input name="batch_no" value="<?= e($edit['batch_no'] ?? '') ?>"></label>
        <label>Cost Price<input type="number" step="0.01" name="cost_price" value="<?= e($edit['cost_price'] ?? 0) ?>"></label>
        <label>Selling Price<input type="number" step="0.01" name="price" value="<?= e($edit['price'] ?? 0) ?>"></label>
        <label>Stock<input type="number" name="stock" value="<?= e($edit['stock'] ?? 0) ?>"></label>
        <label>Reorder Level<input type="number" name="reorder_level" value="<?= e($edit['reorder_level'] ?? 10) ?>"></label>
        <label>Expiry Date<input type="date" name="expiry_date" value="<?= e($edit['expiry_date'] ?? '') ?>"></label>
        <label>Status<select name="status"><option value="active" <?= ($edit['status'] ?? '')==='active'?'selected':'' ?>>Active</option><option value="inactive" <?= ($edit['status'] ?? '')==='inactive'?'selected':'' ?>>Inactive</option></select></label>
        <label class="field-full">Image URL<input name="image_url" value="<?= e($edit['image_url'] ?? '') ?>"></label>
        <label class="field-full">Description<textarea name="description"><?= e($edit['description'] ?? '') ?></textarea></label>
        <div class="field-full actions"><button class="btn btn-primary" type="submit">Save Medicine</button><a class="btn btn-soft" href="medicines.php">Clear</a></div>
    </form>
</section>
<section class="panel">
    <div class="panel-head"><h2>Medicine List</h2><form class="search-row" method="get"><input type="search" name="q" placeholder="Search SKU, name, generic" value="<?= e($q) ?>"><button class="btn btn-dark" type="submit">Search</button></form></div>
    <div class="table-wrap"><table><thead><tr><th>Medicine</th><th>Category</th><th>Supplier</th><th>Price</th><th>Stock</th><th>Expiry</th><th>Status</th><th>Action</th></tr></thead><tbody><?php foreach ($rows as $row): ?><tr><td><strong><?= e($row['name']) ?></strong><br><small><?= e($row['sku']) ?> | <?= e($row['generic_name']) ?></small></td><td><?= e($row['category_name']) ?></td><td><?= e($row['supplier_name']) ?></td><td><?= money($row['price']) ?></td><td><span class="badge <?= $row['stock'] <= $row['reorder_level'] ? 'warn' : 'done' ?>"><?= (int)$row['stock'] ?></span></td><td><span class="badge <?= is_expired($row['expiry_date']) ? 'danger' : 'done' ?>"><?= e($row['expiry_date']) ?></span></td><td><?= e($row['status']) ?></td><td class="actions"><a class="btn btn-soft btn-sm" href="?edit=<?= (int)$row['id'] ?>">Edit</a><a class="btn btn-danger btn-sm" data-confirm="Delete this medicine?" href="?delete=<?= (int)$row['id'] ?>">Delete</a></td></tr><?php endforeach; ?></tbody></table></div>
</section>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
