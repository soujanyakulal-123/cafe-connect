<?php require 'include/app.php'; $s=student();
if (isset($_POST['save'])) {
    $name=trim($_POST['student_name']); $phone=trim($_POST['student_phone_number']);
    if ($name === '' || !preg_match('/^\d{10}$/', $phone)) go('profile.php','Enter your name and a 10-digit phone number');
    $photo = upload('student') ?: $s['student_image'];   // keep the old photo if none is chosen
    q("UPDATE student SET student_name=?, student_email=?, student_phone_number=?, student_address=?, student_image=? WHERE student_id=?",
      $name, trim($_POST['student_email']), $phone, trim($_POST['student_address']), $photo, $s['student_id']);
    go('profile.php','Profile updated');
}
$title='Profile'; require 'include/header.php'; ?>
<form method="post" enctype="multipart/form-data" class="mx-auto" style="max-width:420px">
<?php if ($s['student_image']): ?><img width="140" class="d-block mx-auto mb-3" src="admin/assets/img/student/<?= e($s['student_image']) ?>" alt="Photo"><?php endif ?>
<p><b>Register number:</b> <?= e($s['register_number']) ?><br><b>Available credit:</b> Rs. <?= e($s['balance']) ?></p>
<?php foreach (['student_name'=>['Full name','text'],'student_email'=>['Email','email'],'student_phone_number'=>['Phone number','tel'],'student_address'=>['Address','text']] as $k=>[$label,$type]): ?>
<label><?= $label ?></label><input type="<?= $type ?>" name="<?= $k ?>" class="form-control mb-3" value="<?= e($s[$k]) ?>">
<?php endforeach ?>
<label>Photo</label><input type="file" name="image" accept="image/*" class="form-control mb-3">
<button name="save" class="btn btn-cafe">Save changes</button>
<a href="password.php" class="ms-3"><u>Change password</u></a>
</form>
<?php require 'include/footer.php';