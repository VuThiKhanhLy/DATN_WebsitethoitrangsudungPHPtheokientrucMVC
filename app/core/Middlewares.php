<?php
/**
 * Lớp trừu tượng Middlewares (Lớp cơ sở)
 * Tất cả các Middleware trong hệ thống đều phải kế thừa lớp này và triển khai hàm handle().
 */
abstract class Middlewares
{
    public $db; // Đối tượng kết nối Database để kiểm tra quyền hạn nếu cần

    // Hàm xử lý logic trung gian (Phải được định nghĩa ở lớp con)
    abstract function handle();
}
