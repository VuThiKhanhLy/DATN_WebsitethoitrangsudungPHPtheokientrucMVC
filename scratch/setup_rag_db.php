<?php
require './app/Bridge.php';

$sql = "CREATE TABLE IF NOT EXISTS `knowledge_base` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `metadata` json DEFAULT NULL,
    `embedding` longtext DEFAULT NULL,
    `create_at` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

$db = new Database();
try {
    $db->query($sql);
    echo "Successfully created knowledge_base table.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
