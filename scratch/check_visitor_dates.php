<?php
require 'configs/database.php';
require 'app/core/database/Connection.php';
require 'app/core/database/QueryBuilder.php';
require 'app/core/database/Database.php';
$GLOBALS['dbConfig'] = $config['database'];

// Mock App class
class App {
    public static $app;
    public function loadError($a, $b) {}
}

$db = new Database();

echo "Today is: " . date('Y-m-d') . " (" . date('l') . ")\n";
echo "Visitors data:\n";
print_r($db->query("SELECT * FROM visitors ORDER BY visit_date DESC LIMIT 14")->fetchAll(PDO::FETCH_ASSOC));
