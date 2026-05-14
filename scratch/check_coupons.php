<?php
require './app/Bridge.php';
$db = new Database();
$coupons = $db->table('coupon')->get();
if (!empty($coupons)) {
    foreach($coupons as $c) {
        echo "Code: " . ($c['code'] ?? 'N/A') . " | Status: " . ($c['status'] ?? 'N/A') . "\n";
    }
} else {
    echo "No coupons found in database.\n";
}
