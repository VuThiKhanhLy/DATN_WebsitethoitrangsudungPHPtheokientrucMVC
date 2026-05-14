<?php
class Cookie
{
    // Thiết lập Cookie
    public static function set($key, $val, $expire = (60 * 60), $path = "/", $domain = "", $secure = false, $httpOnly = true)
    {
        setcookie($key, $val, time() + $expire, $path, $domain, $secure, $httpOnly);
    }

    // Lấy giá trị từ Cookie
    public static function get($key)
    {
        return isset($_COOKIE[$key]) ? $_COOKIE[$key] : false;
    }

    // Kiểm tra xem Cookie có tồn tại không
    public static function checkCookie($key)
    {
        return isset($_COOKIE[$key]);
    }

    // Xóa Cookie (bằng cách đặt thời gian hết hạn trong quá khứ)
    public static function unsetCookie($key)
    {
        if (self::checkCookie($key)) {
            setcookie($key, "", time() - 3600, "/");
        }
    }
}
