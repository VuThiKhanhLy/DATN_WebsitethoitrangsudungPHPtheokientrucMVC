<?php
// Bridge logic to load database
define('_DIR_ROOT', dirname(__DIR__) . '/app');
$config = [];
$directoryConfigs = './configs';
if (is_dir($directoryConfigs)) {
    $files = scandir($directoryConfigs);
    foreach ($files as $file) {
        if (is_file($directoryConfigs . '/' . $file)) {
            require_once($directoryConfigs . '/' . $file);
        }
    }
}

if (!empty($config['database'])) {
    require_once './app/core/database/Connection.php';
    require_once './app/core/database/QueryBuilder.php';
    require_once './app/core/database/Database.php';
    
    $db = new Database();
    try {
        $columns = $db->query("SHOW COLUMNS FROM banner")->get();
        echo "COLUMNS IN 'banner' TABLE:\n";
        foreach ($columns as $col) {
            echo "- " . $col['Field'] . " (" . $col['Type'] . ")\n";
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Config database not found.";
}
