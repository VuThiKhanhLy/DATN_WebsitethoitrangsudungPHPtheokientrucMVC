<?php
$pdo = new PDO('mysql:host=localhost;dbname=ecommerce', 'root', '');
$stmt = $pdo->query("SELECT TABLE_NAME, COLUMN_NAME, DATA_TYPE, COLUMN_TYPE 
                     FROM INFORMATION_SCHEMA.COLUMNS 
                     WHERE TABLE_SCHEMA = 'ecommerce' 
                     AND (COLUMN_NAME LIKE '%price%' 
                          OR COLUMN_NAME LIKE '%money%' 
                          OR COLUMN_NAME LIKE '%amount%' 
                          OR COLUMN_NAME LIKE '%revenue%' 
                          OR COLUMN_NAME LIKE '%profit%'
                          OR COLUMN_NAME LIKE '%balance%'
                          OR COLUMN_NAME LIKE '%spent%')
                     AND DATA_TYPE = 'int'");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
