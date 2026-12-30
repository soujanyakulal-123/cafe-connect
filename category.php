<?php require 'include/app.php';
$id=(int)($_GET['pref'] ?? 0);
$cat=q("SELECT * FROM category WHERE category_id=?", $id)->fetch_assoc() ?: go('index.php','Unable to process');
$title=$cat['category_name']; require 'include/header.php'; ?>
<div class="row"><aside class="col-md-3"><h5>Categories</h5>
<?php foreach (q("SELECT * FROM category WHERE category_status='Active'") as $c): ?>
<p><a href="category.php?pref=<?= $c['category_id'] ?>" class="<?= $c['category_id']==$id?'fw-bold':'' ?>"><?= e($c['category_name']) ?></a></p>
<?php endforeach ?><h5>Recently added</h5>
<?php foreach (q(ITEMS . " ORDER BY item_id DESC LIMIT 5") as $r): ?>
<p><a href="product.php?pref=<?= $r['item_id'] ?>"><?= e($r['item_name']) ?></a>, Rs. <?= number_format($r['item_price'],2) ?></p>
<?php endforeach ?></aside>
<div class="col-md-9"><?php products(q(ITEMS . " AND i.category_id=?", $id), 'category.php', $id); ?></div></div>
<?php require 'include/footer.php';