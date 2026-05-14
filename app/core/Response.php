<?php 
class Response
{
    // Hàm chuyển hướng trang (Redirect)
    function redirect($uri = "")
    {
        $url = '/ecommerce/' . $uri;
        header('Location: ' . $url);
        exit;
    }

    // Hàm trả về dữ liệu chuẩn API (JSON)
    function dataApi($code, $mess, $data = [])
    {
        if (ob_get_length()) ob_clean(); // Xóa bộ đệm đầu ra để tránh lỗi JSON
        header('Content-Type: application/json');
        $data = [
            'code' => $code,
            'message' => $mess,
            'data' => $data,
        ];
        return json_encode($data);
    }

    // Hàm thiết lập thông báo Toast (thông báo nhanh) qua Session và chuyển hướng
    function setToastSession($type, $mess, $uri = '')
    {
        Session::set('toastType', $type);
        Session::set('toastMessage', $mess);
        if (!empty($uri)) {
            return $this->redirect($uri);
        }
        return;
    }
}
