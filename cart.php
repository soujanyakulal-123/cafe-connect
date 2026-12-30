<?php require 'include/app.php';
if (isset($_GET['remove'])) { unset($_SESSION['cart'][(int)$_GET['remove']]); go('cart.php'); }
if (isset($_POST['qty'])) foreach ($_POST['qty'] as $id=>$n) if (isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id]=max(1,(int)$n);
$rows=[]; $total=0;
foreach ($_SESSION['cart'] ?? [] as $id=>$n) {
    $r=q(ITEMS . " AND i.item_status='Active' AND item_id=?",$id)->fetch_assoc();
    if ($r) { $rows[]=$r+['n'=>$n]; $total+=$r['item_price']*$n; }
    else { unset($_SESSION['cart'][$id]); go('cart.php','An item in your cart is out of stock and was removed. Please check your order.'); }
}
if (isset($_POST['order']) && $rows) {
    $s=student();
    if (empty($_POST['time'])) go('cart.php','Choose a serving time');
    $conn->begin_transaction();   // all of the order is saved, or none of it
    q("UPDATE student SET balance=balance-? WHERE student_id=? AND balance>=?", $total, $s['student_id'], $total);
    if ($changed < 1) go('cart.php','Not enough credit. Please recharge at the cafe.');
    $token=(string)random_int(100000000000,999999999999);
    q("INSERT INTO booking (student_id,barcode_number,serving_time) VALUES (?,?,?)", $s['student_id'], $token, $_POST['time']);
    foreach ($rows as $r) q("INSERT INTO temp (token_number,item_id,quantity,price) VALUES (?,?,?,?)", $token,$r['item_id'],$r['n'],$r['item_price']);
    $conn->commit();
    unset($_SESSION['cart']); go('account.php','Your order placed successfully');
}
$title='Checkout'; require 'include/header.php'; ?>
<form method="post" class="row"><div class="col-md-8"><h5>Your cart items</h5><table class="table align-middle"><tr><th>Product name</th><th>Price</th><th>Quantity</th><th>Total</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['item_name']) ?> <a class="text-danger" href="cart.php?remove=<?= $r['item_id'] ?>">&#128465;</a></td><td>Rs. <?= $r['item_price'] ?></td>
<td><input type="number" min="1" name="qty[<?= $r['item_id'] ?>]" value="<?= $r['n'] ?>" class="form-control" style="width:80px" onchange="this.form.submit()"></td><td>Rs. <?= number_format($r['item_price']*$r['n'],2) ?></td></tr><?php endforeach ?></table></div>
<?php if (!$rows): ?><p>Your cart is empty. <a href="index.php"><u>Browse food</u></a></p><?php endif ?>
<div class="col-md-4 <?= $rows ? '' : 'd-none' ?>"><h5>Total: Rs. <?= number_format($total,2) ?></h5><label>Serving time</label><input type="time" name="time" class="form-control mb-3">
<button name="order" class="btn btn-cafe" onclick="if(!this.form.time.value){this.form.time.required=true}">Place order</button></div></form>
<?php require 'include/footer.php';