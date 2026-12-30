<?php require 'include/app.php'; $title='Home'; require 'include/header.php'; ?>
<h3 class="text-center mb-3">Featured Categories</h3><div class="row g-3 justify-content-center mb-5">
<?php foreach ($cats as $c): ?><div class="col-6 col-md-3"><a class="cat" href="category.php?pref=<?= $c['category_id'] ?>">
<?php if ($c['category_image']): ?><img src="admin/assets/img/category/<?= e($c['category_image']) ?>" alt=""><?php else: ?><div class="thumb" style="aspect-ratio:2/1"></div><?php endif ?><?= e($c['category_name']) ?></a></div><?php endforeach ?></div>
<h3 class="text-center mb-3">Our Products</h3>
<?php products(array_slice($all, 0, 12), 'index.php'); require 'include/footer.php';