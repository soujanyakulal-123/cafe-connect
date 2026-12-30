<?php require 'include/app.php'; $s=student();
if (isset($_POST['new'])) {
    if (!password_verify($_POST['old'], $s['student_password'])) go('password.php','Current password is wrong');
    q("UPDATE student SET student_password=? WHERE student_id=?", password_hash($_POST['new'], PASSWORD_DEFAULT), $s['student_id']);
    go('password.php','Password updated successfully');
}
$title='Change Password'; require 'include/header.php'; ?>
<form method="post" class="mx-auto" style="max-width:360px"><label>Current password</label><input type="password" name="old" class="form-control mb-3" required>
<label>New password</label><input type="password" name="new" minlength="6" class="form-control mb-3" required><button class="btn btn-dark rounded-pill px-4">Update</button></form>
<?php require 'include/footer.php';