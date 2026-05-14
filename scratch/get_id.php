<?php
require_once 'app/Bridge.php';
$db = new DB();
$res = $db->query('SELECT id FROM product LIMIT 1')->fetch(PDO::FETCH_ASSOC);
echo $res['id'] ?? 'NO_PRODUCT';
?>
