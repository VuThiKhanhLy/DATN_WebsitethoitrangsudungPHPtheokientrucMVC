<?php
/**
 * Lớp TemplateHtml cung cấp các mẫu giao diện HTML chuyên nghiệp cho Email
 * (Xác nhận tài khoản, Đặt lại mật khẩu, Phản hồi liên hệ).
 */
class TemplateHtml
{
    // Mẫu Email xác nhận đăng ký tài khoản
	public static function emailConfirm($url)
	{
		return '<div style="font-family: Arial, sans-serif; background-color: #f6f9fc; padding: 40px 0; text-align: center;">
    <div style="background-color: #ffffff; max-width: 600px; margin: 0 auto; padding: 40px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center;">
        <div style="margin-bottom: 24px;">
            <img src="' . _WEB_ROOT . '/public/client/images/logo/logo.png" alt="Logo" style="max-height: 60px; height: auto;">
        </div>
        <h2 style="color: #333333; margin-top: 0; font-size: 24px; font-weight: 600;">Xác nhận địa chỉ Email</h2>
        <p style="color: #555555; font-size: 16px; line-height: 1.6; margin-bottom: 30px;">
            Chào mừng bạn đến với hệ thống của chúng tôi! Bạn chỉ còn một bước nữa để hoàn tất việc đăng ký. Vui lòng nhấp vào nút bên dưới để xác nhận địa chỉ email của bạn.
        </p>
        <a href="' . $url . '" style="display: inline-block; background-color: #4361ee; color: #ffffff; text-decoration: none; padding: 14px 32px; border-radius: 6px; font-size: 16px; font-weight: 600;">
            Xác nhận Email
        </a>
        <p style="color: #888888; font-size: 14px; margin-top: 40px; line-height: 1.5;">
            Nếu nút trên không hoạt động, bạn có thể sao chép và dán liên kết sau vào trình duyệt:<br>
            <a href="' . $url . '" style="color: #4361ee; text-decoration: underline; word-break: break-all; margin-top: 8px; display: inline-block;">' . $url . '</a>
        </p>
        <hr style="border: none; border-top: 1px solid #eeeeee; margin: 30px 0;">
        <p style="color: #aaaaaa; font-size: 12px; margin-bottom: 0;">
            &copy; ' . date('Y') . ' Bloom Chic. Mọi quyền được bảo lưu.
        </p>
    </div>
</div>';
	}

    // Mẫu Email yêu cầu đặt lại mật khẩu
	static function resetPasswordConfirm($url)
	{
		return '<div style="font-family: Arial, sans-serif; background-color: #f6f9fc; padding: 40px 0; text-align: center;">
    <div style="background-color: #ffffff; max-width: 600px; margin: 0 auto; padding: 40px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center;">
        <div style="margin-bottom: 24px;">
            <img src="' . _WEB_ROOT . '/public/client/images/logo/logo.png" alt="Logo" style="max-height: 60px; height: auto;">
        </div>
        <h2 style="color: #333333; margin-top: 0; font-size: 24px; font-weight: 600;">Đặt lại mật khẩu</h2>
        <p style="color: #555555; font-size: 16px; line-height: 1.6; margin-bottom: 30px;">
            Chúng tôi đã nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn. Vui lòng nhấp vào nút bên dưới để tạo mật khẩu mới.
        </p>
        <a href="' . $url . '" style="display: inline-block; background-color: #4361ee; color: #ffffff; text-decoration: none; padding: 14px 32px; border-radius: 6px; font-size: 16px; font-weight: 600;">
            Đặt lại mật khẩu
        </a>
        <p style="color: #555555; font-size: 14px; line-height: 1.5; margin-top: 30px;">
            Nếu bạn không có yêu cầu thay đổi mật khẩu nào, bạn có thể yên tâm bỏ qua email này. Tài khoản của bạn vẫn được bảo vệ.
        </p>
        <p style="color: #888888; font-size: 14px; margin-top: 40px; line-height: 1.5;">
            Hoặc sao chép và dán liên kết sau vào trình duyệt:<br>
            <a href="' . $url . '" style="color: #4361ee; text-decoration: underline; word-break: break-all; margin-top: 8px; display: inline-block;">' . $url . '</a>
        </p>
        <hr style="border: none; border-top: 1px solid #eeeeee; margin: 30px 0;">
        <p style="color: #aaaaaa; font-size: 12px; margin-bottom: 0;">
            &copy; ' . date('Y') . ' Bloom Chic. Mọi quyền được bảo lưu.
        </p>
    </div>
</div>';
	}

    // Mẫu Email phản hồi nội dung liên hệ từ khách hàng
    public static function contactReply($fullname, $question, $replyContent)
    {
        return '<div style="font-family: Arial, sans-serif; background-color: #f6f9fc; padding: 40px 0;">
    <div style="background-color: #ffffff; max-width: 600px; margin: 0 auto; padding: 40px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <div style="margin-bottom: 24px; text-align: center;">
            <img src="' . _WEB_ROOT . '/public/client/images/logo/logo.png" alt="Logo" style="max-height: 60px; height: auto;">
        </div>
        <h2 style="color: #333333; margin-top: 0; font-size: 24px; font-weight: 600; text-align: center;">Phản hồi liên hệ</h2>
        <p style="color: #555555; font-size: 16px; line-height: 1.6;">
            Xin chào <strong>' . $fullname . '</strong>,
        </p>
        <p style="color: #555555; font-size: 16px; line-height: 1.6;">
            Cảm ơn bạn đã liên hệ với chúng tôi. Dưới đây là nội dung phản hồi cho thắc mắc của bạn:
        </p>
        
        <div style="background-color: #f8fafc; padding: 20px; border-left: 4px solid #4361ee; margin: 24px 0; border-radius: 4px;">
            <p style="color: #64748b; font-size: 14px; font-style: italic; margin-bottom: 8px; margin-top: 0;">Câu hỏi của bạn:</p>
            <p style="color: #334155; font-size: 16px; margin: 0;">"' . $question . '"</p>
        </div>

        <div style="margin-top: 30px;">
            <p style="color: #1e293b; font-weight: 700; font-size: 16px; margin-bottom: 12px;">Trả lời từ Bloom Chic:</p>
            <div style="color: #555555; font-size: 16px; line-height: 1.6; white-space: pre-wrap;">' . $replyContent . '</div>
        </div>

        <p style="color: #555555; font-size: 16px; line-height: 1.6; margin-top: 40px;">
            Nếu bạn còn bất kỳ thắc mắc nào, đừng ngần ngại liên hệ lại với chúng tôi.
        </p>
        <p style="color: #333333; font-size: 16px; font-weight: 600; margin-top: 20px;">
            Trân trọng,<br>
            Đội ngũ Bloom Chic
        </p>

        <hr style="border: none; border-top: 1px solid #eeeeee; margin: 30px 0;">
        <p style="color: #aaaaaa; font-size: 12px; text-align: center; margin-bottom: 0;">
            Đây là email tự động, vui lòng không trả lời trực tiếp vào email này.<br>
            &copy; ' . date('Y') . ' Bloom Chic. Mọi quyền được bảo lưu.
        </p>
    </div>
</div>';
    }
}
