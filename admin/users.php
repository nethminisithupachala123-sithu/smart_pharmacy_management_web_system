<?php
$pageTitle = 'System Users';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $role = $_POST['role'] ?? 'staff';
    $status = $_POST['status'] ?? 'active';
    $password = $_POST['password'] ?? '';
    if (!$name || !$email || !in_array($role, ['admin','staff'], true)) {
        flash('error','Name, email and role are required.');
    } else {
        try {
            if ($id) {
                if ($password) {
                    $stmt = $pdo->prepare("UPDATE users SET name=?,email=?,phone=?,role=?,status=?,password=? WHERE id=? AND role IN ('admin','staff')");
                    $stmt->execute([$name,$email,$phone,$role,$status,password_hash($password, PASSWORD_DEFAULT),$id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET name=?,email=?,phone=?,role=?,status=? WHERE id=? AND role IN ('admin','staff')");
                    $stmt->execute([$name,$email,$phone,$role,$status,$id]);
                }
            } else {
                $stmt = $pdo->prepare("INSERT INTO users (name,email,phone,password,role,status) VALUES (?,?,?,?,?,?)");
                $stmt->execute([$name,$email,$phone,password_hash($password ?: 'Admin@123', PASSWORD_DEFAULT),$role,$status]);
            }
            flash('success','User saved.');
            redirect('admin/users.php');
        } catch (Exception $e) {
            flash('error','User could not be saved. Email may already exist.');
        }
    }
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id !== (int)current_user()['id']) {
        $pdo->prepare("DELETE FROM users WHERE id=? AND role IN ('admin','staff')")->execute([$id]);
        flash('success','User deleted.');
    }
    redirect('admin/users.php');
}
$edit = null;
if (isset($_GET['edit'])) { $stmt=$pdo->prepare("SELECT * FROM users WHERE id=? AND role IN ('admin','staff')"); $stmt->execute([(int)$_GET['edit']]); $edit=$stmt->fetch(); }
$rows = $pdo->query("SELECT * FROM users WHERE role IN ('admin','staff') ORDER BY id DESC")->fetchAll();
include __DIR__ . '/../includes/admin_header.php';
?>
<section class="panel">
    <div class="panel-head"><h2><?= $edit ? 'Update User' : 'Add Admin / Staff' ?></h2></div>
    <form method="post" class="form-grid">
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <label>Name<input name="name" value="<?= e($edit['name'] ?? '') ?>" required></label>
        <label>Email<input type="email" name="email" value="<?= e($edit['email'] ?? '') ?>" required></label>
        <label>Phone<input name="phone" value="<?= e($edit['phone'] ?? '') ?>"></label>
        <label>Role<select name="role"><option value="admin" <?= ($edit['role'] ?? '')==='admin'?'selected':'' ?>>admin</option><option value="staff" <?= ($edit['role'] ?? '')==='staff'?'selected':'' ?>>staff</option></select></label>
        <label>Status<select name="status"><option value="active" <?= ($edit['status'] ?? '')==='active'?'selected':'' ?>>active</option><option value="inactive" <?= ($edit['status'] ?? '')==='inactive'?'selected':'' ?>>inactive</option></select></label>
        <label>Password<input type="password" name="password" placeholder="Leave empty to keep current password"></label>
        <div class="field-full actions"><button class="btn btn-primary" type="submit">Save User</button><a class="btn btn-soft" href="users.php">Clear</a></div>
    </form>
</section>
<section class="panel">
    <div class="panel-head"><h2>System User List</h2></div>
    <div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Status</th><th>Action</th></tr></thead><tbody><?php foreach ($rows as $row): ?><tr><td><?= e($row['name']) ?></td><td><?= e($row['email']) ?></td><td><?= e($row['phone']) ?></td><td><?= e($row['role']) ?></td><td><span class="badge <?= $row['status']==='active'?'done':'warn' ?>"><?= e($row['status']) ?></span></td><td class="actions"><a class="btn btn-soft btn-sm" href="?edit=<?= (int)$row['id'] ?>">Edit</a><?php if ((int)$row['id'] !== (int)current_user()['id']): ?><a data-confirm="Delete this user?" class="btn btn-danger btn-sm" href="?delete=<?= (int)$row['id'] ?>">Delete</a><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div>
</section>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
