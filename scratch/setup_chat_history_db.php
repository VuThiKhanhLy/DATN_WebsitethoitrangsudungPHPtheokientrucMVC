<?php
require './app/Bridge.php';

$sql = "CREATE TABLE IF NOT EXISTS `chat_histories` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `user_id` int(11) DEFAULT NULL,
    `session_id` varchar(100) DEFAULT NULL,
    `role` varchar(20) NOT NULL COMMENT 'user or model',
    `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `create_at` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

$db = new Database();
try {
    $db->query($sql);
    echo "Successfully created chat_histories table.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
