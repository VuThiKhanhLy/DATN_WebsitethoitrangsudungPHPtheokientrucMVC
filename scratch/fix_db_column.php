<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // Default XAMPP
$db   = 'ecommerce';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("ALTER TABLE product_variants ADD COLUMN sale_price INT(11) DEFAULT 0 AFTER price");
    echo "SUCCESS: Column 'sale_price' added to 'product_variants' table.";
} catch (PDOException $e) {
    if ($e->getCode() == '42S21') {
        echo "ALREADY EXISTS: Column 'sale_price' already exists.";
    } else {
        echo "ERROR: " . $e->getMessage();
    }
}
?>
