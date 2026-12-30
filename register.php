<?php require 'include/app.php';
if (isset($_POST['register'])) {
    if (!preg_match('/^\d{10}$/', trim($_POST['phone']))) go('register.php', 'Enter a 10-digit phone number');
    if (q("SELECT 1 FROM student WHERE register_number=?", trim($_POST['reg']))->num_rows)
        go('login.php', 'Register number already exists. Please log in.');
    q("INSERT INTO student (student_name,register_number,student_phone_number,student_password,student_status) VALUES (?,?,?,?,'Inactive')",
      trim($_POST['name']), trim($_POST['reg']), trim($_POST['phone']), password_hash($_POST['password'], PASSWORD_DEFAULT));
    go('login.php', 'Registration sent. You can log in after the admin approves it.');
}
$title='Register'; require 'include/header.php'; ?>
<form method="post" class="mx-auto" style="max-width:360px">
  <input name="name" class="form-control mb-3" placeholder="Name" required>
  <input name="reg" class="form-control mb-3" placeholder="Register number" required>
  <input name="phone" class="form-control mb-3" placeholder="Phone number" required>
  <input name="password" type="password" class="form-control mb-3" placeholder="Password" minlength="6" required>
  <button name="register" class="btn btn-cafe">Create account</button>
</form>
<?php require 'include/footer.php';