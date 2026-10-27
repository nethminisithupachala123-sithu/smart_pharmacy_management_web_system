<?php
$pageTitle = 'Categories';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
require_role(['admin','staff']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $image = trim($_POST['image_url'] ?? '');
    $status = $_POST['status'] ?? 'active';
    if (!$name) {
        flash('error','Category name is required.');
    } elseif (isset($_POST['save'])) {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE categories SET name=?, image_url=?, status=? WHERE id=?");
            $stmt->execute([$name,$image,$status,$id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO categories (name,image_url,status) VALUES (?,?,?)");
            $stmt->execute([$name,$image,$status]);
        }
        flash('success','Category saved.');
        redirect('admin/categories.php');
    }
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM categories WHERE id=?")->execute([(int)$_GET['delete']]);
    flash('success','Category deleted.');
    redirect('admin/categories.php');
}
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}
$rows = $pdo->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll();
include __DIR__ . '/../includes/admin_header.php';
?>
<section class="panel">
    <div class="panel-head"><h2><?= $edit ? 'Update Category' : 'Add Category' ?></h2></div>
    <form method="post" class="form-grid">
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <label>Name<input name="name" value="<?= e($edit['name'] ?? '') ?>" required></label>
        <label>Image URL<input name="image_url" value="<?= e($edit['image_url'] ?? '') ?>"></label>
        <label>Status<select name="status"><option value="active" <?= ($edit['status'] ?? '')==='active'?'selected':'' ?>>Active</option><option value="inactive" <?= ($edit['status'] ?? '')==='inactive'?'selected':'' ?>>Inactive</option></select></label>
        <div class="field-full actions"><button class="btn btn-primary" name="save" type="submit">Save Category</button><a class="btn btn-soft" href="categories.php">Clear</a></div>
    </form>
</section>
<section class="panel">
    <div class="panel-head"><h2>Category List</h2></div>
    <div class="table-wrap"><table><thead><tr><th>Name</th><th>Status</th><th>Created</th><th>Action</th></tr></thead><tbody><?php foreach ($rows as $row): ?><tr><td><?= e($row['name']) ?></td><td><span class="badge <?= $row['status']==='active'?'done':'warn' ?>"><?= e($row['status']) ?></span></td><td><?= e($row['created_at']) ?></td><td class="actions"><a class="btn btn-soft btn-sm" href="?edit=<?= (int)$row['id'] ?>">Edit</a><a class="btn btn-danger btn-sm" data-confirm="Delete this category?" href="?delete=<?= (int)$row['id'] ?>">Delete</a></td></tr><?php endforeach; ?></tbody></table></div>
</section>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
