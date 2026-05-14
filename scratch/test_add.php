<?php
require "app/core/database/Connection.php";
require "app/core/database/QueryBuilder.php";
require "app/core/database/Database.php";
$dbConfig = [
    "host" => "localhost",
    "db" => "ecommerce",
    "user" => "root",
    "password" => ""
];
$db = new Database();
$db->create("cart_item", [
    "cart_id" => 1,
    "product_variant_id" => 1,
    "quantity" => 1
]);
echo "Last Insert ID: " . $db->lastInsertId();

