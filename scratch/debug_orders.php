<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=ecommerce', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Orders on 2026-05-07:\n";
    $stmt = $pdo->prepare("SELECT id, order_code, total_money, order_date FROM orders WHERE DATE(order_date) = '2026-05-07'");
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    print_r($orders);

    foreach ($orders as $order) {
        echo "\nOrder ID: {$order['id']} (Code: {$order['order_code']})\n";
        $stmt2 = $pdo->prepare("SELECT price, quantity FROM order_item WHERE order_id = ?");
        $stmt2->execute([$order['id']]);
        $items = $stmt2->fetchAll(PDO::FETCH_ASSOC);
        print_r($items);
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
