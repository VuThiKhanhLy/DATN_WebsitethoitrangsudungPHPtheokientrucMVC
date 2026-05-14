<?php
$pdo = new PDO('mysql:host=localhost;dbname=ecommerce', 'root', '');
$stmt = $pdo->query('SELECT * FROM attribute');
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
