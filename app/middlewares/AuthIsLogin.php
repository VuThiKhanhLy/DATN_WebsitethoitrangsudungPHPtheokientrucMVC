<?php
/**
 * Middleware kiểm tra trạng thái đăng nhập (AuthIsLogin).
 * Đảm bảo người dùng phải đăng nhập mới được truy cập vào các trang yêu cầu tài khoản.
 */
class AuthIsLogin extends Middlewares
{
    private $res = null;

    function __construct()
    {
        $this->res = new Response;
    }

    // Hàm thực thi chính của Middleware
    function handle()
    {
        $this->checkLogin();
    }

    // Logic kiểm tra đăng nhập
    private function checkLogin()
    {
        $accessToken = null;

        // 1. Kiểm tra xem có Access Token trong Session không
        if (!empty(Session::get('userLogin'))) {
            // Xác thực Token
            $accessToken = JWT::verifyJWT(Session::get('userLogin')) ?? '';
        } else {
            // Nếu không có Token, yêu cầu đăng nhập và chuyển hướng về trang chủ
            return $this->res->setToastSession('error', 'Vui lòng đăng nhập để tiếp tục.', 'home');
        }

        // 2. Kiểm tra xem Token có hợp lệ hoặc hết hạn không
        if (!empty($accessToken) && isset($accessToken['error'])) {
            return $this->res->setToastSession('error', 'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.', 'home');
        }

        // 3. Kiểm tra xem tài khoản có đang bị khóa (blocked) hay không
        $dataUserCurrent = $accessToken['payload'];
        if ($dataUserCurrent['isBlock'] == 1) {
            return $this->res->setToastSession('error', 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.', 'home');
        }
    }
}
