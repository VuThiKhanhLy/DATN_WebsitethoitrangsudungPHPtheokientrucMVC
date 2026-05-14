<?php
require 'configs/database.php';
require 'app/core/database/Connection.php';
require 'app/core/database/QueryBuilder.php';
require 'app/core/database/Database.php';
$GLOBALS['dbConfig'] = $config['database'];
$db = new Database();

$days = [
    '2026-04-18' => 45,
    '2026-04-19' => 32,
    '2026-04-20' => 88,
    '2026-04-21' => 15
];

foreach ($days as $date => $count) {
    $sql = "INSERT INTO visitors (visit_date, visit_count) VALUES ('$date', $count) ON DUPLICATE KEY UPDATE visit_count = $count";
    $db->query($sql);
}
echo "Populated missing visitor data.\n";
