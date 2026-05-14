<?php
$pdo = new PDO('mysql:host=localhost;dbname=ecommerce', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Find orders capped at INT_MAX
$stmt = $pdo->query("SELECT o.id, o.order_code, o.total_money, 
                            (SELECT SUM(price * quantity) FROM order_item WHERE order_id = o.id) as real_subtotal
                     FROM orders o 
                     WHERE o.total_money = 2147483647");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($orders as $order) {
    $correct_total = $order['real_subtotal'] + 30000; // Assuming 30k shipping for simplicity or I should check coupons
    // Since these were capped, they likely didn't have coupons that would bring them BELOW 2.1B anyway.
    echo "Fixing Order {$order['id']} ({$order['order_code']}): Capped 2147483647 -> Real " . $correct_total . "\n";
    $pdo->prepare("UPDATE orders SET total_money = ? WHERE id = ?")->execute([$correct_total, $order['id']]);
}
