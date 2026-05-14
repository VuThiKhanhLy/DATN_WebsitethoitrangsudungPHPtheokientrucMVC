<!-- Style for Premium UI -->
<style>
    .premium-layout-wrapper {
        max-width: none;
        margin: 0;
    }

    .banner-premium-card {
        background: #fff;
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.02);
        position: relative;
        overflow: hidden;
        padding: 2.5rem !important;
        margin-bottom: 2rem;
    }

    .banner-premium-card::before {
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
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-title-premium i {
        color: #7c3aed;
        font-size: 1.3rem;
    }

    /* Premium Input Group with Icons */
    .premium-input-group {
        margin-bottom: 24px;
    }

    .premium-input-group label {
        display: block;
        font-size: 0.95rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 10px;
    }

    .input-with-icon {
        position: relative;
    }

    .input-with-icon .icon-left {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 1.2rem;
        transition: all 0.3s ease;
    }

    .input-premium {
        width: 100% !important;
        padding: 10px 20px 10px 50px !important;
        background: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        font-size: 0.95rem !important;
        color: #1a2332 !important;
        transition: all 0.3s ease !important;
    }

    .input-premium:focus {
        background: #fff !important;
        border-color: #7c3aed !important;
        box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.08) !important;
        outline: none !important;
    }

    .input-with-icon:focus-within .icon-left {
        color: #7c3aed;
    }

    /* Dashed Upload Area */
    .banner-upload-dashed {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 4rem 2rem;
        background: #fff;
        border: 2px dashed #e2e8f0;
        border-radius: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        width: 100%;
    }

    .banner-upload-dashed:hover {
        border-color: #7c3aed;
        background: #fcfaff;
    }

    .banner-upload-dashed i {
        font-size: 3rem;
        color: #94a3b8;
        margin-bottom: 1.25rem;
    }

    .banner-upload-dashed .upload-text {
        font-weight: 700;
        color: #1a2332;
        font-size: 1.1rem;
        margin-bottom: 6px;
    }

    .banner-upload-dashed .upload-subtext {
        font-size: 0.9rem;
        color: #64748b;
    }

    /* Image Preview Container */
    .banner-preview-container {
        width: 100%;
        max-width: 800px;
        margin: 0 auto 2rem;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        display: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .banner-preview-container img {
        width: 100%;
        height: auto;
        display: block;
    }

    /* Buttons */
    .btn-premium-save {
        background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(124, 58, 237, 0.2);
        text-transform: none !important;
    }

    .btn-premium-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(124, 58, 237, 0.3);
        color: white;
    }

    .btn-premium-cancel {
        background: #fff;
        color: #64748b;
        border: 1px solid #e2e8f0;
        padding: 10px 24px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-premium-cancel:hover {
        background: #f8fafc;
        color: #475569;
    }
</style>

<!-- Body: Body -->
<div class="body d-flex py-3 dashboard-container">
    <div class="container-xxl">
        <div class="premium-layout-wrapper">
            <form action="" method="post" enctype="multipart/form-data">
                
                <!-- Premium Header -->
                <div class="dash-page-header d-flex justify-content-between align-items-center mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <a href="admin/banner" class="btn-back-premium">
                            <i class="icofont-arrow-left"></i>
                        </a>
                        <div>
                            <h1 class="mb-1" style="font-size: 1.6rem; font-weight: 800; color: #1a2332;">Thêm banner mới</h1>
                            <p class="text-muted small mb-0">Tạo hình ảnh quảng cáo mới để hiển thị trên trang chủ.</p>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="admin/banner" class="btn-premium-cancel">Hủy bỏ</a>
                        <button type="submit" class="btn-premium-save">
                            <i class="icofont-save me-2"></i> Lưu banner
                        </button>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <!-- Card 1: Thông tin banner -->
                        <div class="banner-premium-card">
                            <div class="section-title-premium">
                                <i class="icofont-info-square"></i>
                                <span>Thông tin banner</span>
                            </div>

                            <div class="premium-input-group">
                                <label>Tiêu đề</label>
                                <div class="input-with-icon">
                                    <i class="icofont-text-width icon-left"></i>
                                    <input type="text" name="title" value="<?= $dataValueOld['title'] ?? '' ?>" class="input-premium" placeholder="Nhập tiêu đề chính cho banner...">
                                </div>
                            </div>

                            <div class="premium-input-group">
                                <label>Vị trí hiển thị</label>
                                <div class="input-with-icon">
                                    <i class="icofont-layout icon-left"></i>
                                    <select name="position" class="input-premium">
                                        <option value="slider" <?= (isset($dataValueOld['position']) && $dataValueOld['position'] == 'slider') ? 'selected' : '' ?>>Trang chủ (Slider chính)</option>
                                        <option value="middle" <?= (isset($dataValueOld['position']) && $dataValueOld['position'] == 'middle') ? 'selected' : '' ?>>Giữa trang (2 banner nhỏ)</option>
                                        <option value="bottom" <?= (isset($dataValueOld['position']) && $dataValueOld['position'] == 'bottom') ? 'selected' : '' ?>>Cuối trang (Ưu đãi nổi bật)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="premium-input-group">
                                <label>Tiêu đề phụ</label>
                                <div class="input-with-icon">
                                    <i class="icofont-image icon-left"></i>
                                    <input type="text" name="name" value="<?= $dataValueOld['name'] ?? '' ?>" class="input-premium" placeholder="Nhập tiêu đề phụ hoặc dòng thu hút...">
                                </div>
                            </div>

                            <div class="premium-input-group mb-0">
                                <label>Mô tả chi tiết</label>
                                <div class="input-with-icon">
                                    <i class="icofont-align-left icon-left" style="top: 15px !important; transform: none;"></i>
                                    <textarea name="description" class="input-premium" style="min-height: 120px; padding-top: 12px !important;" placeholder="Nhập nội dung mô tả chi tiết cho chương trình khuyến mãi/sản phẩm..."><?= $dataValueOld['description'] ?? '' ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: Hình ảnh banner -->
                        <div class="banner-premium-card">
                            <div class="section-title-premium">
                                <i class="icofont-picture"></i>
                                <span>Hình ảnh banner</span>
                            </div>
                            <p class="text-muted small mb-4">Chỉ chấp nhận hình ảnh ngang (khuyên dùng tỷ lệ 21:9 hoặc 16:9). Đúng định dạng file (JPG, PNG, WEBP), dung lượng tối đa 5MB.</p>
                            
                            <div class="banner-preview-container" id="banner-preview-box">
                                <img src="" id="banner-preview-img">
                            </div>

                            <label for="banner_thumb" class="banner-upload-dashed">
                                <i class="icofont-cloud-upload"></i>
                                <span class="upload-text">Nhấn để chọn ảnh banner</span>
                                <span class="upload-subtext">hoặc kéo thả file vào đây</span>
                                <input type="file" name="thumb" id="banner_thumb" hidden onchange="previewBannerThumb(this)" required>
                            </label>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewBannerThumb(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('banner-preview-img');
                const box = document.getElementById('banner-preview-box');
                
                img.src = e.target.result;
                box.style.display = 'block';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
