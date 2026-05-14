<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=ecommerce', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $queries = [
        "ALTER TABLE `cart` MODIFY `totalPrice` BIGINT NOT NULL DEFAULT 0",
        "ALTER TABLE `coupon` MODIFY `min_amount` BIGINT NOT NULL DEFAULT 0",
        "ALTER TABLE `orders` MODIFY `total_money` BIGINT NOT NULL DEFAULT 0",
        "ALTER TABLE `order_item` MODIFY `price` BIGINT NOT NULL DEFAULT 0",
        "ALTER TABLE `order_item` MODIFY `total_money` BIGINT NOT NULL DEFAULT 0",
        "ALTER TABLE `product` MODIFY `price` BIGINT NOT NULL DEFAULT 0",
        "ALTER TABLE `product_variants` MODIFY `price` BIGINT NOT NULL DEFAULT 0",
        "ALTER TABLE `product_variants` MODIFY `sale_price` BIGINT NOT NULL DEFAULT 0",
        "ALTER TABLE `purchase_order_details` MODIFY `price` BIGINT NOT NULL DEFAULT 0",
        "ALTER TABLE `user` MODIFY `wallet_balance` BIGINT NOT NULL DEFAULT 0",
        "ALTER TABLE `wallet_transactions` MODIFY `amount` BIGINT NOT NULL DEFAULT 0",
        "ALTER TABLE `withdraw_requests` MODIFY `amount` BIGINT NOT NULL DEFAULT 0"
    ];

    foreach ($queries as $sql) {
        echo "Executing: $sql ... ";
        try {
            $pdo->exec($sql);
            echo "Done.\n";
        } catch (Exception $e) {
            echo "Failed: " . $e->getMessage() . "\n";
        }
    }

    // Optional tables
    $optional = [
        "ALTER TABLE `purchase_order` MODIFY `total_money` BIGINT NOT NULL DEFAULT 0",
    ];
    foreach ($optional as $sql) {
        try {
            $pdo->exec($sql);
            echo "Executed optional: $sql\n";
        } catch (Exception $e) {}
    }

    echo "\nDatabase migration completed.\n";

} catch (Exception $e) {
    echo "Critical Error: " . $e->getMessage();
}
