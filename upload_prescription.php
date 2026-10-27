<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';
$pageTitle = 'Upload Prescription';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? (current_user()['name'] ?? ''));
    $phone = trim($_POST['phone'] ?? (current_user()['phone'] ?? ''));
    $note = trim($_POST['note'] ?? '');
    $path = upload_prescription($_FILES['prescription'] ?? []);
    if (!$name || !$phone) {
        flash('error','Please enter name and phone number.');
    } elseif ($path === false || $path === null) {
        flash('error','Please upload a JPG, PNG or PDF prescription.');
    } else {
        $userId = is_logged_in() ? current_user()['id'] : null;
        $stmt = $pdo->prepare("INSERT INTO prescriptions (user_id,customer_name,phone,note,file_path,status) VALUES (?,?,?,?,?,'pending')");
        $stmt->execute([$userId,$name,$phone,$note,$path]);
        flash('success','Prescription uploaded successfully. Pharmacy staff will review it.');
        redirect('upload_prescription.php');
    }
}
include __DIR__ . '/includes/public_header.php';
?>
<section class="page-hero"><div class="container"><h1>Upload prescription</h1><p>Upload a clear image or PDF. The pharmacy team can review it from the admin dashboard.</p></div></section>
<section class="section section-soft">
    <div class="container two-col">
        <form method="post" enctype="multipart/form-data" class="form-card form-stack">
            <?php show_flash(); ?>
            <label>Name<input name="name" value="<?= e(current_user()['name'] ?? '') ?>" required></label>
            <label>Phone<input name="phone" value="<?= e(current_user()['phone'] ?? '') ?>" required></label>
            <label>Prescription file<input type="file" name="prescription" accept=".jpg,.jpeg,.png,.pdf" required></label>
            <label>Note<textarea name="note" placeholder="Mention preferred pickup branch or message"></textarea></label>
            <button class="btn btn-primary" type="submit">Submit Prescription</button>
        </form>
        <div class="banner" style="display:block;min-height:420px">
            <span class="pill-label">Fast Review</span>
            <h2>Smart prescription workflow.</h2>
            <p>Admin and staff can review customer uploads, update status and contact customers through the phone number saved with each prescription.</p>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/public_footer.php'; ?>
