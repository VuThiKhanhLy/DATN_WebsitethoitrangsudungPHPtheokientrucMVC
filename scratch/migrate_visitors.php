<?php
// Migration and Seeding script for visitors table
require_once 'app/Bridge.php';

class Migration {
    private $db;
    public function __construct() {
        $this->db = new Database();
    }

    public function run() {
        echo "Starting Migration...\n";
        
        // 1. Create visitors table
        $sql = "CREATE TABLE IF NOT EXISTS visitors (
            id INT AUTO_INCREMENT PRIMARY KEY,
            visit_date DATE NOT NULL,
            visit_count INT DEFAULT 0,
            UNIQUE KEY (visit_date)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        
        $this->db->query($sql);
        echo "Table 'visitors' created or already exists.\n";

        // 2. Seed data for the last 7 days
        echo "Seeding initial data...\n";
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $count = rand(100, 500);
            
            // Upsert logic
            $checkSql = "SELECT count(*) as count FROM visitors WHERE visit_date = '$date'";
            $res = $this->db->query($checkSql)->fetch(PDO::FETCH_ASSOC);
            
            if ($res['count'] == 0) {
                $insertSql = "INSERT INTO visitors (visit_date, visit_count) VALUES ('$date', $count)";
                $this->db->query($insertSql);
                echo "Seed: $date -> $count\n";
            }
        }
        
        echo "Migration complete.\n";
    }
}

$migration = new Migration();
$migration->run();
?>
