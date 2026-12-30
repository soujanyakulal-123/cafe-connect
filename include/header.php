<?php $cats = q("SELECT * FROM category WHERE category_status='Active'")->fetch_all(MYSQLI_ASSOC);
$all = q(ITEMS . " ORDER BY c.category_id, i.item_id")->fetch_all(MYSQLI_ASSOC);
$link = fn($i) => "<a class='dropdown-item' href='product.php?pref={$i['item_id']}'>" . e($i['item_name']) . "</a>";
function menu($t) { echo "<li class='nav-item dropdown'><a class='nav-link dropdown-toggle' href='#' data-bs-toggle='dropdown'>$t</a>"; } ?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cafe Connect | <?= e($title) ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/style.css">
<script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></head><body>
<nav class="navbar navbar-expand-lg bg-white"><div class="container">
<a href="index.php"><img src="assets/images/logo.jpg" alt="Cafe Connect" height="52"></a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#m"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="m"><ul class="navbar-nav mx-auto"><li><a class="nav-link" href="index.php">Home</a></li>
<?php menu('Shop'); echo "<div class='dropdown-menu wide'>"; foreach ($cats as $c) { echo "<div><h6 class='dropdown-header'>" . e($c['category_name']) . "</h6>"; foreach ($all as $i) if ($i['category_id']==$c['category_id']) echo $link($i); echo "</div>"; } echo "</div></li>";
menu('Product'); echo "<div class='dropdown-menu wide'>"; foreach (array_chunk($all, 6) as $col) echo '<div>' . implode('', array_map($link, $col)) . '</div>'; echo "</div></li>";
menu('Category'); echo "<div class='dropdown-menu'>"; foreach ($cats as $c) echo "<a class='dropdown-item' href='category.php?pref={$c['category_id']}'>" . e($c['category_name']) . "</a>"; echo "</div></li>";
if (!empty($_SESSION['student_id'])) { menu('Account'); echo "<div class='dropdown-menu'>"; foreach (['account.php'=>'Account','profile.php'=>'Profile','password.php'=>'Change Password','login.php?logout'=>'Logout'] as $u=>$t) echo "<a class='dropdown-item' href='$u'>$t</a>"; echo "</div></li>"; }
else echo "<li><a class='nav-link' href='login.php'>Login</a></li>"; ?>
</ul><form action="search.php" class="me-3"><input class="form-control" name="s" placeholder="Search..."></form>
<a class="nav-link" href="cart.php">My Cart <span class="badge"><?= array_sum($_SESSION['cart'] ?? []) ?></span></a></div></div></nav>
<?php if ($title == 'Home'): ?><img class="hero" src="assets/images/hero.jpg" alt="South Indian meal">
<?php else: ?><header><h1><?= e($title) ?></h1></header><?php endif ?>
<main class="container py-4"><?php if ($title != 'Home') echo "<p><a href='index.php'>Home</a> / " . e($title) . "</p>";
if (!empty($_SESSION['msg'])) { echo "<div class='alert alert-success'>" . e($_SESSION['msg']) . "</div>"; unset($_SESSION['msg']); } ?>