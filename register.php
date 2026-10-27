<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';
$pageTitle = 'Register';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$name || !$email || strlen($password) < 6) {
        flash('error','Please enter name, email and a password with at least 6 characters.');
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name,email,phone,address,password,role,status) VALUES (?,?,?,?,?,'customer','active')");
            $stmt->execute([$name,$email,$phone,$address,password_hash($password, PASSWORD_DEFAULT)]);
            flash('success','Account created. Please login.');
            redirect('login.php');
        } catch (Exception $e) {
            flash('error','Email already exists or account could not be created.');
        }
    }
}
include __DIR__ . '/includes/public_header.php';
?>
<section class="auth-shell">
    <form method="post" class="auth-card form-stack">
        <?php show_flash(); ?>
        <h1>Create account</h1>
        <p>Register as a customer to track orders and prescriptions.</p>
        <label>Name<input name="name" required></label>
        <label>Email<input type="email" name="email" required></label>
        <label>Phone<input name="phone"></label>
        <label>Address<textarea name="address"></textarea></label>
        <label>Password<input type="password" name="password" minlength="6" required></label>
        <button class="btn btn-primary" type="submit">Register</button>
        <a href="<?= base_url('login.php') ?>">Already have an account?</a>
    </form>
</section>
<?php include __DIR__ . '/includes/public_footer.php'; ?>
