<?php
require 'configs/database.php';
require 'app/core/database/Connection.php';
require 'app/core/database/QueryBuilder.php';
require 'app/core/database/Database.php';
$GLOBALS['dbConfig'] = $config['database'];
$db = new Database();

echo "Product Variants Columns:\n";
print_r($db->query("DESCRIBE product_variants")->fetchAll(PDO::FETCH_ASSOC));

echo "\nOrder Item Columns:\n";
print_r($db->query("DESCRIBE order_item")->fetchAll(PDO::FETCH_ASSOC));

echo "\nLatest 5 rows in purchase_order_details:\n";
print_r($db->query("SELECT * FROM purchase_order_details LIMIT 5")->fetchAll(PDO::FETCH_ASSOC));
