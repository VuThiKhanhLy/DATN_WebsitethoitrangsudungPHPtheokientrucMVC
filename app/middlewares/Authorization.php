<?php
/**
 * Middleware Phân quyền (Authorization).
 * Kiểm tra xem người dùng có quyền Quản trị (Admin) để truy cập vào các trang quản lý không.
 */
class Authorization extends Middlewares
{
    private $res = null;

    function __construct()
    {
        $this->res = new Response;
    }

    function handle()
    {
        $this->checkRoleAdmin();
    }

    // Logic kiểm tra quyền Admin
    private function checkRoleAdmin()
    {
        $accessToken = null;

        // 1. Kiểm tra xem người dùng đã đăng nhập chưa
        if (!empty(Session::get('userLogin'))) {
            $accessToken = JWT::verifyJWT(Session::get('userLogin')) ?? '';
        } else {
            return $this->res->setToastSession('error', 'Vui lòng đăng nhập tài khoản quản trị.', 'admin/dashboard');
        }

        // 2. Kiểm tra tính hợp lệ và thời hạn của Token
        if (!empty($accessToken) && isset($accessToken['error'])) {
            return $this->res->setToastSession('error', 'Phiên đăng nhập hết hạn. Vui lòng đăng nhập lại tài khoản quản trị.', 'admin/dashboard');
        }

        // 3. Kiểm tra vai trò (Role). Giả định role_id = 1 là Admin.
        $dataUserCurrent = $accessToken['payload'];
        if ($dataUserCurrent['role_id'] != 1) {
            return $this->res->setToastSession('error', 'Bạn không có quyền truy cập vào khu vực này.', 'admin/dashboard');
        }
    }
}
