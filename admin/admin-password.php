<?php require '../include/app.php';
if (empty($_SESSION['admin'])) go('admin-login.php');
if (isset($_POST['save'])) {
    $u=q("SELECT * FROM login_master WHERE user_type='Admin' LIMIT 1")->fetch_assoc();
    if (!password_verify($_POST['old'], $u['user_password'])) go('admin-password.php','Current password is wrong');
    if (strlen($_POST['new']) < 8 || $_POST['new'] !== $_POST['again']) go('admin-password.php','New passwords must match and have 8 or more characters');
    q("UPDATE login_master SET user_password=? WHERE user_name=?", password_hash($_POST['new'], PASSWORD_DEFAULT), $u['user_name']);
    go('admin-password.php','Password changed');
} ?>
<!DOCTYPE html><meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<form method="post" class="container mt-5" style="max-width:360px"><h4>Change admin password</h4>
<p class="text-primary"><?= e($_SESSION['msg'] ?? '') ?><?php unset($_SESSION['msg']) ?></p>
<input class="form-control mb-2" type="password" name="old" placeholder="Current password" required>
<input class="form-control mb-2" type="password" name="new" placeholder="New password" minlength="8" required>
<input class="form-control mb-2" type="password" name="again" placeholder="New password again" minlength="8" required>
<button class="btn btn-success w-100" name="save">Save</button>
<a class="d-block mt-3" href="admin.php">Back to admin</a></form>