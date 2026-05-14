<?php
/**
 * Middleware Xác thực (Authentication).
 * Tự động kiểm tra và duy trì trạng thái đăng nhập của người dùng trên toàn hệ thống.
 */
class Authentication extends Middlewares
{
    function handle()
    {
        $this->checkedLogin();
    }

    private function checkedLogin()
    {
        // 1. Kiểm tra Access Token trong Session
        $accessToken = null;
        if (!empty(Session::get('userLogin'))) {
            $accessToken = JWT::verifyJWT(Session::get('userLogin'));
        }

        // 2. Nếu Access Token hợp lệ, người dùng đã đăng nhập xong. Dừng xử lý tại đây.
        if (!empty($accessToken) && $accessToken['valid'] && !isset($accessToken['error'])) {
            return;
        }

        // 3. Nếu Access Token không hợp lệ hoặc thiếu, kiểm tra Refresh Token trong Cookie (Tính năng "Ghi nhớ đăng nhập")
        $cookieValue = Cookie::get('keepLogin');
        if (!empty($cookieValue)) {
            $refreshToken = JWT::verifyJWT($cookieValue);

            // 4. Nếu Refresh Token hợp lệ, khôi phục lại phiên đăng nhập (Session)
            if (!empty($refreshToken) && $refreshToken['valid'] && !isset($refreshToken['error'])) {
                $user_id = $refreshToken['payload']['refreshToken'];
                $dataUserDb = $this->db->findById('user', $user_id, 'id AS user_id, role_id, fullname, isBlock');

                // Kiểm tra xem người dùng có bị khóa tài khoản không
                if ($dataUserDb['isBlock'] == 1) {
                    Cookie::unsetCookie('keepLogin');
                    Session::destroy();
                    return;
                }

                // Tạo Access Token mới và lưu vào Session (Hết hạn sau 2 giờ)
                $newAccessToken = JWT::createJWT($dataUserDb, (2 * 3600)); 
                Session::set('userLogin', $newAccessToken);
                return;
            } else {
                // 5. Nếu Refresh Token tồn tại nhưng KHÔNG hợp lệ, thực hiện dọn dẹp hệ thống
                Cookie::unsetCookie('keepLogin');
                Session::destroy();
            }
        }
        // Nếu không có cả Token và Cookie, hệ thống sẽ để Session trống (Người dùng ở trạng thái khách)
    }
}
