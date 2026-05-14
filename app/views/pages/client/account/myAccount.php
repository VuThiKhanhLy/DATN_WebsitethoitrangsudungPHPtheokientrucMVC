<style>
/* Premium Account CSS */
.acc-wrapper {
    padding: 60px 0;
    background-color: #f8fafc;
    font-family: 'Inter', sans-serif;
}

.acc-sidebar {
    background: #ffffff;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    margin-bottom: 30px;
}

.acc-nav-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.acc-nav-item {
    margin-bottom: 8px;
}

.acc-nav-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    color: #475569;
    font-weight: 500;
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.acc-nav-link i {
    font-size: 18px;
    color: #94a3b8;
    transition: color 0.2s;
    width: 24px;
    text-align: center;
}

.acc-nav-link:hover, .acc-nav-link.active {
    background-color: #eff6ff;
    color: #2563eb;
}

.acc-nav-link:hover i, .acc-nav-link.active i {
    color: #2563eb;
}

/* Main Content Cards */
.acc-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    margin-bottom: 30px;
}

.acc-profile-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    border-bottom: 1px solid #e2e8f0;
    padding-bottom: 24px;
    margin-bottom: 24px;
}

@media (max-width: 768px) {
    .acc-profile-header {
        flex-direction: column;
        align-items: flex-start;
    }
}

.acc-profile-info {
    display: flex;
    align-items: center;
    gap: 20px;
}

.acc-avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #eff6ff;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.acc-profile-text h4 {
    margin: 0 0 6px 0;
    font-size: 20px;
    font-weight: 700;
    color: #0f172a;
}

.acc-profile-text p {
    margin: 0;
    color: #64748b;
    font-size: 14px;
}

.acc-btn-edit {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background-color: #2563eb;
    color: #ffffff;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    transition: all 0.2s;
    border: none;
    cursor: pointer;
}

.acc-btn-edit:hover, .acc-btn-edit:focus {
    background-color: #1d4ed8;
    color: white;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
}

/* Info Grid */
.acc-info-section h5 {
    font-size: 18px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 20px;
}

.acc-group-title {
    font-size: 14px;
    font-weight: 700;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 0.7px;
    margin-bottom: 14px;
}

.acc-info-grid {
    display: grid;
    gap: 20px;
}

.acc-info-grid-2 {
    grid-template-columns: repeat(2, 1fr);
}

.acc-info-grid-3 {
    grid-template-columns: repeat(3, 1fr);
}

@media (max-width: 768px) {
    .acc-info-grid-2,
    .acc-info-grid-3 {
        grid-template-columns: 1fr;
    }
}

@media (min-width: 769px) and (max-width: 992px) {
    .acc-info-grid-3 {
        grid-template-columns: repeat(2, 1fr);
    }
}

.acc-info-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 20px;
    transition: all 0.2s;
}

.acc-info-box:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    transform: translateY(-2px);
}

.acc-info-box-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
}

.acc-info-box-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #eff6ff;
    color: #3b82f6;
    font-size: 18px;
}

.acc-info-box-title {
    font-size: 15px;
    font-weight: 600;
    color: #334155;
    margin: 0;
}

.acc-info-content {
    color: #0f172a;
    font-size: 15px;
    line-height: 1.6;
    word-break: break-word;
}

.acc-info-empty {
    color: #94a3b8;
    font-style: italic;
    font-size: 14px;
}

/* Modal Premium Overrides */
.acc-modal-content {
    border-radius: 20px;
    border: none;
    overflow: hidden;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

.acc-modal-header {
    background: #f8fafc;
    padding: 24px 30px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.acc-modal-title {
    font-size: 20px;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}

.acc-btn-close {
    background: none;
    border: none;
    font-size: 24px;
    color: #94a3b8;
    cursor: pointer;
    transition: color 0.2s;
    padding: 0;
    line-height: 1;
}

.acc-btn-close:hover {
    color: #ef4444;
}

.acc-modal-body {
    padding: 30px;
}

.acc-section-title {
    font-size: 16px;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 16px 0;
    padding-bottom: 12px;
    border-bottom: 1px solid #f1f5f9;
}

/* Avatar Upload area inside modal */
.acc-avatar-upload-area {
    display: flex;
    align-items: center;
    gap: 24px;
    margin-bottom: 30px;
    background: #f8fafc;
    padding: 20px;
    border-radius: 12px;
    border: 1px dashed #cbd5e1;
}

.acc-avatar-upload-preview {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid white;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
}

.acc-avatar-upload-btn-wrapper {
    position: relative;
    overflow: hidden;
    display: inline-block;
}

.acc-btn-outline {
    background: white;
    border: 1px solid #cbd5e1;
    color: #475569;
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: 500;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.acc-btn-outline:hover {
    background: #f1f5f9;
    color: #0f172a;
}

.acc-avatar-input {
    position: absolute;
    left: 0;
    top: 0;
    opacity: 0;
    cursor: pointer;
    width: 100%;
    height: 100%;
}

.acc-avatar-hint {
    display: block;
    font-size: 13px;
    color: #64748b;
    margin-top: 8px;
}

/* Form inputs inside modal */
.acc-form-group {
    margin-bottom: 20px;
}

.acc-form-label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #475569;
    margin-bottom: 8px;
}

.acc-form-control {
    width: 100%;
    padding: 12px 16px;
    background-color: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 15px;
    color: #0f172a;
    transition: all 0.2s;
}

.acc-form-control:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
}

.acc-modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 30px;
    padding-top: 24px;
    border-top: 1px solid #f1f5f9;
}

.acc-btn-cancel {
    background: #f1f5f9;
    color: #475569;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 15px;
    cursor: pointer;
    transition: background 0.2s;
}

.acc-btn-cancel:hover {
    background: #e2e8f0;
}

.acc-btn-save {
    background: #2563eb;
    color: white;
    border: none;
    padding: 10px 24px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 15px;
    cursor: pointer;
    transition: all 0.2s;
}

.acc-btn-save:hover {
    background: #1d4ed8;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
}

.acc-btn-save:active {
    transform: scale(0.98);
}

/* Accordion Styling */
.acc-accordion-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    font-size: 16px;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 16px 0;
    padding-bottom: 12px;
    border-bottom: 1px solid #f1f5f9;
    user-select: none;
    transition: color 0.2s;
}

.acc-accordion-header:hover {
    color: #2563eb;
}

.acc-accordion-icon {
    font-size: 14px;
    transition: transform 0.3s ease;
    color: #94a3b8;
}

.acc-accordion-icon.open {
    transform: rotate(180deg);
}

.acc-accordion-body {
    display: none;
    overflow: hidden;
    animation: fadeInDown 0.3s ease-in-out forwards;
}

@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<section class="acc-wrapper">
    <div class="container">
        <div class="row">
            
            <!-- Sidebar Area -->
            <div class="col-lg-3 col-md-12">
                <div class="acc-sidebar">
                    <ul class="acc-nav-list">
                        <li class="acc-nav-item">
                            <a href="my-account" class="acc-nav-link active">
                                <i class="fi-rr-user"></i> Hồ sơ của bạn
                            </a>
                        </li>
                        <li class="acc-nav-item">
                            <a href="my-wallet" class="acc-nav-link">
                                <i class="fi-rr-wallet"></i> Ví tiền của bạn
                            </a>
                        </li>
                        <li class="acc-nav-item">
                            <a href="account/addresses" class="acc-nav-link">
                                <i class="fi-rr-marker"></i> Sổ địa chỉ
                            </a>
                        </li>
                        <li class="acc-nav-item">
                            <a href="my-order" class="acc-nav-link">
                                <i class="fi-rr-shopping-bag"></i> Lịch sử mua hàng
                            </a>
                        </li>
                        <li class="acc-nav-item">
                            <a href="my-ratings" class="acc-nav-link">
                                <i class="fi-rr-star"></i> Đánh giá & Phản hồi
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="col-lg-9 col-md-12">
                <div class="acc-card">
                    
                    <!-- Profile Header -->
                    <div class="acc-profile-header">
                        <div class="acc-profile-info">
                            <img class="acc-avatar" src="<?= $dataUserCurrent['avatar'] ?>" alt="<?= $dataUserCurrent['fullname'] ?>">
                            <div class="acc-profile-text">
                                <h4><?= $dataUserCurrent['fullname'] ?></h4>
                                <p>Cập nhật thông tin tài khoản và quản lý đơn hàng của bạn.</p>
                            </div>
                        </div>
                        <button class="acc-btn-edit" data-bs-toggle="modal" data-bs-target="#edit_modal">
                            <i class="fi-rr-edit"></i> Chỉnh sửa hồ sơ
                        </button>
                    </div>

                    <!-- Information Grid -->
                    <div class="acc-info-section">

                        <!-- Group 1: Contact Info -->
                        <h5 class="acc-group-title">Thông tin liên hệ</h5>
                        <div class="acc-info-grid acc-info-grid-2 mb-4">

                            <!-- Email -->
                            <div class="acc-info-box">
                                <div class="acc-info-box-header">
                                    <div class="acc-info-box-icon">
                                        <i class="fi-rr-envelope"></i>
                                    </div>
                                    <h6 class="acc-info-box-title">Địa chỉ Email</h6>
                                </div>
                                <div class="acc-info-content">
                                    <?= !empty($dataUserCurrent['email']) ? $dataUserCurrent['email'] : '<span class="acc-info-empty">Chưa có thông tin</span>' ?>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="acc-info-box">
                                <div class="acc-info-box-header">
                                    <div class="acc-info-box-icon">
                                        <i class="fi-rr-smartphone"></i>
                                    </div>
                                    <h6 class="acc-info-box-title">Số điện thoại</h6>
                                </div>
                                <div class="acc-info-content">
                                    <?= !empty($dataUserCurrent['phone']) ? $dataUserCurrent['phone'] : '<span class="acc-info-empty">Chưa có thông tin</span>' ?>
                                </div>
                            </div>

                        </div>

                        <!-- Group 2: Body Measurements -->
                        <h5 class="acc-group-title">Số đo &amp; Thể chất</h5>
                        <div class="acc-info-grid acc-info-grid-3">

                            <!-- Gender -->
                            <div class="acc-info-box">
                                <div class="acc-info-box-header">
                                    <div class="acc-info-box-icon">
                                        <i class="fi-rr-venus-mars"></i>
                                    </div>
                                    <h6 class="acc-info-box-title">Giới tính</h6>
                                </div>
                                <div class="acc-info-content">
                                    <?= !empty($dataUserCurrent['gender']) ? $dataUserCurrent['gender'] : '<span class="acc-info-empty">Chưa có thông tin</span>' ?>
                                </div>
                            </div>

                            <!-- Height -->
                            <div class="acc-info-box">
                                <div class="acc-info-box-header">
                                    <div class="acc-info-box-icon">
                                        <i class="fi-rr-ruler-vertical"></i>
                                    </div>
                                    <h6 class="acc-info-box-title">Chiều cao</h6>
                                </div>
                                <div class="acc-info-content">
                                    <?= !empty($dataUserCurrent['height']) ? $dataUserCurrent['height'] . ' cm' : '<span class="acc-info-empty">Chưa có thông tin</span>' ?>
                                </div>
                            </div>

                            <!-- Weight -->
                            <div class="acc-info-box">
                                <div class="acc-info-box-header">
                                    <div class="acc-info-box-icon">
                                        <i class="fi-rr-dashboard"></i>
                                    </div>
                                    <h6 class="acc-info-box-title">Cân nặng</h6>
                                </div>
                                <div class="acc-info-content">
                                    <?= !empty($dataUserCurrent['weight']) ? $dataUserCurrent['weight'] . ' kg' : '<span class="acc-info-empty">Chưa có thông tin</span>' ?>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- Premium Edit Modal -->
<div class="modal fade" id="edit_modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content acc-modal-content">
            
            <div class="acc-modal-header">
                <h5 class="acc-modal-title">Cập nhật hồ sơ</h5>
                <button type="button" class="acc-btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fi-rr-cross"></i>
                </button>
            </div>

            <div class="acc-modal-body">
                <form action="updateUserCurrent" method="post" enctype="multipart/form-data" onsubmit="console.log('Form Submit Triggered');">
                    
                    <!-- Avatar Section -->
                    <div class="acc-avatar-upload-area">
                        <img class="acc-avatar-upload-preview" id="avatarPreview" src="<?= $dataUserCurrent['avatar'] ?>" alt="Profile avatar">
                        <div>
                            <div class="acc-avatar-upload-btn-wrapper">
                                <button type="button" class="acc-btn-outline">
                                    <i class="fi-rr-picture"></i> Thay đổi ảnh đại diện
                                </button>
                                <input type="file" name="avatar" class="acc-avatar-input" id="avatarInput" accept=".png, .jpg, .jpeg">
                            </div>
                            <span class="acc-avatar-hint">Định dạng JPG, PNG hoặc GIF. Dung lượng tối đa 2MB.</span>
                        </div>
                    </div>

                    <!-- Personal Details -->
                    <h6 class="acc-section-title">Thông tin cơ bản</h6>
                    <div class="row">
                        <div class="col-md-6 acc-form-group">
                            <label class="acc-form-label">Họ và tên</label>
                            <input type="text" name="fullname" class="acc-form-control" value="<?= $dataUserCurrent['fullname'] ?? '' ?>" placeholder="Nhập họ và tên...">
                        </div>
                        <div class="col-md-6 acc-form-group">
                            <label class="acc-form-label">Địa chỉ Email</label>
                            <input type="email" name="email" class="acc-form-control" value="<?= $dataUserCurrent['email'] ?? '' ?>" placeholder="Nhập địa chỉ email...">
                        </div>
                        <div class="col-md-12 acc-form-group">
                            <label class="acc-form-label">Số điện thoại</label>
                            <input type="text" name="phone" class="acc-form-control" value="<?= $dataUserCurrent['phone'] ?? '' ?>" placeholder="Nhập số điện thoại...">
                        </div>

                    </div>

                    <!-- Extended Details -->
                    <h6 class="acc-section-title">Số đo & Thông tin thêm</h6>
                    <div class="row">
                        <div class="col-md-4 acc-form-group">
                            <label class="acc-form-label">Giới tính</label>
                            <select name="gender" class="acc-form-control">
                                <option value="">Chọn giới tính</option>
                                <option value="Nam" <?= ($dataUserCurrent['gender'] ?? '') == 'Nam' ? 'selected' : '' ?>>Nam</option>
                                <option value="Nữ" <?= ($dataUserCurrent['gender'] ?? '') == 'Nữ' ? 'selected' : '' ?>>Nữ</option>
                                <option value="Khác" <?= ($dataUserCurrent['gender'] ?? '') == 'Khác' ? 'selected' : '' ?>>Khác</option>
                            </select>
                        </div>
                        <div class="col-md-4 acc-form-group">
                            <label class="acc-form-label">Chiều cao (cm)</label>
                            <input type="number" step="0.1" name="height" class="acc-form-control" value="<?= $dataUserCurrent['height'] ?? '' ?>" placeholder="Ví dụ: 170">
                        </div>
                        <div class="col-md-4 acc-form-group">
                            <label class="acc-form-label">Cân nặng (kg)</label>
                            <input type="number" step="0.1" name="weight" class="acc-form-control" value="<?= $dataUserCurrent['weight'] ?? '' ?>" placeholder="Ví dụ: 65">
                        </div>
                    </div>

                    <!-- Password Change Accordion -->
                    <div class="acc-accordion">
                        <div class="acc-accordion-header" id="pwdAccordionHeader" onclick="togglePasswordSection()">
                            Khởi tạo lại mật khẩu (Tùy chọn)
                            <i class="fi-rr-angle-down acc-accordion-icon" id="pwdAccordionIcon"></i>
                        </div>
                        <div class="acc-accordion-body" id="pwdAccordionBody">
                            <div class="row">
                                <div class="col-md-12 acc-form-group">
                                    <label class="acc-form-label">Mật khẩu cũ</label>
                                    <input type="password" name="old_password" class="acc-form-control" placeholder="Chỉ nhập khi bạn muốn đổi mật khẩu">
                                </div>
                                <div class="col-md-6 acc-form-group">
                                    <label class="acc-form-label">Mật khẩu mới</label>
                                    <input type="password" name="new_password" class="acc-form-control" placeholder="Mật khẩu mới">
                                </div>
                                <div class="col-md-6 acc-form-group">
                                    <label class="acc-form-label">Nhập lại mật khẩu mới</label>
                                    <input type="password" name="re_new_password" class="acc-form-control" placeholder="Xác nhận mật khẩu">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="acc-modal-footer">
                        <button type="button" class="acc-btn-cancel" data-bs-dismiss="modal">Huỷ bỏ</button>
                        <button type="submit" class="acc-btn-save">Lưu thay đổi</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- Quick Script for Avatar Preview -->
<script>
    document.getElementById('avatarInput').addEventListener('change', function(event) {
        if (event.target.files && event.target.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatarPreview').src = e.target.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    });

    function togglePasswordSection() {
        var body = document.getElementById('pwdAccordionBody');
        var icon = document.getElementById('pwdAccordionIcon');
        if (body.style.display === "block") {
            body.style.display = "none";
            icon.classList.remove('open');
        } else {
            body.style.display = "block";
            icon.classList.add('open');
        }
    }
</script>

