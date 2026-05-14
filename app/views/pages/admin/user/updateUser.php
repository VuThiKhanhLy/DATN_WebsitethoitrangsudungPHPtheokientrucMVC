<!-- Style for Premium UI -->
<style>
    .premium-layout-wrapper {
        max-width: 1200px;
        margin: 0 auto;
    }

    .user-premium-card {
        background: #fff;
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.02);
        position: relative;
        overflow: hidden;
        padding: 2.5rem !important;
    }

    .user-premium-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 6px;
        background: linear-gradient(135deg, #7c3aed 0%, #a78bfa 100%);
    }

    .section-title-premium {
        font-size: 1.15rem;
        font-weight: 700;
        color: #1a2332;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-title-premium i {
        color: #7c3aed;
        font-size: 1.4rem;
    }

    /* Avatar Upload Style */
    .avatar-upload-preview {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background: #f8fafc;
        border: 2px dashed #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
        position: relative;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .avatar-upload-preview:hover {
        border-color: #7c3aed;
        color: #7c3aed;
        background: #f5f3ff;
        transform: scale(1.02);
    }

    .avatar-upload-preview img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
    }

    /* Premium Input Group */
    .premium-input-group {
        margin-bottom: 24px;
    }

    .premium-input-group label {
        display: block;
        font-size: 0.92rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 10px;
        letter-spacing: 0.2px;
    }

    .premium-input-group label span {
        color: #ef476f;
    }

    .input-with-icon {
        position: relative;
    }

    .input-with-icon .icon-left {
        position: absolute !important;
        left: 18px !important;
        right: auto !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        color: #94a3b8 !important;
        font-size: 1.2rem !important;
        transition: all 0.3s ease !important;
        pointer-events: none !important;
        display: block !important;
    }

    .input-with-icon .icon-right {
        position: absolute !important;
        right: 18px !important;
        left: auto !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        cursor: pointer !important;
        color: #94a3b8 !important;
        font-size: 1.2rem !important;
        padding: 5px !important;
        pointer-events: auto !important;
        display: block !important;
    }

    .input-with-icon .input-premium {
        width: 100% !important;
        padding: 14px 50px 14px 50px !important;
        background: #eff2f6 !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 14px !important;
        font-size: 0.98rem !important;
        color: #1a2332 !important;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }

    .input-with-icon .input-premium:focus {
        background: #fff !important;
        border-color: #7c3aed !important;
        box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.08) !important;
        outline: none !important;
    }

    .input-with-icon:focus-within .icon-left {
        color: #7c3aed !important;
    }

    /* Change Password Checkbox */
    /* Change Password Checkbox */
    /* Change Password Checkbox */
    .change-pw-checkbox {
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
        cursor: pointer !important;
        margin: 15px 0 0 0 !important;
        padding: 0 !important;
        user-select: none !important;
        background: transparent !important;
        border: none !important;
        color: #3b82f6 !important; /* Professional Blue Color */
        font-weight: 600 !important;
    }

    .change-pw-checkbox span {
        color: #3b82f6 !important;
    }

    .change-pw-checkbox:hover {
        background: transparent !important;
        border: none !important;
    }

    .change-pw-checkbox input {
        width: 20px !important;
        height: 20px !important;
        margin: 0 !important;
        cursor: pointer !important;
        accent-color: #3b82f6 !important;
    }

    /* Role Selector Cards */
    .role-cards-container {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .role-card-item {
        cursor: pointer;
        margin-bottom: 0;
    }

    .role-card-item input {
        display: none;
    }

    .role-card-content {
        display: flex;
        align-items: center;
        padding: 18px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }

    .role-card-item:hover .role-card-content {
        border-color: #7c3aed;
        transform: translateX(4px);
        background: #fcfaff;
    }

    .role-card-item input:checked + .role-card-content {
        border-color: #7c3aed;
        background: #f5f3ff;
        box-shadow: 0 8px 16px rgba(124, 58, 237, 0.08);
    }

    .role-icon-box {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        margin-right: 16px;
        transition: all 0.3s ease;
    }

    .role-card-item input:checked + .role-card-content .role-icon-box {
        background: #fff;
        color: inherit;
    }

    .role-info {
        flex: 1;
    }

    .role-name {
        display: block;
        font-weight: 700;
        font-size: 1rem;
        color: #1a2332;
        margin-bottom: 4px;
    }

    .role-desc {
        display: block;
        font-size: 0.85rem;
        color: #64748b;
        line-height: 1.4;
    }

    .role-check-indicator {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        border: 2px solid #e2e8f0;
        position: relative;
        transition: all 0.3s ease;
    }

    .role-card-item input:checked + .role-card-content .role-check-indicator {
        border-color: #7c3aed;
    }

    .role-card-item input:checked + .role-card-content .role-check-indicator::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 12px;
        height: 12px;
        background: #7c3aed;
        border-radius: 50%;
    }

    /* Status Toggle */
    .status-box-premium {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 2rem;
        padding: 1.5rem;
        background: #f8fafc;
        border-radius: 16px;
        border: 1px solid #f1f5f9;
    }

    .status-label-main {
        display: block;
        font-weight: 700;
        color: #1a2332;
        font-size: 1rem;
        margin-bottom: 6px;
    }

    .status-indicator-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .status-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }

    .status-desc-text {
        display: block;
        font-size: 0.85rem;
        color: #64748b;
        margin-top: 6px;
    }

    .premium-switch {
        width: 52px;
        height: 26px;
        position: relative;
        display: inline-block;
    }

    .premium-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .premium-slider {
        position: absolute;
        cursor: pointer;
        top: 0; left: 0; right: 0; bottom: 0;
        background-color: #e2e8f0;
        transition: .4s;
        border-radius: 34px;
    }

    .premium-slider:before {
        position: absolute;
        content: "";
        height: 20px;
        width: 20px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .premium-switch input:checked + .premium-slider {
        background-color: #7c3aed;
    }

    .premium-switch input:checked + .premium-slider:before {
        transform: translateX(26px);
    }
</style>

<!-- Body: Body -->
<div class="body d-flex py-3 dashboard-container">
    <div class="container-xxl">
        <div class="premium-layout-wrapper">
            <form method="post" enctype="multipart/form-data" id="updateUserForm" class="dirty-check-form">
                <!-- Premium Header -->
                <div class="dash-page-header d-flex justify-content-between align-items-center mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <a href="<?= _WEB_ROOT ?>/admin/user" class="btn-back-premium">
                            <i class="icofont-arrow-left"></i>
                        </a>
                        <div>
                            <h1 class="mb-1" style="font-size: 1.75rem; font-weight: 800; color: #1a2332;">Cập nhật người dùng</h1>
                            <p class="text-muted small mb-0">Chỉnh sửa thông tin cá nhân và quyền truy cập của người dùng.</p>
                        </div>
                    </div>
                    <div class="d-flex gap-2 dirty-check-actions">
                        <a href="<?= _WEB_ROOT ?>/admin/user" class="btn-premium-cancel">Hủy bỏ</a>
                        <button type="submit" class="btn-premium-save" style="text-transform: none !important;">
                            <i class="icofont-save me-2"></i> Lưu tài khoản
                        </button>
                    </div>
                </div>

                <!-- Main Content Card -->
                <div class="user-premium-card">
                    <div class="row gx-5 gy-4">
                        <!-- Left Column: Account Information -->
                        <div class="col-lg-7 border-end pe-lg-5">
                            <div class="section-title-premium">
                                <i class="icofont-user-alt-3"></i>
                                <span>Thông tin tài khoản</span>
                            </div>

                            <!-- Avatar Upload -->
                            <div class="d-flex align-items-center gap-4 mb-4 pb-2">
                                <div class="avatar-upload-placeholder">
                                    <div class="avatar-upload-preview" onclick="document.getElementById('avatar-input').click()">
                                        <?php if(!empty($dataUserUp['avatar'])): ?>
                                            <img id="preview-img" src="<?= $dataUserUp['avatar'] ?>">
                                            <i class="icofont-camera" id="preview-icon" style="display:none;"></i>
                                        <?php else: ?>
                                            <img id="preview-img" style="display:none;">
                                            <i class="icofont-camera" id="preview-icon"></i>
                                        <?php endif; ?>
                                        <input type="file" name="avatar" id="avatar-input" hidden onchange="previewImage(this)">
                                    </div>
                                </div>
                                <div>
                                    <span class="d-block fw-bold text-dark mb-1" style="font-size: 1.1rem;">Ảnh đại diện người dùng</span>
                                    <span class="text-muted small">PNG, JPG dưới 5MB. Kích thước vuông (1:1).</span>
                                </div>
                            </div>

                            <!-- Form Fields -->
                            <div class="premium-input-group">
                                <label>Họ và tên <span>*</span></label>
                                <div class="input-with-icon">
                                    <i class="icofont-user icon-left"></i>
                                    <input type="text" name="fullname" value="<?= $dataUserUp['fullname'] ?? '' ?>" class="input-premium" placeholder="Nhập họ và tên đầy đủ" required>
                                </div>
                            </div>

                            <div class="premium-input-group">
                                <label>Địa chỉ Email <span>*</span></label>
                                <div class="input-with-icon">
                                    <i class="icofont-envelope icon-left"></i>
                                    <input type="email" name="email" value="<?= $dataUserUp['email'] ?? '' ?>" class="input-premium" placeholder="vi dụ: name@company.com" required>
                                </div>
                            </div>

                            <div class="premium-input-group">
                                <label>Số điện thoại</label>
                                <div class="input-with-icon">
                                    <i class="icofont-phone icon-left"></i>
                                    <input type="text" name="phone" value="<?= $dataUserUp['phone'] ?? '' ?>" class="input-premium" placeholder="Nhập số điện thoại...">
                                </div>
                            </div>

                            <div class="premium-input-group">
                                <label>Địa chỉ</label>
                                <div class="input-with-icon">
                                    <textarea name="address" class="input-premium" style="height: 100px; padding-top: 15px; padding-left: 50px;" placeholder="Nhập địa chỉ chi tiết..."><?= $dataUserUp['address'] ?? '' ?></textarea>
                                    <i class="icofont-location-pin icon-left" style="top: 26px !important;"></i>
                                </div>
                            </div>

                            <!-- Password Section -->
                            <div class="premium-input-group mt-4">
                                <label>Mật khẩu hiện tại</label>
                                <div class="input-with-icon">
                                    <i class="icofont-lock icon-left"></i>
                                    <input type="password" value="********" class="input-premium" disabled style="background: #f1f5f9 !important; border-style: dashed !important;">
                                </div>
                                
                                <label class="change-pw-checkbox">
                                    <input type="checkbox" id="change_password_toggle" onchange="togglePasswordFields(this)">
                                    <span class="fw-bold" style="font-size: 0.9rem;">Thay đổi mật khẩu</span>
                                </label>
                            </div>

                            <!-- New Password Fields (Hidden by default) -->
                            <div id="password_fields" style="display: none;" class="animate__animated animate__fadeIn">
                                <div class="row g-4 mt-1">
                                    <div class="col-md-6">
                                        <div class="premium-input-group mb-0">
                                            <label>Mật khẩu mới <span>*</span></label>
                                            <div class="input-with-icon">
                                                <i class="icofont-key icon-left"></i>
                                                <input type="password" name="password" id="password" class="input-premium" placeholder="Tối thiểu 6 ký tự">
                                                <i class="icofont-eye-alt icon-right password-toggle" onclick="togglePassword('password')"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="premium-input-group mb-0">
                                            <label>Xác nhận mật khẩu mới <span>*</span></label>
                                            <div class="input-with-icon">
                                                <i class="icofont-lock icon-left"></i>
                                                <input type="password" name="re_password" id="re_password" class="input-premium" placeholder="Nhập lại mật khẩu">
                                                <i class="icofont-eye-alt icon-right password-toggle" onclick="togglePassword('re_password')"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Role & Status -->
                        <div class="col-lg-5 ps-lg-5">
                            <div class="section-title-premium">
                                <i class="icofont-settings-alt"></i>
                                <span>Cấu hình quyền hạn</span>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted small mb-3" style="letter-spacing: 0.5px;">Vai trò hệ thống</label>
                                <div class="role-cards-container">
                                    <?php foreach ($dataRole as $role): 
                                        $roleName = ucfirst(strtolower($role['name']));
                                        $roleIcon = 'icofont-user-alt-7';
                                        $iconColor = '#7c3aed';
                                        
                                        if(strpos(strtolower($roleName), 'admin') !== false) {
                                            $roleIcon = 'icofont-shield-alt';
                                            $iconColor = '#ef476f';
                                        } else if(strpos(strtolower($roleName), 'seller') !== false || strpos(strtolower($roleName), 'bán hàng') !== false) {
                                            $roleIcon = 'icofont-shopping-cart';
                                            $iconColor = '#0da487';
                                        }
                                    ?>
                                    <label class="role-card-item">
                                        <input type="radio" name="role_id" value="<?= $role['id'] ?>" <?= ($role['id'] == $dataUserUp['role_id']) ? 'checked' : '' ?>>
                                        <div class="role-card-content">
                                            <div class="role-icon-box" style="color: <?= $iconColor ?>">
                                                <i class="<?= $roleIcon ?>"></i>
                                            </div>
                                            <div class="role-info">
                                                <span class="role-name"><?= $roleName ?></span>
                                                <span class="role-desc"><?= $role['description'] ?></span>
                                            </div>
                                            <div class="role-check-indicator"></div>
                                        </div>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Account Status Toggle -->
                            <div class="status-box-premium">
                                <div class="status-info-text">
                                    <span class="status-label-main">Trạng thái tài khoản</span>
                                    <div id="status-display-active" <?= $dataUserUp['isBlock'] == 0 ? '' : 'style="display:none;"' ?>>
                                        <div class="status-indicator-tag text-success">
                                            <div class="status-dot bg-success"></div>
                                            <span>Đang hoạt động</span>
                                        </div>
                                        <span class="status-desc-text">Người dùng có thể đăng nhập bình thường.</span>
                                    </div>
                                    <div id="status-display-locked" <?= $dataUserUp['isBlock'] == 1 ? '' : 'style="display:none;"' ?>>
                                        <div class="status-indicator-tag text-danger">
                                            <div class="status-dot bg-danger"></div>
                                            <span>Đã khóa</span>
                                        </div>
                                        <span class="status-desc-text">Tài khoản bị khóa, từ chối mọi truy cập.</span>
                                    </div>
                                </div>
                                <div class="premium-switch">
                                    <input type="checkbox" name="isBlock" id="status-toggle" value="1" <?= $dataUserUp['isBlock'] == 0 ? 'checked' : '' ?> onchange="updateStatusUI(this)">
                                    <label for="status-toggle" class="premium-slider"></label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function togglePassword(id) {
        const input = document.getElementById(id);
        const icon = input.nextElementSibling;
        if (input.type === "password") {
            input.type = "text";
            icon.classList.replace("icofont-eye-alt", "icofont-eye-blocked");
        } else {
            input.type = "password";
            icon.classList.replace("icofont-eye-blocked", "icofont-eye-alt");
        }
    }

    function togglePasswordFields(checkbox) {
        const fields = document.getElementById('password_fields');
        const passInput = document.getElementById('password');
        const rePassInput = document.getElementById('re_password');
        
        if (checkbox.checked) {
            fields.style.display = 'block';
            passInput.setAttribute('required', 'required');
            rePassInput.setAttribute('required', 'required');
        } else {
            fields.style.display = 'none';
            passInput.removeAttribute('required');
            rePassInput.removeAttribute('required');
            passInput.value = '';
            rePassInput.value = '';
        }
    }

    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('preview-img');
                const icon = document.getElementById('preview-icon');
                img.src = e.target.result;
                img.style.display = 'block';
                if(icon) icon.style.display = 'none';
                
                document.querySelector('.avatar-upload-preview').style.borderStyle = 'solid';
                document.querySelector('.avatar-upload-preview').style.borderColor = '#7c3aed';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function updateStatusUI(checkbox) {
        const activeBox = document.getElementById('status-display-active');
        const lockedBox = document.getElementById('status-display-locked');
        if (checkbox.checked) {
            activeBox.style.display = 'block';
            lockedBox.style.display = 'none';
        } else {
            activeBox.style.display = 'none';
            lockedBox.style.display = 'block';
        }
    }
</script>
