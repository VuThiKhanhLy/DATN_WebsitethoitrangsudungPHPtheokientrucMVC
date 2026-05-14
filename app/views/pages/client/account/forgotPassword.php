<div class="lp-bg">
    <div class="lp-card">
        <h2 class="lp-heading">Quên mật khẩu?</h2>
        <p class="lp-subheading">Vui lòng nhập địa chỉ email bạn đã sử dụng khi đăng ký, chúng tôi sẽ gửi hướng dẫn để đặt lại.</p>

        <form method="post" id="formForgot" class="lp-form">
            <div class="lp-field">
                <label class="lp-label">Địa chỉ Email <span class="text-danger">*</span></label>
                <div class="lp-input-wrap">
                    <i class="fas fa-envelope lp-input-icon"></i>
                    <input class="lp-input" value="<?= $dataValueOld['email'] ?? '' ?>" type="text" name="email" placeholder="Nhập email của bạn" />
                </div>
            </div>

            <button class="lp-btn-primary" id="btn_ele" onclick="forgotPasswordUser()" type="button" style="margin-top: 24px;">
                <span class="spinner-border spinner-border-sm spin" role="status" aria-hidden="true" style="display: none; margin-right: 8px;"></span>
                Gửi hướng dẫn
            </button>
        </form>

        <div class="lp-footer" style="margin-top: 32px;">
            Trở lại <a href="login">Đăng nhập</a>
        </div>
    </div>
</div>
