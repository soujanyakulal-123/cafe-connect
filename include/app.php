<?php
session_set_cookie_params(["samesite"=>"Lax"]);
session_start();
require_once __DIR__ . '/../config/connection.php';

function q($sql, ...$p) {               // prepared query: stops SQL injection
    global $conn, $changed;
    $s = $conn->prepare($sql);
    if ($p) $s->bind_param(str_repeat('s', count($p)), ...$p);
    $s->execute();
    $changed = $s->affected_rows;
    return $s->get_result();
}
function e($v) { return htmlspecialchars((string)$v); }
function go($url, $msg = '') {
    if ($msg) $_SESSION['msg'] = $msg;
    header("Location: $url"); exit;
}
if (isset($_GET['add_to_cart'])) {      // price is read from the database at checkout, not the URL
    $id = (int)($_GET['id'] ?? 0);
    if (q("SELECT 1 FROM items WHERE item_id=? AND item_status='Active'", $id)->num_rows)
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    $back = basename($_SERVER['PHP_SELF']);
    if (isset($_GET['pref'])) $back .= '?pref=' . (int)$_GET['pref'];
    go($back, 'Product added to cart');
}
function products($rows, $page, $pref = '') {
    echo '<div class="row g-3">';
    foreach ($rows as $r) {
        $img = $r['item_image'] ? '<img src="admin/assets/img/product/' . e($r['item_image']) . '" alt="' . e($r['item_name']) . '">' : '';
        echo "<div class='col-6 col-md-3'><div class='item'><div class='thumb'>$img</div>
        <small>" . e($r['category_name']) . "</small>
        <h5><a href='product.php?pref={$r['item_id']}'>" . e($r['item_name']) . "</a></h5>
        <p>Rs. " . number_format($r['item_price'], 2) . "</p>
        " . ($r['item_status']=='Sold out' ? "<span class='btn btn-secondary disabled'>Out of stock</span>"
          : "<a class='btn btn-cafe' href='$page?id={$r['item_id']}&add_to_cart" . ($pref ? "&pref=$pref" : '') . "'>Add to cart</a>") . "</div></div>";
    }
    echo '</div>';
}
const ITEMS = "SELECT i.*, c.category_name FROM items i JOIN category c ON c.category_id=i.category_id WHERE i.item_status IN ('Active','Sold out') AND c.category_status='Active'";
function upload($dir) {
    $f = $_FILES['image'] ?? null;
    if (!$f || $f['error'] || !($i = getimagesize($f['tmp_name']))) return '';
    $ext = [IMAGETYPE_JPEG=>'jpg', IMAGETYPE_PNG=>'png', IMAGETYPE_WEBP=>'webp'][$i[2]] ?? '';
    if (!$ext) return '';
    $name = uniqid() . ".$ext";
    move_uploaded_file($f['tmp_name'], __DIR__ . "/../admin/assets/img/$dir/$name");
    return $name;
}
function student() {
    $s = q("SELECT * FROM student WHERE student_id=? AND student_status='Active'", $_SESSION['student_id'] ?? 0)->fetch_assoc();
    return $s ?: go('login.php', 'Kindly login to proceed');
}