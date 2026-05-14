<?php
class Session
{
    // Hàm khởi tạo Session
    public static function init()
    {
        if (version_compare(phpversion(), '5.4.0', '<')) {
            if (session_id() == '') {
                session_start();
            }
        } else {
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }
        }
    }

    // Gán giá trị vào Session
    public static function set($key, $val)
    {
        $_SESSION[$key] = $val;
    }

    // Lấy giá trị từ Session
    public static function get($key)
    {
        return isset($_SESSION[$key]) ? $_SESSION[$key] : false;
    }

    // Kiểm tra trạng thái đăng nhập qua Session
    public static function checkSession()
    {
        self::init();
        if (!self::get("login")) {
            self::destroy();
            header("Location: login.php");
        }
    }

    // Xóa một giá trị cụ thể trong Session
    public static function unsetSession($key)
    {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    // Hủy toàn bộ Session
    public static function destroy()
    {
        session_destroy();
    }
}
