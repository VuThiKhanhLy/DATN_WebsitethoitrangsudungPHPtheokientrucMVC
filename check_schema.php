<?php
require_once './app/core/database/Connection.php';
require './configs/database.php';
$dbConfig = array_filter($config['database']);
$conn = Connection::getInstance($dbConfig);

$stmt = $conn->query("DESCRIBE user");
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($results as $row) {
    echo $row['Field'] . " (" . $row['Type'] . ")\n";
}
