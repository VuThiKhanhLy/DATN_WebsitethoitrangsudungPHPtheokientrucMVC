<?php
$dsn = "mysql:host=localhost;dbname=ecommerce;charset=utf8";
$conn = new PDO($dsn, 'root', '');

$order_code = 'uo1741776271327';

// 1. Tìm order_id
$stmt = $conn->prepare("SELECT id FROM orders WHERE order_code = ?");
$stmt->execute([$order_code]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if ($order) {
    $order_id = $order['id'];
    
    // 2. Xóa order_item trước
    $conn->prepare("DELETE FROM order_item WHERE order_id = ?")->execute([$order_id]);
    
    // 3. Xóa trong bảng payment nếu có liên kết
    $conn->prepare("DELETE FROM payment WHERE order_id = ?")->execute([$order_id]);
    
    // 4. Cuối cùng xóa order
    $conn->prepare("DELETE FROM orders WHERE id = ?")->execute([$order_id]);
    
    echo "Đơn hàng #$order_code đã được xóa thành công.";
} else {
    echo "Không tìm thấy đơn hàng #$order_code.";
}


