<?php
$pdo = new PDO('mysql:host=localhost;dbname=ecommerce', 'root', '');

$tables_to_check = ['purchase_order', 'purchase_order_details', 'withdraw_requests', 'wallet_transactions', 'ratings'];

foreach ($tables_to_check as $table) {
    echo "--- $table ---\n";
    try {
        $stmt = $pdo->query("DESCRIBE `$table`");
        print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
    } catch (Exception $e) {
        echo "Table $table does not exist.\n";
    }
}
