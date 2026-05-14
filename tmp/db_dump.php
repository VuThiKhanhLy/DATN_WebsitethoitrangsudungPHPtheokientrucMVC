<?php
require_once 'app/core/database/QueryBuilder.php';
require_once 'app/core/database/Connect.php';

// Mock some base logic to connect
define('_DIR_ROOT', __DIR__);
include 'config/config.php';

$conn = mysqli_connect('localhost', 'root', '', 'ecommerce');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT id, fullname, email, role_id FROM user WHERE email LIKE '%admin%' OR role_id IN (1, 2, 3, 4, 5)";
$result = mysqli_query($conn, $sql);

echo "--- User Data ---\n";
while($row = mysqli_fetch_assoc($result)) {
    print_r($row);
}

$sql2 = "SELECT id, name FROM role";
$result2 = mysqli_query($conn, $sql2);
echo "\n--- Role Data ---\n";
while($row2 = mysqli_fetch_assoc($result2)) {
    print_r($row2);
}
?>
