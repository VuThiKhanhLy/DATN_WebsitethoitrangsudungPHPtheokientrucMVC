<?php
require 'configs/database.php';
require 'app/core/database/Connection.php';
require 'app/core/database/QueryBuilder.php';
require 'app/core/database/Database.php';
$GLOBALS['dbConfig'] = $config['database'];
$db = new Database();

echo "Tables:\n";
print_r($db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN));

echo "\nLatest Orders:\n";
print_r($db->query("SELECT id, order_date, order_status_id, fullname FROM orders JOIN user ON orders.user_id = user.id ORDER BY order_date DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC));

echo "\nLatest Users:\n";
print_r($db->query("SELECT id, fullname, create_At FROM user ORDER BY create_At DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC));

// Check if contact table exists
$tables = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
if (in_array('help_contact', $tables)) {
    echo "\nLatest Contacts (help_contact):\n";
    print_r($db->query("SELECT id, fullname, create_at, feedback FROM help_contact ORDER BY create_at DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC));
}
