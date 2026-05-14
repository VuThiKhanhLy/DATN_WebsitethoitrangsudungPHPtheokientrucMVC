<link rel="stylesheet" href="public/admin/css/brand.css">

<div class="body d-flex py-3">
    <div class="container-xxl">
        <form method="post" enctype="multipart/form-data">
            <!-- Header with Actions -->
            <div class="brand-page-header d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
                <div class="d-flex align-items-center gap-3">
                    <a href="admin/brand" class="btn-back-premium" title="Quay lại">
                        <i class="icofont-arrow-left"></i>
                    </a>
                    <div>
                        <h1 class="brand-page-title" style="font-size: 1.5rem;">Thêm thương hiệu</h1>
                        <p class="brand-page-subtitle">Điền các thông tin dưới đây để tạo thương hiệu mới.</p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="admin/brand" class="btn-premium-cancel px-4">Hủy bỏ</a>
                    <button type="submit" class="btn-premium-save px-4"><i class="icofont-save me-2"></i>Lưu thương
                        hiệu</button>
                </div>
            </div>

            <div class="row g-4">
                <!-- Left Column: Info -->
                <div class="col-lg-8">
                    <div class="brand-form-card">
                        <div class="brand-form-header">
                            <h2 class="brand-form-title">Thông tin cơ bản</h2>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small">Tên thương hiệu <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-lg"
                                placeholder="Nhập tên thương hiệu (VD: Nike, Adidas...)"
                                value="<?= $dataValueOld['name'] ?? '' ?>" required>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-bold small">Mô tả thương hiệu</label>
                            <textarea name="description" class="form-control" rows="5"
                                placeholder="Viết vài dòng giới thiệu về thương hiệu này..."><?= $dataValueOld['description'] ?? '' ?></textarea>
                        </div>
                    </div>

                    <div class="brand-form-card">
                        <div class="brand-form-header">
                            <h2 class="brand-form-title">Hình ảnh Logo</h2>
                        </div>

                        <div class="brand-upload-zone" onclick="document.getElementById('brandLogoInput').click()">
                            <input type="file" id="brandLogoInput" name="image" hidden accept="image/*"
                                onchange="previewImage(this)">
                            <div class="brand-upload-icon">
                                <i class="icofont-cloud-upload"></i>
                            </div>
                            <div class="brand-upload-text">
                                <span>Nhấp để tải lên</span> hoặc kéo thả vào đây
                            </div>
                            <p class="brand-upload-hint">Hỗ trợ định dạng SVG, PNG, JPG (Tối đa 2MB)</p>

                            <div class="preview-container">
                                <img id="logoPreview" src="#" alt="Logo Preview" class="image-preview">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Status -->
                <div class="col-lg-4">
                    <div class="brand-form-card">
                        <div class="brand-form-header">
                            <h2 class="brand-form-title">Trạng thái hiển thị</h2>
                        </div>

                        <div class="brand-status-cards">
                            <label class="status-card" id="labelPublic">
                                <input type="radio" name="status" value="1" checked onchange="updateStatusUI()">
                                <div class="radio-indicator"></div>
                                <div class="status-info">
                                    <h5>Công khai</h5>
                                    <p>Khách hàng có thể thấy và lọc sản phẩm theo thương hiệu này.</p>
                                </div>
                            </label>

                            <label class="status-card" id="labelHidden">
                                <input type="radio" name="status" value="0" onchange="updateStatusUI()">
                                <div class="radio-indicator"></div>
                                <div class="status-info">
                                    <h5>Bản nháp</h5>
                                    <p>Tạm thời ẩn đi, chỉ quản trị viên mới có thể xem trong hệ thống.</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="alert alert-info border-0 shadow-sm"
                        style="border-radius: var(--brand-radius); background: #f0f9ff;">
                        <div class="d-flex gap-3">
                            <i class="icofont-info-circle fs-4 text-info"></i>
                            <div class="small">
                                <strong>Lưu ý:</strong> Đảm bảo logo có kích thước vuông (1:1) để hiển thị tốt nhất trên
                                trang web.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(input) {
        const preview = document.getElementById('logoPreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function updateStatusUI() {
        const publicRadio = document.querySelector('input[name="status"][value="1"]');
        const labelPublic = document.getElementById('labelPublic');
        const labelHidden = document.getElementById('labelHidden');

        if (publicRadio.checked) {
            labelPublic.classList.add('selected');
            labelHidden.classList.remove('selected');
        } else {
            labelHidden.classList.add('selected');
            labelPublic.classList.remove('selected');
        }
    }

    // Initialize UI
    updateStatusUI();
</script>