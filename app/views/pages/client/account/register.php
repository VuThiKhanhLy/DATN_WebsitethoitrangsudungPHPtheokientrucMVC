<!-- Register Page - Modern Design -->
<div class="lp-bg">
    <div class="lp-card">

        <!-- Heading -->
        <h2 class="lp-heading">Đăng ký tài khoản</h2>
        <p class="lp-subheading">Vui lòng điền thông tin để tạo tài khoản mới.</p>

        <!-- Form -->
        <form method="post" class="lp-form" id="formRegister" novalidate>

            <!-- Fullname -->
            <div class="lp-field">
                <label class="lp-label">Họ và tên</label>
                <div class="lp-input-wrap">
                    <i class="fas fa-user lp-input-icon"></i>
                    <input class="lp-input" type="text" name="fullname" placeholder="Nguyễn Văn A"
                        autocomplete="name" />
                </div>
            </div>

            <!-- Email -->
            <div class="lp-field">
                <label class="lp-label">Địa chỉ Email</label>
                <div class="lp-input-wrap">
                    <i class="fas fa-envelope lp-input-icon"></i>
                    <input class="lp-input" id="emailLogin" type="email" name="email" placeholder="hello@gmail.com"
                        autocomplete="email" />
                    <div class="invalid-feedback"
                        style="position: absolute; bottom: -22px; left: 0; font-size: 13px; color: #dc3545;">
                        Email đã tồn tại.
                    </div>
                </div>
            </div>

            <!-- Password -->
            <div class="lp-field" style="margin-top: 32px;"> <!-- Extra margin to pad the potential error above -->
                <label class="lp-label">Mật khẩu</label>
                <div class="lp-input-wrap">
                    <i class="fas fa-lock lp-input-icon"></i>
                    <input class="lp-input" id="passwordLogin" type="password" name="password" placeholder="••••••••"
                        autocomplete="new-password" />
                    <button type="button" class="lp-eye-btn" onclick="lpTogglePassword()">
                        <i class="fas fa-eye" id="lpEyeIcon"></i>
                    </button>
                    <div class="invalid-feedback"
                        style="position: absolute; bottom: -38px; left: 0; font-size: 13px; color: #dc3545; line-height: 1.2;">
                        Mật khẩu cần ít nhất 8 ký tự, gồm chữ hoa, chữ thường, số & ký tự đặc biệt.
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <button type="button" id="btn_ele" class="lp-btn-primary" onclick="registerUser()"
                style="margin-top: 48px;">
                <span class="spinner-border spinner-border-sm spin" role="status" aria-hidden="true"
                    style="display: none; margin-right: 8px;"></span>
                Đăng ký
            </button>

        </form>

        <!-- Divider -->
        <div class="lp-divider"><span>Hoặc đăng ký qua</span></div>

        <!-- Social Buttons -->
        <div class="lp-social">
            <a href="google-login" class="lp-social-btn" style="text-decoration: none;">
                <svg width="18" height="18" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                        fill="#4285F4" />
                    <path
                        d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                        fill="#34A853" />
                    <path
                        d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"
                        fill="#FBBC05" />
                    <path
                        d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
                        fill="#EA4335" />
                </svg>
                Google
            </a>
        </div>

        <!-- Footer -->
        <div class="lp-footer">
            Đã có tài khoản? <a href="login">Đăng nhập ngay</a>
        </div>

    </div>
</div>

<script>
    function lpTogglePassword() {
        const field = document.getElementById('passwordLogin');
        const icon = document.getElementById('lpEyeIcon');
        if (field.type === 'password') {
            field.type = 'text';
            icon.className = 'fas fa-eye-slash';
        } else {
            field.type = 'password';
            icon.className = 'fas fa-eye';
        }
    }

    // Track Google registration intent
    document.addEventListener('DOMContentLoaded', function () {
        const googleBtn = document.querySelector('.lp-social-btn[href="google-login"]');
        if (googleBtn) {
            googleBtn.addEventListener('click', function () {
                // Set cookie for 5 minutes
                document.cookie = "google_register_intent=true; path=/; max-age=300";
            });
        }
    });
</script>
