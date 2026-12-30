<?php require 'include/app.php';
student();
$res=q("SELECT * FROM booking b JOIN student s ON s.student_id=b.student_id WHERE booking_id=? AND b.student_id=?",
       (int)($_GET['pref'] ?? 0), $_SESSION['student_id'])->fetch_assoc() ?: go('account.php','Unable to process');
$title='Order'; require 'include/header.php'; $total=0; $n=1; ?>
<p>Invoice <strong>#<?= e($res['barcode_number']) ?></strong></p>
<p><?= e($res['student_name']) ?><br><?= e($res['student_phone_number']) ?><br><?= e($res['student_address']) ?></p>
<table class="table table-striped"><tr><th>#</th><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr>
<?php foreach (q("SELECT i.item_name, t.quantity, t.price FROM temp t LEFT JOIN items i ON i.item_id=t.item_id WHERE t.token_number=?", $res['barcode_number']) as $r):
$total+=$amt=$r['price']*$r['quantity']; ?>
<tr><td><?= $n++ ?></td><td><?= e($r['item_name'] ?? 'Removed item') ?></td><td><?= $r['quantity'] ?></td><td><?= number_format($r['price'],2) ?></td><td><?= number_format($amt,2) ?></td></tr>
<?php endforeach ?></table>
<h4>Grand total: Rs. <?= number_format($total,2) ?></h4>
<?php require 'include/footer.php';