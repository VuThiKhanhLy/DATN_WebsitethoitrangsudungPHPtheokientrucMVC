<?php
require 'configs/database.php';
require 'app/core/database/Connection.php';
require 'app/core/database/QueryBuilder.php';
require 'app/core/database/Database.php';
$GLOBALS['dbConfig'] = $config['database'];
$db = new Database();

$res = $db->query("SELECT COUNT(*) FROM visitors")->fetchColumn();
echo "Visitors rows: $res\n";

$res = $db->query("SELECT SUM(visit_count) FROM visitors")->fetchColumn();
echo "Total visits: $res\n";
