<?php
$pdo = new PDO('mysql:host=localhost;dbname=ecommerce', 'root', '');
$stmt = $pdo->prepare('SELECT * FROM attribute_value WHERE attribute_id = ?');
$stmt->execute([35]);
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
