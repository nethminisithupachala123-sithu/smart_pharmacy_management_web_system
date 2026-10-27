<?php
$pageTitle = 'Sales & Billing';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
require_role(['admin','staff']);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_sale'])) {
    $medicineId = (int)($_POST['medicine_id'] ?? 0);
    $qty = max(1, (int)($_POST['qty'] ?? 1));
    $customerName = trim($_POST['customer_name'] ?? 'Walk-in Customer');
    $customerPhone = trim($_POST['customer_phone'] ?? '');
    $customerAddress = trim($_POST['customer_address'] ?? '');
    $discount = max(0, (float)($_POST['discount'] ?? 0));
    $stmt = $pdo->prepare("SELECT * FROM medicines WHERE id=? AND status='active'");
    $stmt->execute([$medicineId]);
    $medicine = $stmt->fetch();
    if (!$medicine) {
        flash('error','Please select a valid medicine.');
    } elseif ($medicine['stock'] < $qty) {
        flash('error','Not enough stock available.');
    } else {
        try {
            $pdo->beginTransaction();
            $subtotal = $qty * (float)$medicine['price'];
            $total = max(0, $subtotal - $discount);
            $invoice = 'POS-' . date('Ymd-His') . '-' . rand(100,999);
            $stmt = $pdo->prepare("INSERT INTO orders (invoice_no,customer_name,customer_phone,customer_address,subtotal,discount,tax,total,status,payment_status,payment_method,created_by) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->execute([$invoice,$customerName,$customerPhone,$customerAddress,$subtotal,$discount,0,$total,'completed','paid','Cash',current_user()['id']]);
            $orderId = $pdo->lastInsertId();
            $pdo->prepare("INSERT INTO order_items (order_id,medicine_id,medicine_name,qty,price,total) VALUES (?,?,?,?,?,?)")->execute([$orderId,$medicine['id'],$medicine['name'],$qty,$medicine['price'],$subtotal]);
            $pdo->prepare("UPDATE medicines SET stock = stock - ? WHERE id=?")->execute([$qty,$medicine['id']]);
            $pdo->prepare("INSERT INTO stock_movements (medicine_id,type,qty,reference,created_by) VALUES (?,?,?,?,?)")->execute([$medicine['id'],'out',$qty,$invoice,current_user()['id']]);
            $pdo->commit();
            flash('success','Sale completed. Invoice ' . $invoice . ' created.');
            redirect('admin/invoice.php?id=' . $orderId);
        } catch (Exception $e) {
            $pdo->rollBack();
            flash('error','Sale could not be completed.');
        }
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order'])) {
    $orderStatus = $_POST['status'] ?? 'pending';
    $paymentStatus = $_POST['payment_status'] ?? 'pending';
    $orderId = (int)($_POST['order_id'] ?? 0);
    $pdo->prepare("UPDATE orders SET status=?, payment_status=? WHERE id=?")->execute([$orderStatus,$paymentStatus,$orderId]);
    flash('success','Order updated.');
    redirect('admin/sales.php');
}
$medicines = $pdo->query("SELECT * FROM medicines WHERE status='active' ORDER BY name")->fetchAll();
$orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC LIMIT 80")->fetchAll();
include __DIR__ . '/../includes/admin_header.php';
?>
<div class="grid-2">
    <section class="panel">
        <div class="panel-head"><h2>Create POS Sale</h2></div>
        <form method="post" class="form-grid two">
            <label class="field-full">Medicine<select name="medicine_id" data-medicine-select required><option value="">Select medicine</option><?php foreach ($medicines as $m): ?><option data-price="<?= e($m['price']) ?>" value="<?= (int)$m['id'] ?>"><?= e($m['name']) ?> | Stock <?= (int)$m['stock'] ?> | <?= money($m['price']) ?></option><?php endforeach; ?></select></label>
            <label>Quantity<input data-sale-qty type="number" name="qty" min="1" value="1" required></label>
            <label>Unit Price<input data-sale-price type="number" value="0.00" readonly></label>
            <label>Customer Name<input name="customer_name" value="Walk-in Customer"></label>
            <label>Phone<input name="customer_phone"></label>
            <label>Discount<input type="number" step="0.01" name="discount" value="0"></label>
            <label class="field-full">Address<textarea name="customer_address"></textarea></label>
            <div class="field-full mini-item"><strong>Total</strong><strong data-sale-total>Rs. 0.00</strong></div>
            <div class="field-full"><button class="btn btn-primary" name="create_sale" type="submit">Complete Sale</button></div>
        </form>
    </section>
    <section class="panel">
        <div class="panel-head"><h2>Today Summary</h2><a href="reports.php" class="btn btn-soft btn-sm">Reports</a></div>
        <?php
        $today = $pdo->query("SELECT COUNT(*) orders_count, COALESCE(SUM(total),0) total FROM orders WHERE DATE(created_at)=CURDATE()")->fetch();
        $pending = $pdo->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn();
        ?>
        <div class="mini-list">
            <div class="mini-item"><span>Today Invoices</span><strong><?= (int)$today['orders_count'] ?></strong></div>
            <div class="mini-item"><span>Today Amount</span><strong><?= money($today['total']) ?></strong></div>
            <div class="mini-item"><span>Pending Orders</span><strong><?= (int)$pending ?></strong></div>
        </div>
    </section>
</div>
<section class="panel">
    <div class="panel-head"><h2>Orders & Invoices</h2></div>
    <div class="table-wrap"><table><thead><tr><th>Invoice</th><th>Customer</th><th>Total</th><th>Status</th><th>Payment</th><th>Date</th><th>Action</th></tr></thead><tbody><?php foreach ($orders as $order): ?><tr><td><?= e($order['invoice_no']) ?></td><td><strong><?= e($order['customer_name'] ?: 'Walk-in Customer') ?></strong><br><small><?= e($order['customer_phone']) ?></small></td><td><?= money($order['total']) ?></td><td><span class="badge <?= $order['status']==='completed'?'done':($order['status']==='cancelled'?'danger':'warn') ?>"><?= e($order['status']) ?></span></td><td><?= e($order['payment_status']) ?></td><td><?= e($order['created_at']) ?></td><td class="actions"><a class="btn btn-soft btn-sm" href="invoice.php?id=<?= (int)$order['id'] ?>">Invoice</a><form method="post" class="actions"><input type="hidden" name="order_id" value="<?= (int)$order['id'] ?>"><select name="status"><option <?= $order['status']==='pending'?'selected':'' ?>>pending</option><option <?= $order['status']==='processing'?'selected':'' ?>>processing</option><option <?= $order['status']==='completed'?'selected':'' ?>>completed</option><option <?= $order['status']==='cancelled'?'selected':'' ?>>cancelled</option></select><select name="payment_status"><option <?= $order['payment_status']==='pending'?'selected':'' ?>>pending</option><option <?= $order['payment_status']==='paid'?'selected':'' ?>>paid</option><option <?= $order['payment_status']==='refunded'?'selected':'' ?>>refunded</option></select><button class="btn btn-primary btn-sm" name="update_order">Save</button></form></td></tr><?php endforeach; ?></tbody></table></div>
</section>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
