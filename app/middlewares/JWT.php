<?php
/**
 * Lớp JWT (JSON Web Token).
 * Dùng để tạo và xác thực mã Token bảo mật cho hệ thống đăng nhập.
 */
class JWT
{
    // Lấy mã bí mật (Secret Key) từ cấu hình hệ thống
    private static function getSecretKey()
    {
        global $config;
        return $config['app']['jwt_secret_key'] ?? 'KLy@11012004';
    }

    // Hàm tạo mã JWT
    static function createJWT($payload, $time)
    {
        // Thiết lập thời gian hết hạn
        $expiration = time() + $time;

        // 1. Tạo Header (Loại thuật toán mã hóa)
        $header = [
            'alg' => 'HS256',
            'typ' => 'JWT'
        ];
        $base64UrlHeader = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode(json_encode($header)));

        // 2. Tạo Payload (Dữ liệu người dùng cần mã hóa)
        $payload['exp'] = $expiration;
        $base64UrlPayload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode(json_encode($payload)));

        // 3. Tạo Signature (Chữ ký điện tử để chống giả mạo)
        $signature = hash_hmac('sha256', $base64UrlHeader . '.' . $base64UrlPayload, self::getSecretKey(), true);
        $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));

        // Kết quả trả về chuỗi Token gồm 3 phần nối nhau bởi dấu chấm
        return $base64UrlHeader . '.' . $base64UrlPayload . '.' . $base64UrlSignature;
    }

    // Hàm xác thực mã JWT
    static function verifyJWT($jwt)
    {
        // Tách Token thành 3 phần: Header, Payload, Signature
        list($base64UrlHeader, $base64UrlPayload, $base64UrlSignature) = explode('.', $jwt);

        // Tính toán lại chữ ký từ Header và Payload nhận được
        $signature = hash_hmac('sha256', $base64UrlHeader . '.' . $base64UrlPayload, self::getSecretKey(), true);
        $base64UrlSignatureComputed = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));

        // So sánh chữ ký gửi lên với chữ ký hệ thống vừa tính toán
        if ($base64UrlSignature === $base64UrlSignatureComputed) {
            $payload = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $base64UrlPayload)), true);

            // Kiểm tra xem Token còn hạn sử dụng không
            if (isset($payload['exp']) && $payload['exp'] < time()) {
                return ['valid' => false, 'error' => 'JWT hết hạn'];
            } else {
                return ['valid' => true, 'payload' => $payload];
            }
        } else {
            // Chữ ký không khớp (Dữ liệu đã bị can thiệp)
            return ['valid' => false, 'error' => 'JWT không hợp lệ'];
        }
    }
}
