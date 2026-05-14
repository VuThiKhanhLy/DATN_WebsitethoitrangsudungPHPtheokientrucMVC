<?php
$pdo = new PDO('mysql:host=localhost;dbname=ecommerce', 'root', '');
$pdo->exec('ALTER TABLE product ADD COLUMN video TEXT NULL AFTER thumb');
echo "Done";
