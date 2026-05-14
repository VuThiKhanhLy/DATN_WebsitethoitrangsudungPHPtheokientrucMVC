<?php
$pdo = new PDO('mysql:host=localhost;dbname=ecommerce', 'root', '');
echo "--- orders ---\n";
$stmt = $pdo->query("DESCRIBE orders");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
echo "\n--- order_item ---\n";
$stmt = $pdo->query("DESCRIBE order_item");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
