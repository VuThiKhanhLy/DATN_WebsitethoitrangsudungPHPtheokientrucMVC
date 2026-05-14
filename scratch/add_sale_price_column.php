<?php
require_once 'app/core/database/Connection.php';
require_once 'app/core/database/DBShare.php';
require_once 'app/core/database/QueryBuilder.php';
require_once 'app/core/database/Database.php';

// Load config manually
include 'configs/database.php';

$db = new Database($config['database']); // Pass config to Database if needed or rely on Connection::getInstance
// Re-check Connection::getInstance in Database.php
$db = new Database(); 
// Wait, Database constructor usually pulls from $config.
// Let's just use PDO directly to be safe and fast.

$dbConfig = $config['database'];
try {
    $dsn = "mysql:host={$dbConfig['host']};dbname={$dbConfig['db']};charset=utf8";
    $pdo = new PDO($dsn, $dbConfig['user'], $dbConfig['password']);
    $pdo->exec("ALTER TABLE product_variants ADD COLUMN sale_price INT(11) DEFAULT 0");
    echo "COLUMN ADDED SUCCESSFULLY";
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "COLUMN ALREADY EXISTS";
    } else {
        echo "ERROR: " . $e->getMessage();
    }
}
?>
