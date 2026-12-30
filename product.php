<?php require 'include/app.php';
$r=q(ITEMS . " AND item_id=?", (int)($_GET['pref'] ?? 0))->fetch_assoc() ?: go('index.php','Product not found');
$title=$r['item_name']; require 'include/header.php'; ?>
<div class="row"><div class="col-md-5"><?php if ($r['item_image']): ?><img class="w-100" src="admin/assets/img/product/<?= e($r['item_image']) ?>" alt=""><?php endif ?></div>
<div class="col-md-7"><h4><?= e($r['item_name']) ?></h4><p class="text-muted"><?= e($r['category_name']) ?></p><h5>Rs. <?= number_format($r['item_price'],2) ?></h5>
<p><?= e($r['item_description']) ?></p><?php if ($r['item_status']=='Sold out'): ?><span class="btn btn-secondary disabled">Out of stock</span><?php else: ?><a class="btn btn-cafe" href="product.php?add_to_cart&id=<?= $r['item_id'] ?>&pref=<?= $r['item_id'] ?>">Add to cart</a><?php endif ?></div></div>
<?php require 'include/footer.php';