<?php
require 'configs/database.php';
require 'app/core/database/Connection.php';
require 'app/core/database/QueryBuilder.php';
require 'app/core/database/Database.php';
$GLOBALS['dbConfig'] = $config['database'];
$db = new Database();

$res = $db->query("SELECT order_date FROM orders ORDER BY order_date DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
echo "Latest order dates:\n";
print_r($res);

$res = $db->query("SELECT MIN(order_date) as min_date, MAX(order_date) as max_date FROM orders")->fetch(PDO::FETCH_ASSOC);
echo "Date Range: {$res['min_date']} to {$res['max_date']}\n";
