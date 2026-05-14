<?php
$pdo = new PDO('mysql:host=localhost;dbname=ecommerce', 'root', '');
$stmt = $pdo->query("SELECT TABLE_NAME, COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE COLUMN_NAME = 'order_id' AND TABLE_SCHEMA = 'ecommerce'");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
