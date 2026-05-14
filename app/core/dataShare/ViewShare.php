<?php
/**
 * Lớp ViewShare dùng để chia sẻ dữ liệu dùng chung cho tất cả các View trong hệ thống.
 * Ví dụ: Chia sẻ thông tin Menu, thông tin cấu hình website hoặc thông tin người dùng.
 */
class ViewShare
{
    static $dataShare = []; // Biến lưu trữ dữ liệu chia sẻ

    // Hàm thực hiện chia sẻ dữ liệu (Key-Value)
    static function share($key, $value)
    {
        self::$dataShare[$key] = $value;
    }
}
