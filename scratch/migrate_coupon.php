<?php
$dsn = "mysql:host=localhost;dbname=ecommerce;charset=utf8";
$conn = new PDO($dsn, 'root', '');
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

try {
    // 1. Increase title length to 200
    $conn->exec("ALTER TABLE coupon MODIFY title VARCHAR(200) NOT NULL");
    echo "Successfully increased title length to 200.\n";

    // 2. Standardize legacy data types (Shipping = 1)
    $stmt = $conn->prepare("UPDATE coupon SET type = 1 WHERE (title LIKE ? OR title LIKE ?) AND type = 0");
    $stmt->execute(['%vận chuyển%', '%freeship%']);
    echo "Standardized " . $stmt->rowCount() . " legacy coupons to Shipping type (1).\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
