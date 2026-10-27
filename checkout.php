<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';
$pageTitle = 'Checkout';
$_SESSION['cart'] = $_SESSION['cart'] ?? [];
if (!$_SESSION['cart']) { redirect('cart.php'); }
$items = [];
$subtotal = 0;
$ids = array_keys($_SESSION['cart']);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT * FROM medicines WHERE id IN ($placeholders)");
$stmt->execute($ids);
foreach ($stmt->fetchAll() as $product) {
    $qty = min((int)$_SESSION['cart'][$product['id']], (int)$product['stock']);
    if ($qty > 0) {
        $total = $qty * (float)$product['price'];
        $subtotal += $total;
        $items[] = ['product'=>$product,'qty'=>$qty,'total'=>$total];
    }
}
if (!$items) { flash('error','Selected products are out of stock.'); redirect('cart.php'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $method = trim($_POST['payment_method'] ?? 'Cash on Delivery');
    if (!$name || !$phone || !$address) {
        flash('error','Please fill all checkout details.');
    } else {
        try {
            $pdo->beginTransaction();
            $invoice = 'INV-' . date('Ymd-His') . '-' . rand(100,999);
            $customerId = is_logged_in() && current_user()['role'] === 'customer' ? current_user()['id'] : null;
            $stmt = $pdo->prepare("INSERT INTO orders (invoice_no,customer_id,customer_name,customer_phone,customer_address,subtotal,discount,tax,total,status,payment_status,payment_method,created_by) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->execute([$invoice,$customerId,$name,$phone,$address,$subtotal,0,0,$subtotal,'pending','pending',$method,$customerId]);
            $orderId = $pdo->lastInsertId();
            foreach ($items as $item) {
                $p = $item['product'];
                $pdo->prepare("INSERT INTO order_items (order_id,medicine_id,medicine_name,qty,price,total) VALUES (?,?,?,?,?,?)")->execute([$orderId,$p['id'],$p['name'],$item['qty'],$p['price'],$item['total']]);
                $pdo->prepare("UPDATE medicines SET stock = stock - ? WHERE id=?")->execute([$item['qty'],$p['id']]);
                $pdo->prepare("INSERT INTO stock_movements (medicine_id,type,qty,reference,created_by) VALUES (?,?,?,?,?)")->execute([$p['id'],'out',$item['qty'],$invoice,$customerId]);
            }
            $pdo->commit();
            $_SESSION['cart'] = [];
            flash('success','Order placed successfully. Your invoice number is ' . $invoice . '.');
            redirect(is_logged_in() && current_user()['role'] === 'customer' ? 'customer/orders.php' : 'products.php');
        } catch (Exception $e) {
            $pdo->rollBack();
            flash('error','Unable to place order. Please try again.');
        }
    }
}
$user = current_user();
include __DIR__ . '/includes/public_header.php';
?>
<section class="page-hero"><div class="container"><h1>Checkout</h1><p>Cash on delivery and pharmacy pickup order flow for Sri Lankan customers.</p></div></section>
<section class="section section-soft">
    <div class="container cart-grid">
        <form method="post" class="form-card form-stack">
            <?php show_flash(); ?>
            <h3>Customer details</h3>
            <label>Name<input name="name" value="<?= e($user['name'] ?? '') ?>" required></label>
            <label>Phone<input name="phone" value="<?= e($user['phone'] ?? '') ?>" required></label>
            <label>Delivery Address<textarea name="address" required><?= e($user['address'] ?? '') ?></textarea></label>
            <label>Payment Method<select name="payment_method"><option>Cash on Delivery</option><option>Pharmacy Pickup</option></select></label>
            <button class="btn btn-primary" type="submit">Place Order</button>
        </form>
        <aside class="cart-summary">
            <h3>Order items</h3>
            <?php foreach ($items as $item): ?><div class="product-meta"><span><?= e($item['product']['name']) ?> × <?= (int)$item['qty'] ?></span><strong><?= money($item['total']) ?></strong></div><?php endforeach; ?>
            <hr><div class="product-meta"><span>Total</span><strong><?= money($subtotal) ?></strong></div>
        </aside>
    </div>
</section>
<?php include __DIR__ . '/includes/public_footer.php'; ?>
