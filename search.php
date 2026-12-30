<?php require 'include/app.php'; $title='Search'; require 'include/header.php';
$found=q(ITEMS . " AND i.item_name LIKE ?", '%' . trim($_GET['s'] ?? '') . '%');
if ($found->num_rows) products($found, 'index.php'); else echo '<p>No food items found.</p>'; require 'include/footer.php';