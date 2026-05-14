<?php
require 'configs/database.php';
require 'app/core/database/Connection.php';
require 'app/core/database/QueryBuilder.php';
require 'app/core/database/Database.php';
$GLOBALS['dbConfig'] = $config['database'];
$db = new Database();

$res = $db->query("SELECT title FROM product LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
echo "Product titles:\n";
print_r($res);
