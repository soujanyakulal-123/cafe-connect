<?php require 'include/app.php';
if (isset($_GET['logout'])) { session_destroy(); header('Location: index.php'); exit; }
if (isset($_POST['login'])) {
    $u=q("SELECT * FROM student WHERE register_number=? AND student_status='Active'", $_POST['reg'])->fetch_assoc();
    if ($u && password_verify($_POST['password'], $u['student_password'])) { session_regenerate_id(true); $_SESSION['student_id']=$u['student_id']; go('index.php'); }
    go('login.php','Wrong details, or your account is not approved yet');
}
$title='Login'; require 'include/header.php'; ?>
<form method="post" class="mx-auto" style="max-width:360px"><input name="reg" class="form-control mb-3" placeholder="Register number" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required><button name="login" class="btn btn-cafe">Login</button></form>
<p class="text-center mt-3">New student? <a href="register.php"><u>Create an account</u></a></p>
<?php require 'include/footer.php';