<?php
// Bridge logic to load database
$config = [];
require_once './configs/database.php';
$dbConfig = $config['database']; // Database class uses global $dbConfig

require_once './app/core/database/Connection.php';
require_once './app/core/database/QueryBuilder.php';
require_once './app/core/database/Database.php';

$db = new Database();
try {
    // Add position column if not exists
    $columns = $db->query("SHOW COLUMNS FROM banner LIKE 'position'")->fetchAll();
    if (empty($columns)) {
        $db->query("ALTER TABLE banner ADD COLUMN position VARCHAR(50) DEFAULT 'slider' AFTER thumb");
        echo "Added 'position' column to 'banner' table.\n";
    } else {
        echo "'position' column already exists.\n";
    }

    // Update existing banners to 'slider'
    $db->query("UPDATE banner SET position = 'slider' WHERE position IS NULL OR position = ''");
    echo "Updated existing banners to 'slider' position.\n";

    // Insert hardcoded banners if they don't exist yet
    // Banner 2: Nam Giày thể thao
    $exists2 = $db->table('banner')->where('thumb', '=', 'public/client/images/banner/2.jpg')->getOne();
    if (!$exists2) {
        $db->create('banner', [
            'title' => 'nam<br> Giày thể thao',
            'name' => 'Hàng mới đến',
            'description' => 'Giảm giá 30%',
            'thumb' => 'public/client/images/banner/2.jpg',
            'position' => 'middle'
        ]);
        echo "Inserted Sneakers banner.\n";
    }

    // Banner 3: Đồng hồ thông minh
    $exists3 = $db->table('banner')->where('thumb', '=', 'public/client/images/banner/3.jpg')->getOne();
    if (!$exists3) {
        $db->create('banner', [
            'title' => 'Đồng hồ thông minh<br>',
            'name' => 'Xu hướng mới',
            'description' => 'Mua 3 mặt hàng bất kỳ và được <br>Giảm giá 20%',
            'thumb' => 'public/client/images/banner/3.jpg',
            'position' => 'middle'
        ]);
        echo "Inserted Smart Watch banner.\n";
    }

    // Banner 5: Sunglasses
    $exists5 = $db->table('banner')->where('thumb', '=', 'public/client/images/offer-image/1.png')->getOne();
    if (!$exists5) {
        $db->create('banner', [
            'title' => 'Kính râm',
            'name' => 'Siêu ưu đãi',
            'description' => 'Kính râm gọng Acetate',
            'thumb' => 'public/client/images/offer-image/1.png',
            'position' => 'bottom'
        ]);
        echo "Inserted Sunglasses banner.\n";
    }

    // Show final status
    $allBanners = $db->table('banner')->get();
    echo "Total banners in DB: " . count($allBanners) . "\n";
    foreach($allBanners as $b) {
        echo "- ID: {$b['id']}, Title: " . strip_tags($b['title']) . ", Position: {$b['position']}\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
