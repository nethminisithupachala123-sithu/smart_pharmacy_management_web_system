<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';
$pageTitle = 'Login';
if (is_logged_in()) {
    $role = current_user()['role'];
    redirect($role === 'customer' ? 'customer/dashboard.php' : 'admin/dashboard.php');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=? AND status='active' LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = ['id'=>$user['id'],'name'=>$user['name'],'email'=>$user['email'],'phone'=>$user['phone'],'role'=>$user['role'],'address'=>$user['address']];
        redirect($user['role'] === 'customer' ? 'customer/dashboard.php' : 'admin/dashboard.php');
    } else {
        flash('error','Invalid email or password.');
    }
}
include __DIR__ . '/includes/public_header.php';
?>
<section class="auth-shell">
    <form method="post" class="auth-card form-stack">
        <?php show_flash(); ?>
        <h1>Welcome back</h1>
        <p>Login to customer portal or staff dashboard.</p>
        <label>Email<input type="email" name="email" required placeholder="admin@gopharma.lk"></label>
        <label>Password<input type="password" name="password" required placeholder="Admin@123"></label>
        <button class="btn btn-primary" type="submit">Login</button>
        <p class="auth-note">Demo: admin@gopharma.lk / staff@gopharma.lk / customer@gopharma.lk password Admin@123</p>
        <a href="<?= base_url('register.php') ?>">Create a customer account</a>
    </form>
</section>
<?php include __DIR__ . '/includes/public_footer.php'; ?>
