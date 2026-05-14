<!-- Login Page - Reference Design -->
<div class="lp-bg">
    <div class="lp-card">

        <!-- Heading -->
        <h2 class="lp-heading">Chào mừng trở lại</h2>
        <p class="lp-subheading">Vui lòng nhập thông tin để đăng nhập vào tài khoản của bạn.</p>

        <?php if (!empty($toastMessage)): ?>
            <div class="lp-alert lp-alert-<?= $toastType ?>">
                <i
                    class="fas <?= $toastType === 'success' ? 'fa-check-circle' : ($toastType === 'info' ? 'fa-info-circle' : 'fa-exclamation-circle') ?>"></i>
                <?= htmlspecialchars($toastMessage) ?>
            </div>
        <?php endif; ?>

        <style>
            .lp-alert-success {
                background-color: #d1e7dd;
                color: #0f5132;
                border: 1px solid #badbcc;
                padding: 12px;
                border-radius: 8px;
                margin-bottom: 20px;
                font-size: 14px;
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .lp-alert-info {
                background-color: #cff4fc;
                color: #055160;
                border: 1px solid #b6effb;
                padding: 12px;
                border-radius: 8px;
                margin-bottom: 20px;
                font-size: 14px;
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .lp-alert-error {
                background-color: #f8d7da;
                color: #842029;
                border: 1px solid #f5c2c7;
                padding: 12px;
                border-radius: 8px;
                margin-bottom: 20px;
                font-size: 14px;
                display: flex;
                align-items: center;
                gap: 10px;
            }

            /* Remember Me Premium Styles */
            .lp-remember {
                margin: 20px 0;
            }

            .lp-check-label {
                display: flex;
                align-items: center;
                gap: 10px;
                cursor: pointer;
                font-size: 14px;
                color: #4a5568;
                user-select: none;
                transition: color 0.2s;
            }

            .lp-check-label:hover {
                color: #3474d4;
            }

            .lp-checkbox-custom {
                width: 18px;
                height: 18px;
                border: 2px solid #cbd5e0;
                border-radius: 4px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.2s;
                position: relative;
                flex-shrink: 0;
            }

            .lp-checkbox:checked+.lp-checkbox-custom {
                background-color: #3474d4;
                border-color: #3474d4;
            }

            .lp-checkbox-custom::after {
                content: "\f00c";
                font-family: "Font Awesome 5 Free";
                font-weight: 900;
                color: white;
                font-size: 11px;
                opacity: 0;
                transform: scale(0.5);
                transition: all 0.2s;
            }

            .lp-checkbox:checked+.lp-checkbox-custom::after {
                opacity: 1;
                transform: scale(1);
            }

            .lp-checkbox {
                position: absolute;
                opacity: 0;
                cursor: pointer;
                height: 0;
                width: 0;
            }
        </style>

        <!-- Form -->
        <form method="post" class="lp-form" novalidate>

            <!-- Email -->
            <div class="lp-field">
                <label class="lp-label">Địa chỉ Email</label>
                <div class="lp-input-wrap">
                    <i class="fas fa-envelope lp-input-icon"></i>
                    <input class="lp-input" value="<?= $dataValueOld['email'] ?? '' ?>" type="email" name="email"
                        id="email" placeholder="hello@gmail.com" autocomplete="email" />
                </div>
            </div>

            <!-- Password -->
            <div class="lp-field">
                <div class="lp-label-row">
                    <label class="lp-label">Mật khẩu</label>
                    <a class="lp-forgot" href="account/forgotPassword">Quên mật khẩu?</a>
                </div>
                <div class="lp-input-wrap">
                    <i class="fas fa-lock lp-input-icon"></i>
                    <input class="lp-input" type="password" name="password" id="password" placeholder="••••••••"
                        autocomplete="current-password" />
                    <button type="button" class="lp-eye-btn" onclick="lpTogglePassword()">
                        <i class="fas fa-eye" id="lpEyeIcon"></i>
                    </button>
                </div>
            </div>

            <!-- Remember me -->
            <div class="lp-remember">
                <label class="lp-check-label">
                    <input type="checkbox" name="remember" class="lp-checkbox" id="rememberMe" <?= ($rememberMeChecked ?? false) ? 'checked' : '' ?> />
                    <span class="lp-checkbox-custom"></span>
                    <span>Ghi nhớ đăng nhập</span>
                </label>
            </div>

            <!-- Submit -->
            <button type="submit" class="lp-btn-primary">Đăng nhập</button>

        </form>

        <!-- Divider -->
        <div class="lp-divider"><span>Hoặc tiếp tục với</span></div>

        <!-- Social Buttons -->
        <div class="lp-social" style="margin-top: 20px;">
            <a href="google-login?from=login" class="lp-social-btn"
                style="text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 12px; border: 1px solid #dadce0; border-radius: 8px; padding: 12px; color: #3c4043; font-weight: 500; transition: all 0.2s; box-shadow: 0 1px 2px rgba(60,64,67,0.3);">
                <svg width="20" height="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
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
                        d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
                        fill="#EA4335" />
                </svg>
                Tiếp tục với Google
            </a>
        </div>

        <!-- Footer -->
        <div class="lp-footer">
            Chưa có tài khoản? <a href="signup">Đăng ký ngay</a>
        </div>

    </div>
</div>

<script>
    function lpTogglePassword() {
        const field = document.getElementById('password');
        const icon = document.getElementById('lpEyeIcon');
        if (field.type === 'password') {
            field.type = 'text';
            icon.className = 'fas fa-eye-slash';
        } else {
            field.type = 'password';
            icon.className = 'fas fa-eye';
        }
    }
</script>
