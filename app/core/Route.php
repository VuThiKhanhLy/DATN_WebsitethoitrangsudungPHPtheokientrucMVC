<?php
class Route
{
    private $keyRoute = null; // Lưu trữ khóa của route khớp được

    // Hàm xử lý định tuyến (Route) để chuyển đổi URL ảo sang thật
    function handleRoute($url)
    {
        global $routes; // Lấy danh sách cấu hình routes từ file configs/routes.php

        // Loại bỏ phần tử điều khiển mặc định
        unset($routes['default_controller']);

        if (!empty($url)) {
            // Chuyển mảng URL thành chuỗi để so khớp
            $url = implode('/', $url);

            $handleUrl = $url;
            if (!empty($routes)) {
                foreach ($routes as $key => $value) {
                    // Sử dụng Regular Expression để so khớp URL ảo
                    if (preg_match('~' . $key . '~is', $url)) {
                        // Thay thế URL ảo bằng đường dẫn thực tế trong Controller
                        $handleUrl = preg_replace('~' . $key . '~is', $value, $url);
                        $this->keyRoute = $key;
                    }
                }
            }
            // Chuyển chuỗi URL đã xử lý quay lại thành mảng
            $handleUrl = explode('/', $handleUrl);
        } else {
            $handleUrl = '';
        }
        return $handleUrl;
    }

    // Lấy khóa route đã được khớp (Dùng cho Middleware)
    function getKeyRoute()
    {
        return $this->keyRoute;
    }
}
