<!-- Style for Premium UI -->
<style>
    .premium-layout-wrapper {
        max-width: none;
        margin: 0;
    }

    .news-premium-card {
        background: #fff;
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.02);
        position: relative;
        overflow: hidden;
        padding: 2rem !important;
        margin-bottom: 2rem;
    }

    .news-premium-card::before {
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

    /* Premium Input Group */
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

    .premium-input-group label span {
        color: #ef4444;
    }

    .input-premium {
        width: 100% !important;
        padding: 7px 16px !important;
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

    /* Dashed Upload Area */
    .news-upload-dashed {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 3rem 2rem;
        background: #fff;
        border: 2px dashed #e2e8f0;
        border-radius: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        width: 100%;
    }

    .news-upload-dashed:hover {
        border-color: #7c3aed;
        background: #fcfaff;
    }

    .news-upload-dashed i {
        font-size: 2.5rem;
        color: #94a3b8;
        margin-bottom: 1rem;
    }

    .news-upload-dashed .upload-text {
        font-weight: 700;
        color: #1a2332;
        margin-bottom: 4px;
    }

    .news-upload-dashed .upload-subtext {
        font-size: 0.85rem;
        color: #64748b;
    }

    /* Image Preview Container */
    .news-preview-container {
        width: 100%;
        max-width: 400px;
        margin: 0 auto 1.5rem;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        display: <?= !empty($dataNews['thumb']) ? 'block' : 'none' ?>;
    }

    .news-preview-container img {
        width: 100%;
        height: auto;
        display: block;
    }

    /* Status Selection Boxes */
    .status-options-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }

    .status-option-box {
        position: relative;
        padding: 1.25rem 1.5rem;
        background: #fff;
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .status-option-box:hover {
        border-color: #cbd5e1;
    }

    .status-option-box.active {
        border-color: #7c3aed;
        background: #fbfaff;
    }

    .status-option-box.active .radio-circle {
        border-color: #7c3aed;
        background: #7c3aed;
    }

    .status-option-box.active .radio-circle::after {
        content: '';
        width: 6px;
        height: 6px;
        background: #fff;
        border-radius: 50%;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .radio-circle {
        width: 18px;
        height: 18px;
        border: 2px solid #cbd5e1;
        border-radius: 50%;
        position: relative;
        flex-shrink: 0;
    }

    .status-text h6 {
        margin: 0;
        font-weight: 700;
        color: #1a2332;
        font-size: 0.95rem;
    }

    .status-text p {
        margin: 4px 0 0;
        font-size: 0.85rem;
        color: #64748b;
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

    /* Target CKEditor height specifically */
    .ck-editor__editable {
        min-height: 150px !important;
    }

    .ck-content {
        min-height: 150px !important;
    }

    /* Style for CKEditor Toolbar Hover */
    .ck.ck-button:not(.ck-disabled):hover,
    .ck.ck-button.ck-on:not(.ck-disabled):hover {
        background: rgba(124, 58, 237, 0.1) !important;
        color: #7c3aed !important;
    }

    .ck.ck-button.ck-on {
        background: rgba(124, 58, 237, 0.05) !important;
        color: #7c3aed !important;
    }

    /* Style for CKEditor Tooltips */
    .ck-tooltip .ck-tooltip__text {
        background: #7c3aed !important;
        color: white !important;
        border-radius: 6px !important;
        font-weight: 500 !important;
        padding: 4px 10px !important;
    }

    .ck-tooltip .ck-tooltip__arrow::after {
        border-top-color: #7c3aed !important;
    }
</style>

<!-- Body: Body -->
<div class="body d-flex py-3 dashboard-container">
    <div class="container-xxl">
        <div class="premium-layout-wrapper">
            <form action="" method="post" enctype="multipart/form-data" class="dirty-check-form">
            
            <!-- Premium Header -->
            <div class="dash-page-header d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center gap-3">
                    <a href="admin/news" class="btn-back-premium">
                        <i class="icofont-arrow-left"></i>
                    </a>
                    <div>
                        <h1 class="mb-1" style="font-size: 1.6rem; font-weight: 800; color: #1a2332;">Cập nhật bài viết</h1>
                        <p class="text-muted small mb-0">Chỉnh sửa nội dung cho bài viết của cửa hàng.</p>
                    </div>
                </div>
                <div class="d-flex gap-2 dirty-check-actions">
                    <a href="admin/news" class="btn-premium-cancel">Hủy bỏ</a>
                    <button type="submit" class="btn-premium-save">
                        <i class="icofont-save me-2"></i> Lưu bài viết
                    </button>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-12">
                    <!-- Card: Nội dung bài viết -->
                    <div class="news-premium-card">
                        <div class="premium-input-group">
                            <label>Tiêu đề bài viết <span>*</span></label>
                            <input type="text" name="title" value="<?= $dataNews['title'] ?? '' ?>" class="input-premium" placeholder="Nhập tiêu đề ấn tượng..." required>
                        </div>

                        <div class="premium-input-group mb-0">
                            <label>Nội dung chi tiết <span>*</span></label>
                            <div class="editor-container" style="border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;">
                                <textarea id="editor" name="content" class="form-control" style="min-height: 500px !important;">
                                    <?= $dataNews['content'] ?? '' ?>
                                </textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Card: Ảnh đại diện bài viết -->
                    <div class="news-premium-card">
                        <div class="section-title-premium">
                            <i class="icofont-image"></i>
                            <span>Ảnh đại diện bài viết</span>
                        </div>
                        <p class="text-muted small mb-4">Bức ảnh này sẽ hiển thị dưới dạng hình thu nhỏ của bài viết. Khuyên dùng ảnh ngang (tỷ lệ 16:9), định dạng JPG/PNG/WEBP, tối đa 5MB. Bỏ qua nếu không muốn thay đổi ảnh.</p>
                        
                        <div class="news-preview-container" id="news-preview-box">
                            <img src="<?= $dataNews['thumb'] ?? '' ?>" id="news-preview-img">
                        </div>

                        <label for="news_thumb" class="news-upload-dashed">
                            <i class="icofont-cloud-upload"></i>
                            <span class="upload-text">Nhấn để tải hình ảnh mới lên</span>
                            <span class="upload-subtext">hoặc kéo thả file ảnh vào khu vực này</span>
                            <input type="file" name="thumb" id="news_thumb" hidden onchange="previewNewsThumb(this)">
                        </label>
                    </div>

                    <!-- Card: Trạng thái hiển thị -->
                    <div class="news-premium-card">
                        <div class="section-title-premium" style="margin-bottom: 2rem;">
                            <i class="icofont-eye-alt"></i>
                            <span>Trạng thái hiển thị</span>
                        </div>

                        <div class="status-options-grid">
                            <label class="status-option-box <?= $dataNews['status'] == 1 ? 'active' : '' ?>" onclick="updateStatusSelection(this)">
                                <input type="radio" name="status" value="1" <?= $dataNews['status'] == 1 ? 'checked' : '' ?> hidden>
                                <div class="radio-circle"></div>
                                <div class="status-text">
                                    <h6>Công khai</h6>
                                    <p>Hiển thị ngay trên web.</p>
                                </div>
                            </label>

                            <label class="status-option-box <?= $dataNews['status'] == 0 ? 'active' : '' ?>" onclick="updateStatusSelection(this)">
                                <input type="radio" name="status" value="0" <?= $dataNews['status'] == 0 ? 'checked' : '' ?> hidden>
                                <div class="radio-circle"></div>
                                <div class="status-text">
                                    <h6>Bản nháp</h6>
                                    <p>Lưu dưới dạng bản nháp.</p>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function previewNewsThumb(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('news-preview-img');
                const box = document.getElementById('news-preview-box');
                
                img.src = e.target.result;
                box.style.display = 'block';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function updateStatusSelection(element) {
        // Remove active class from all boxes
        document.querySelectorAll('.status-option-box').forEach(box => {
            box.classList.remove('active');
        });
        // Add active class to clicked box
        element.classList.add('active');
        // Check the hidden radio button
        element.querySelector('input[type="radio"]').checked = true;
    }
</script>
