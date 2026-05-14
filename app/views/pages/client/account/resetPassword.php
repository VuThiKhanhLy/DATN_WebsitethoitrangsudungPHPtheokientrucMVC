<div class="lp-bg">
    <div class="lp-card">
        <h2 class="lp-heading">Đặt lại mật khẩu</h2>
        <p class="lp-subheading">Vui lòng nhập mật khẩu mới của bạn bên dưới.</p>

        <form method="post" class="lp-form">
            <!-- Password -->
            <div class="lp-field" style="margin-top: 24px;">
                <label class="lp-label">Mật khẩu mới</label>
                <div class="lp-input-wrap">
                    <i class="fas fa-lock lp-input-icon"></i>
                    <input class="lp-input" id="passwordLogin" type="password" name="password" placeholder="••••••••" autocomplete="new-password" />
                    <button type="button" class="lp-eye-btn" onclick="lpTogglePassword(1)">
                        <i class="fas fa-eye" id="lpEyeIcon1"></i>
                    </button>
                    <div class="invalid-feedback" style="position: absolute; bottom: -38px; left: 0; font-size: 13px; color: #dc3545; line-height: 1.2;">
                        Mật khẩu cần ít nhất 8 ký tự, gồm chữ hoa, chữ thường, số & ký tự đặc biệt.
                    </div>
                </div>
            </div>

            <!-- Re-Password -->
            <div class="lp-field" style="margin-top: 36px;">
                <label class="lp-label">Nhập lại mật khẩu</label>
                <div class="lp-input-wrap">
                    <i class="fas fa-lock lp-input-icon"></i>
                    <input class="lp-input" id="re_passwordLogin" type="password" name="re_password" placeholder="••••••••" autocomplete="new-password" />
                    <button type="button" class="lp-eye-btn" onclick="lpTogglePassword(2)">
                        <i class="fas fa-eye" id="lpEyeIcon2"></i>
                    </button>
                    <div class="invalid-feedback" style="position: absolute; bottom: -22px; left: 0; font-size: 13px; color: #dc3545;">
                        Mật khẩu chưa khớp.
                    </div>
                </div>
            </div>

            <button type="submit" class="lp-btn-primary" style="margin-top: 36px;">
                Cập nhật mật khẩu
            </button>
        </form>

        <div class="lp-footer" style="margin-top: 32px;">
            Trở lại <a href="login">Đăng nhập</a>
        </div>
    </div>
</div>

<script>
function lpTogglePassword(id) {
    const fieldId = id === 1 ? 'passwordLogin' : 're_passwordLogin';
    const iconId = id === 1 ? 'lpEyeIcon1' : 'lpEyeIcon2';
    
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(iconId);
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        field.type = 'password';
        icon.className = 'fas fa-eye';
    }
}
</script>
