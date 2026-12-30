<?php require '../include/app.php';
if (empty($_SESSION['admin'])) go('admin-login.php');
if (isset($_GET['logout'])) { session_destroy(); header('Location: admin-login.php'); exit; }
// section => [table, key, image folder, image column, fields]
$S=['category'=>['category','category_id','category','category_image',['category_name'=>'Category name','category_status'=>'Status']],
'items'=>['items','item_id','product','item_image',['item_name'=>'Product name','category_id'=>'Category','item_price'=>'Price','item_description'=>'Description','item_status'=>'Status']],
'students'=>['student','student_id','student','student_image',['student_name'=>'Name','register_number'=>'Register number','student_email'=>'Email','student_address'=>'Address','student_phone_number'=>'Phone number','balance'=>'Balance','student_status'=>'Status']],
'staff'=>['staff','staff_id','','',['staff_name'=>'Staff name','staff_phone'=>'Phone number','staff_email'=>'Email','staff_status'=>'Status']],
'order'=>['booking','booking_id','','',['barcode_number'=>'Token number','serving_time'=>'Serving time','student_id'=>'Register number','booked_on'=>'Ordered on','status'=>'Status']]];
$p=isset($S[$_GET['p'] ?? '']) ? $_GET['p'] : 'category';
[$table,$key,$dir,$imgcol,$fields]=$S[$p];
if ($_SERVER['REQUEST_METHOD']=='POST' && $p=='order') {
    if (isset($_POST['served'])) q("UPDATE booking SET status='Served' WHERE booking_id=? AND status='Order Placed'", $_POST['served']);
    if (isset($_POST['cancel'])) {          // cancel once, and give the credit back
        $conn->begin_transaction();
        q("UPDATE booking SET status='Cancelled' WHERE booking_id=? AND status='Order Placed'", $_POST['cancel']);
        if ($changed == 1) {
            q("UPDATE student s JOIN booking b ON b.student_id=s.student_id SET s.balance=s.balance+
               (SELECT COALESCE(SUM(price*quantity),0) FROM temp WHERE token_number=b.barcode_number) WHERE b.booking_id=?", $_POST['cancel']);
            $_SESSION['msg']='Order cancelled and credit refunded';
        }
        $conn->commit();
    }
    go('admin.php?p=order');
}
if (isset($_POST['reset']) && $p=='students') {
    $s=q("SELECT student_phone_number FROM student WHERE student_id=?", $_POST['reset'])->fetch_assoc();
    if ($s && $s['student_phone_number']) {
        q("UPDATE student SET student_password=? WHERE student_id=?", password_hash($s['student_phone_number'], PASSWORD_DEFAULT), $_POST['reset']);
        go('admin.php?p=students', 'Password reset to the phone number of the student');
    }
    go('admin.php?p=students', 'Add a phone number first, then reset');
}
if ($_SERVER['REQUEST_METHOD']=='POST') {
    try {
    if (isset($_POST['delete']) && ($p=='items' || $p=='category')) q("UPDATE $table SET " . ($p=='items'?'item_status':'category_status') . "='Inactive' WHERE $key=?", $_POST['delete']);
    elseif (isset($_POST['delete'])) q("DELETE FROM $table WHERE $key=?", $_POST['delete']);
    else {
        $data=[]; foreach ($fields as $k=>$l) $data[$k]=$_POST[$k] ?? '';
        if ($p=='students' && $data['balance']==='') $data['balance']=0;
        if ($dir && ($img=upload($dir))) $data[$imgcol]=$img;
        $id=(int)($_POST['id'] ?? 0);
        if ($id) q("UPDATE $table SET " . implode('=?,', array_keys($data)) . "=? WHERE $key=?", ...[...array_values($data), $id]);
        else {
            if ($p=='students') $data['student_password']=password_hash($data['student_phone_number'], PASSWORD_DEFAULT);
            q("INSERT INTO $table (" . implode(',', array_keys($data)) . ") VALUES (" . rtrim(str_repeat('?,', count($data)), ',') . ")", ...array_values($data));
        }
    }
    } catch (mysqli_sql_exception $ex) { $_SESSION['msg']='Not saved: check for a duplicate register number or a missing value.'; }
    go("admin.php?p=$p");
}
$edit=isset($_GET['edit']) ? q("SELECT * FROM $table WHERE $key=?", $_GET['edit'])->fetch_assoc() : null; ?>
<!DOCTYPE html><meta name="viewport" content="width=device-width, initial-scale=1"><title>Cafe Connect admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<style>body{background:#f0f2f5}aside{background:#26272b;min-height:95vh;border-radius:12px}aside a{display:block;color:#fff;padding:10px;border-radius:6px;text-decoration:none}.on,.head,.btn-pink{background:#e0456a!important;color:#fff}</style>
<div class="container-fluid p-3"><div class="row"><aside class="col-md-2 p-3"><h5 class="text-white">Cafe Connect</h5>
<?php foreach ($S as $k=>$v) echo "<a class='" . ($k==$p?'on':'') . "' href='?p=$k'>" . ucfirst($k) . "</a>"; ?><a href="admin-password.php">Change password</a><a href="?logout">Logout</a></aside>
<section class="col-md-10"><h5 class="head p-3 rounded">Manage <?= ucfirst($p) ?></h5>
<?php if (!empty($_SESSION['msg'])) { echo "<div class='alert alert-warning'>" . e($_SESSION['msg']) . "</div>"; unset($_SESSION['msg']); } ?>
<?php if ($p!='order'): ?><form method="post" enctype="multipart/form-data" class="card p-3 mb-3 <?= $edit||isset($_GET['add'])?'':'d-none' ?>">
<h6><?= $edit?'Edit':'Add' ?></h6><input type="hidden" name="id" value="<?= e($edit[$key] ?? '') ?>"><div class="row g-2">
<?php if ($dir) echo "<div class='col-md-6'>Image<input class='form-control' type='file' name='image'></div>";
foreach ($fields as $k=>$l) { echo "<div class='col-md-6'>$l";
  if (str_ends_with($k,'status')) { echo "<select class='form-select' name='$k'>"; foreach ($k=='item_status' ? ['Active','Sold out','Inactive'] : ['Active','Inactive'] as $o) echo "<option" . (($edit[$k] ?? '')==$o?' selected':'') . ">$o</option>"; echo "</select>"; }
  elseif ($k=='category_id') { echo "<select class='form-select' name='$k'>"; foreach (q("SELECT * FROM category") as $c) echo "<option value='{$c['category_id']}'" . (($edit[$k] ?? '')==$c['category_id']?' selected':'') . ">" . e($c['category_name']) . "</option>"; echo "</select>"; }
  else echo "<input class='form-control' name='$k' value='" . e($edit[$k] ?? '') . "'" . (in_array($k,['item_price','balance'])?" type='number' step='0.01' min='0' required":'') . ">";
  echo "</div>"; } ?></div><button class="btn btn-pink mt-3">Submit</button></form><?php endif ?>
<div class="card table-responsive"><table class="table align-middle mb-0"><tr><th>Sl no</th><?php if ($dir) echo '<th>Image</th>'; foreach ($fields as $l) echo "<th>$l</th>"; ?><th>Action</th></tr>
<?php $n=1; foreach (q("SELECT * FROM $table ORDER BY $key" . ($p=='order'?' DESC':'')) as $r) { echo '<tr><td>' . $n++ . '</td>';
if ($dir) echo "<td><img width='50' src='assets/img/$dir/" . e($r[$imgcol]) . "' alt=''></td>";
foreach ($fields as $k=>$l) echo '<td>' . e($k=='student_id' ? (q("SELECT register_number FROM student WHERE student_id=?", $r[$k])->fetch_row()[0] ?? 'Removed') : ($k=='category_id' ? q("SELECT category_name FROM category WHERE category_id=?", $r[$k])->fetch_row()[0] ?? '' : $r[$k])) . '</td>';
if ($p=='order') { echo "<td>"; foreach (q("SELECT i.item_name,t.quantity FROM temp t JOIN items i ON i.item_id=t.item_id WHERE token_number=?", $r['barcode_number']) as $t) echo e($t['item_name']) . " x {$t['quantity']}<br>"; if ($r['status']=='Order Placed') echo "<form method='post'><button class='btn btn-sm btn-success' name='served' value='{$r['booking_id']}'>Mark served</button> <button class='btn btn-sm btn-outline-danger' name='cancel' value='{$r['booking_id']}' onclick=\"return confirm('Cancel and refund?')\">Cancel &amp; refund</button></form>"; echo "</td></tr>"; }
else echo "<td class='text-nowrap'>" . ($p=='students' ? "<form method='post' class='d-inline' onsubmit=\"return confirm('Reset password to phone number?')\"><button class='btn btn-sm btn-outline-secondary' name='reset' value='{$r[$key]}'>Reset password</button></form> " : '') . "<a href='?p=$p&edit={$r[$key]}'>&#9998;</a> <form method='post' class='d-inline' onsubmit=\"return confirm('Delete?')\"><button class='btn btn-sm' name='delete' value='{$r[$key]}'>&#128465;</button></form></td></tr>"; } ?></table></div>
<?php if ($p!='order') echo "<a class='btn btn-light float-end mt-3' href='?p=$p&add'>add</a>"; ?></section></div></div>