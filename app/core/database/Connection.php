<?php
/**
 * Lớp Connection sử dụng mẫu thiết kế Singleton (Singleton Pattern).
 * Mẫu này đảm bảo ứng dụng chỉ tạo duy nhất một kết nối tới Database trong suốt vòng đời của yêu cầu,
 * giúp tiết kiệm tài nguyên hệ thống.
 */
class Connection
{
    private static $instance = null; // Lưu trữ kết nối duy nhất

    // Hàm khởi tạo riêng tư (private) để ngăn chặn việc khởi tạo đối tượng từ bên ngoài
    private function __construct($dbConfig)
    {
        try {
            // Cấu hình chuỗi kết nối DSN
            $dsn = "mysql:host={$dbConfig['host']};dbname={$dbConfig['db']};charset=utf8";

            // Thiết lập các tùy chọn cho PDO
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Chế độ báo lỗi qua ngoại lệ (Exception)
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Trả về mảng kết hợp theo mặc định
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'" // Hỗ trợ tiếng Việt đầy đủ
            ];

            // Tạo kết nối PDO
            $conn = new PDO($dsn, $dbConfig['user'], $dbConfig['password'] ?? '', $options);
            self::$instance = $conn;
        } catch (PDOException $e) {
            // Dừng chương trình và báo lỗi nếu kết nối thất bại
            die("Lỗi kết nối cơ sở dữ liệu: " . $e->getMessage());
        }
    }

    // Hàm lấy kết nối (Nếu chưa có thì khởi tạo, nếu có rồi thì trả về kết nối hiện tại)
    public static function getInstance($dbConfig)
    {
        if (self::$instance == null) {
            new Connection($dbConfig);
        }

        return self::$instance;
    }
}
