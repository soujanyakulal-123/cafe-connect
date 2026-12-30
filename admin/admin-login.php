<?php require '../include/app.php';
if (isset($_POST['login'])) {
    $u=q("SELECT * FROM login_master WHERE user_name=?", $_POST['name'])->fetch_assoc();
    if ($u && password_verify($_POST['password'], $u['user_password'])) { session_regenerate_id(true); $_SESSION['admin']=true; go('admin.php'); }
    $err='Invalid credentials you have entered';
} ?>
<!DOCTYPE html><meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<form method="post" class="container mt-5" style="max-width:360px"><h4>Sign in</h4>
<p class="text-danger"><?= e($err ?? '') ?></p>
<input class="form-control mb-2" name="name" placeholder="Username" required>
<input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
<button class="btn btn-danger w-100" name="login">Sign in</button></form>