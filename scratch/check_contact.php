<?php
require 'configs/database.php';
require 'app/core/database/Connection.php';
require 'app/core/database/QueryBuilder.php';
require 'app/core/database/Database.php';
$GLOBALS['dbConfig'] = $config['database'];

// Mock App class to avoid fatal error
class App {
    public static $app;
    public function loadError($a, $b) {}
}

$db = new Database();

echo "contact_help structure:\n";
print_r($db->query("DESCRIBE contact_help")->fetchAll(PDO::FETCH_ASSOC));

echo "\nLatest contact_help data:\n";
print_r($db->query("SELECT * FROM contact_help ORDER BY create_at DESC LIMIT 2")->fetchAll(PDO::FETCH_ASSOC));
