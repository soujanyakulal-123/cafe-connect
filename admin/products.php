<?php require '../include/app.php';
if (empty($_SESSION['admin'])) go('admin-login.php');

function upload($dir) {                 // images only
    $f = $_FILES['image'] ?? null;
    if (!$f || $f['error'] || !($i = getimagesize($f['tmp_name']))) return '';
    $ext = [IMAGETYPE_JPEG=>'jpg', IMAGETYPE_PNG=>'png', IMAGETYPE_WEBP=>'webp'][$i[2]] ?? '';
    if (!$ext) return '';
    $name = uniqid() . ".$ext";
    move_uploaded_file($f['tmp_name'], "assets/img/$dir/$name");
    return $name;
}
if (isset($_POST['category'])) {
    q("INSERT INTO category (category_name,category_image) VALUES (?,?)", $_POST['name'], upload('category'));
    go('products.php', 'Category added');
}
if (isset($_POST['item'])) {
    q("INSERT INTO items (category_id,item_name,item_price,item_image) VALUES (?,?,?,?)",
      $_POST['cat'], $_POST['name'], $_POST['price'], upload('product'));
    go('products.php', 'Item added');
}
if (isset($_POST['toggle'])) {
    q("UPDATE items SET item_status=IF(item_status='Active','Inactive','Active') WHERE item_id=?", $_POST['toggle']);
    go('products.php');
}
?>
<!DOCTYPE html>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<div class="container py-4">
<p class="text-success"><?= e($_SESSION['msg'] ?? '') ?><?php unset($_SESSION['msg']) ?></p>

<h4>Add category</h4>
<form method="post" enctype="multipart/form-data">
  <input class="form-control mb-2" name="name" placeholder="Category name" required>
  <input class="form-control mb-2" type="file" name="image">
  <button class="btn btn-success" name="category">Add category</button>
</form>

<h4 class="mt-4">Add item</h4>
<form method="post" enctype="multipart/form-data">
  <select class="form-select mb-2" name="cat">
  <?php foreach (q("SELECT * FROM category") as $c)
      echo "<option value='{$c['category_id']}'>" . e($c['category_name']) . "</option>"; ?>
  </select>
  <input class="form-control mb-2" name="name" placeholder="Item name" required>
  <input class="form-control mb-2" name="price" type="number" step="0.01" min="0" placeholder="Price" required>
  <input class="form-control mb-2" type="file" name="image">
  <button class="btn btn-success" name="item">Add item</button>
</form>

<form method="post">
<table class="table mt-4">
<?php foreach (q("SELECT * FROM items") as $r)
    echo "<tr><td>" . e($r['item_name']) . "</td><td>{$r['item_price']}</td>
    <td><button class='btn btn-sm btn-outline-secondary' name='toggle' value='{$r['item_id']}'>{$r['item_status']}</button></td></tr>"; ?>
</table>
</form>
</div>