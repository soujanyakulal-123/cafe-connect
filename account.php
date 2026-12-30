<?php require 'include/app.php'; $s=student(); $title='Account'; require 'include/header.php';
foreach (q("SELECT * FROM booking WHERE student_id=? ORDER BY booking_id DESC", $s['student_id']) as $b)
    echo "<div class='d-flex justify-content-between mb-4'><div>ORDER NO: {$b['barcode_number']}<br><small>Date: " . date('d, M Y', strtotime($b['booked_on'])) . " | " . e($b['status']) . "</small></div><a class='btn btn-cafe align-self-center' href='order.php?pref={$b['booking_id']}'>View</a></div>";
if (!q("SELECT 1 FROM booking WHERE student_id=?", $s['student_id'])->num_rows) echo '<p>No orders yet.</p>';
require 'include/footer.php';