<!-- Style for Premium UI -->
<style>
    .premium-layout-wrapper {
        max-width: none;
        margin: 0;
    }

    .user-premium-card {
        background: #fff;
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.02);
        position: relative;
        overflow: hidden;
        padding: 2rem !important;
        margin-bottom: 2rem; /* Increased spacing */
    }

    .user-premium-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(135deg, #7c3aed 0%, #a78bfa 100%);
    }

    .section-title-premium {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1a2332;
        margin-bottom: 1.75rem;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-title-premium i {
        color: #7c3aed;
        font-size: 1.3rem;
    }

    /* Premium Input Group */
    .premium-input-group {
        margin-bottom: 20px;
    }

    .premium-input-group label {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 8px;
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
        top: 50% !important;
        transform: translateY(-50%) !important;
        color: #94a3b8 !important;
        font-size: 1.1rem !important;
        pointer-events: none !important;
    }

    .input-with-icon .input-premium {
        width: 100% !important;
        padding: 12px 16px 12px 48px !important;
        background: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        font-size: 0.95rem !important;
        color: #1a2332 !important;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }

    .input-with-icon .input-premium:focus {
        background: #fff !important;
        border-color: #7c3aed !important;
        box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.08) !important;
        outline: none !important;
    }

    /* Logo Upload Styles */
    .logo-preview-container {
        width: 180px;
        height: 180px;
        margin: 0 auto 2rem;
        border-radius: 16px;
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    .logo-preview-container img {
        max-width: 80%;
        max-height: 80%;
        object-fit: contain;
    }

    .logo-preview-container i {
        font-size: 4rem;
        color: #e2e8f0;
    }

    .logo-upload-dashed {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        background: #fff;
        border: 2px dashed #e2e8f0;
        border-radius: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
    }

    .logo-upload-dashed:hover {
        border-color: #7c3aed;
        background: #fcfaff;
    }

    .logo-upload-dashed i {
        font-size: 1.5rem;
        color: #7c3aed;
        margin-bottom: 8px;
    }

    .logo-upload-dashed span {
        font-weight: 600;
        color: #7c3aed;
        font-size: 0.9rem;
    }

    .btn-premium-save {
        background: #5D3FD3;
        color: white !important;
        border: none;
        padding: 10px 24px;
        border-radius: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        text-transform: none !important;
    }

    .btn-premium-save:hover {
        background: #4b2cb5;
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(93, 63, 211, 0.2);
        color: white;
    }

    .btn-premium-cancel {
        background: #fff;
        color: #1a2332;
        border: 1px solid #e2e8f0;
        padding: 10px 24px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .btn-premium-cancel:hover {
        background: #f8fafc;
        color: #1a2332;
        border-color: #cbd5e1;
    }
</style>

<!-- Body: Body -->
<div class="body d-flex py-3 dashboard-container">
    <div class="container-xxl">
        <div class="premium-layout-wrapper">
            <form action="" method="post" enctype="multipart/form-data" class="dirty-check-form">
                <input type="hidden" name="store_id" value="<?= $dataStoreCustom['id'] ?? '' ?>">
                
                <!-- Premium Header -->
                <div class="row g-4 mb-3">
                    <div class="col-12">
                        <div class="dash-page-header d-flex justify-content-between align-items-center px-0">
                            <div class="d-flex align-items-center">
                                <div>
                                    <h1 class="mb-1" style="font-size: 1.6rem; font-weight: 800; color: #1a2332;">Hồ sơ cửa hàng</h1>
                                    <p class="text-muted small mb-0">Tùy chỉnh nhận diện thương hiệu và thông tin hiển thị công khai.</p>
                                </div>
                            </div>
                            <div class="d-flex gap-2 dirty-check-actions">
                                <a href="admin" class="btn-premium-cancel">Hủy bỏ</a>
                                <button type="submit" class="btn-premium-save">
                                    <i class="icofont-save me-2"></i> Cập nhật
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Left Column -->
                    <div class="col-lg-7">
                        <!-- Card: Thông tin chung -->
                        <div class="user-premium-card">
                            <div class="section-title-premium">
                                <i class="icofont-info-circle"></i>
                                <span>Thông tin chung</span>
                            </div>

                            <div class="premium-input-group">
                                <label>Tên cửa hàng <span>*</span></label>
                                <div class="input-with-icon">
                                    <i class="icofont-home icon-left"></i>
                                    <input type="text" name="name" value="<?= $dataStoreCustom['name'] ?? '' ?>" class="input-premium" placeholder="Nhập tên cửa hàng của bạn" required>
                                </div>
                            </div>

                            <div class="premium-input-group mb-0">
                                <label>Giờ hoạt động</label>
                                <div class="input-with-icon">
                                    <i class="icofont-clock-time icon-left"></i>
                                    <input type="text" name="open_time" value="<?= $dataStoreCustom['open_time'] ?? '' ?>" class="input-premium" placeholder="Ví dụ: 8:00 AM - 10:00 PM">
                                </div>
                            </div>
                        </div>

                        <!-- Card: Liên hệ & Vị trí -->
                        <div class="user-premium-card">
                            <div class="section-title-premium">
                                <i class="icofont-location-pin"></i>
                                <span>Liên hệ & Vị trí</span>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="premium-input-group">
                                        <label>Hotline hỗ trợ <span>*</span></label>
                                        <div class="input-with-icon">
                                            <i class="icofont-phone icon-left"></i>
                                            <input type="text" name="phone" value="<?= $dataStoreCustom['phone'] ?? '' ?>" class="input-premium" placeholder="Số điện thoại liên hệ" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="premium-input-group">
                                        <label>Email cửa hàng <span>*</span></label>
                                        <div class="input-with-icon">
                                            <i class="icofont-envelope icon-left"></i>
                                            <input type="email" name="email" value="<?= $dataStoreCustom['email'] ?? '' ?>" class="input-premium" placeholder="admin@example.com" required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="premium-input-group mb-0">
                                <label>Địa chỉ cụ thể <span>*</span></label>
                                <div class="input-with-icon">
                                    <i class="icofont-location-arrow icon-left" style="top: 26px !important;"></i>
                                    <textarea name="address" class="input-premium" style="height: 100px; padding-top: 15px; padding-left: 48px;" placeholder="Nhập địa chỉ chi tiết của cửa hàng..." required><?= $dataStoreCustom['address'] ?? '' ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-lg-5">
                        <!-- Card: Nhận diện thương hiệu -->
                        <div class="user-premium-card">
                            <div class="section-title-premium">
                                <i class="icofont-brand-design"></i>
                                <span>Nhận diện thương hiệu</span>
                            </div>

                            <div class="logo-preview-container" id="logo-preview-box">
                                <?php if (!empty($dataStoreCustom['logo'])): ?>
                                    <img src="<?= $dataStoreCustom['logo'] ?>" id="preview-img">
                                <?php else: ?>
                                    <i class="icofont-brand-design" id="placeholder-icon"></i>
                                    <img src="" id="preview-img" style="display:none;">
                                <?php endif; ?>
                            </div>

                            <div class="text-center mb-4">
                                <label for="logo-input" class="logo-upload-dashed">
                                    <i class="icofont-upload-alt"></i>
                                    <span>Tải logo mới</span>
                                    <input type="file" name="logo" id="logo-input" hidden onchange="previewLogo(this)">
                                </label>
                            </div>

                            <div class="bg-light p-3 rounded-2 text-center">
                                <p class="text-muted small mb-0">
                                    Sử dụng hình ảnh tỷ lệ 1:1.<br>
                                    Định dạng PNG, JPG (Tối đa 5MB).
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewLogo(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('preview-img');
                const icon = document.getElementById('placeholder-icon');
                
                img.src = e.target.result;
                img.style.display = 'block';
                if(icon) icon.style.display = 'none';
                
                // Optional: Add success effect to container
                document.getElementById('logo-preview-box').style.borderColor = '#7c3aed';
                document.getElementById('logo-preview-box').style.background = '#fff';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
