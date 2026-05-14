<?php
$pdo = new PDO('mysql:host=localhost;dbname=ecommerce', 'root', '');
$stmt = $pdo->query("SHOW TABLES");
$tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
foreach ($tables as $table) {
    echo "--- $table ---\n";
    $stmt2 = $pdo->query("DESCRIBE `$table`");
    print_r($stmt2->fetchAll(PDO::FETCH_ASSOC));
}
