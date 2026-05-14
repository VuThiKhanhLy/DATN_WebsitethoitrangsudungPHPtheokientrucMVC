<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=ecommerce', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->beginTransaction();

    $orderId = 46;

    echo "Deleting order ID $orderId...\n";

    // Delete from order_item
    $stmt1 = $pdo->prepare("DELETE FROM order_item WHERE order_id = ?");
    $stmt1->execute([$orderId]);
    echo "Deleted " . $stmt1->rowCount() . " rows from order_item.\n";

    // Delete from payment
    $stmt2 = $pdo->prepare("DELETE FROM payment WHERE order_id = ?");
    $stmt2->execute([$orderId]);
    echo "Deleted " . $stmt2->rowCount() . " rows from payment.\n";

    // Delete from orders
    $stmt3 = $pdo->prepare("DELETE FROM orders WHERE id = ?");
    $stmt3->execute([$orderId]);
    echo "Deleted " . $stmt3->rowCount() . " rows from orders.\n";

    $pdo->commit();
    echo "Transaction committed successfully.\n";
} catch (Exception $e) {
    if (isset($pdo)) $pdo->rollBack();
    echo "Error: " . $e->getMessage();
}
