<style>
    /* ============================================================
       UPDATE CATEGORY - Premium Modern Styling
       ============================================================ */
    
    :root {
        --primary-color: #5D3FD3;
        --primary-hover: #4b2cb5;
        --border-color: #e2e8f0;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --bg-light: #f8fafc;
        --bg-white: #ffffff;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --radius: 16px;
    }

    /* --- Page Layout --- */
    .update-category-wrapper {
        padding: 2rem 0;
        background-color: transparent;
    }

    /* --- Header Section --- */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2.5rem;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .header-info {
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }

    .page-title-group h1 {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-main);
        margin: 0;
        letter-spacing: -0.02em;
    }

    .page-subtitle {
        font-size: 0.875rem;
        color: var(--text-muted);
        margin-top: 0.25rem;
    }

    .header-actions {
        display: flex;
        gap: 1rem;
    }

    /* --- Premium Cards --- */
    .premium-card {
        background: var(--bg-white);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }

    .card-header-premium {
        padding: 1.5rem 1.75rem 0.5rem;
        border-bottom: none;
        background: transparent;
    }

    .card-title-premium {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--text-main);
        margin: 0;
    }

    .card-body-premium {
        padding: 1.5rem 1.75rem 1.75rem;
    }

    /* --- Form Components --- */
    .btn-premium-save {
        background-color: var(--primary-color);
        border: 1px solid var(--primary-color);
        color: #fff !important;
        box-shadow: 0 4px 6px -1px rgba(93, 63, 211, 0.2);
        padding: 0.625rem 1.5rem;
        font-size: 0.875rem;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-transform: none !important;
    }

    .btn-premium-save:hover {
        background-color: var(--primary-hover);
        border-color: var(--primary-hover);
        transform: translateY(-1px);
        box-shadow: 0 10px 15px -3px rgba(93, 63, 211, 0.3);
    }

    .btn-premium-cancel {
        background-color: var(--bg-white);
        border: 1px solid var(--border-color);
        color: var(--text-main);
        padding: 0.625rem 1.5rem;
        font-size: 0.875rem;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none !important;
        text-transform: none !important;
    }

    .btn-premium-cancel:hover {
        background-color: var(--bg-light);
        border-color: #cbd5e1;
    }

    .label-premium {
        display: block;
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: none !important;
        letter-spacing: normal;
        margin-bottom: 0.5rem;
    }

    .label-premium .required {
        color: #ef4444;
        margin-left: 2px;
    }

    .input-premium {
        width: 100%;
        padding: 0.75rem 1.25rem;
        font-size: 0.9375rem;
        background-color: var(--bg-light);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        color: var(--text-main);
        transition: all 0.3s;
    }

    .input-premium:focus {
        background-color: var(--bg-white);
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 4px rgba(93, 63, 211, 0.1);
    }

    /* --- Image Preview Section --- */
    .image-management-area {
        position: relative;
        background: var(--bg-light);
        border: 1px dashed var(--border-color);
        border-radius: 12px;
        min-height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .image-management-area:hover {
        border-color: var(--primary-color);
        background: #f5f3ff;
    }

    .preview-image-wrapper {
        position: relative;
        padding: 1rem;
        width: 100%;
        display: flex;
        justify-content: center;
    }

    #preview-img {
        max-width: 500px;
        max-height: 350px;
        width: 100%;
        border-radius: 12px;
        object-fit: contain;
        display: block;
    }

    .btn-delete-image {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        width: 32px;
        height: 32px;
        background: #fff;
        border: 1px solid #fee2e2;
        color: #ef4444;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        z-index: 10;
    }

    .btn-delete-image:hover {
        background: #ef4444;
        color: #fff;
        border-color: #ef4444;
        transform: scale(1.1);
    }

    .upload-placeholder {
        text-align: center;
        padding: 2rem;
    }

    .upload-placeholder i {
        font-size: 2.5rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
        display: block;
    }

    .file-input-hidden {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        z-index: 5;
    }

    /* --- Status Selection Cards --- */
    .status-group {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .status-card-option {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.25rem;
        border: 2px solid var(--border-color);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .status-card-option:hover {
        border-color: #cbd5e1;
        background-color: var(--bg-light);
    }

    .status-card-option.active {
        border-color: var(--primary-color);
        background-color: #f5f3ff;
    }

    .radio-circle {
        width: 22px;
        height: 22px;
        border: 2px solid #cbd5e1;
        border-radius: 50%;
        background: #fff;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 2px;
        transition: all 0.2s;
    }

    .status-card-option.active .radio-circle {
        border-color: var(--primary-color);
    }

    .status-card-option.active .radio-circle::after {
        content: '';
        width: 10px;
        height: 10px;
        background: var(--primary-color);
        border-radius: 50%;
    }

    .status-info-text h4 {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-main);
        margin: 0 0 0.25rem 0;
    }

    .status-info-text p {
        font-size: 0.8125rem;
        color: var(--text-muted);
        margin: 0;
        line-height: 1.5;
    }

    .radio-input-hidden {
        display: none;
    }

    /* --- Info Alert Box --- */
    .info-alert-box {
        background-color: #f0f9ff;
        border: 1px solid #e0f2fe;
        border-radius: 12px;
        padding: 1.25rem;
        display: flex;
        gap: 0.875rem;
        align-items: center;
    }

    .info-alert-box i {
        font-size: 1.25rem;
        color: #0ea5e9;
    }

    .info-alert-box p {
        margin: 0;
        font-size: 0.8125rem;
        color: #0c4a6e;
        line-height: 1.5;
    }

    .info-alert-box p strong {
        color: #075985;
    }

</style>

<div class="update-category-wrapper">
    <div class="container-xxl">
        <form action="" method="post" enctype="multipart/form-data" class="dirty-check-form">
            
            <!-- Standardized Page Header -->
            <header class="page-header">
                <div class="header-info">
                    <a href="admin/category" class="btn-back-premium" title="Quay lại">
                        <i class="icofont-arrow-left"></i>
                    </a>
                    <div class="page-title-group">
                        <h1>Cập nhật danh mục</h1>
                        <p class="page-subtitle">Chỉnh sửa các thông tin dưới đây để cập nhật danh mục hiện tại.</p>
                    </div>
                </div>
                <div class="header-actions dirty-check-actions">
                    <a href="admin/category" class="btn-premium-cancel px-4">Hủy bỏ</a>
                    <button type="submit" class="btn-premium-save"><i class="icofont-save me-2"></i>Lưu danh mục</button>
                </div>
            </header>

            <div class="row g-4">
                <!-- Main Content (Left) -->
                <div class="col-lg-8">
                    <!-- Basic Information Card -->
                    <div class="premium-card">
                        <div class="card-header-premium">
                            <h2 class="card-title-premium">Thông tin cơ bản</h2>
                        </div>
                        <div class="card-body-premium">
                            <div class="form-group">
                                <label class="label-premium">Tên danh mục <span class="required">*</span></label>
                                <input type="text" name="name" 
                                       value="<?= $dataCate['name'] ?? '' ?>" 
                                       class="input-premium" 
                                       placeholder="Nhập tên danh mục (VD: Áo thun, Trang sức...)" 
                                       required>
                            </div>
                        </div>
                    </div>

                    <!-- Category Image Card -->
                    <div class="premium-card">
                        <div class="card-header-premium">
                            <h2 class="card-title-premium">Hình ảnh danh mục</h2>
                        </div>
                        <div class="card-body-premium">
                            <div class="image-management-area" id="drop-zone">
                                <div class="upload-placeholder <?= !empty($dataCate['image']) ? 'd-none' : '' ?>" id="image-placeholder">
                                    <i class="icofont-cloud-upload"></i>
                                    <p class="upload-main-text"><span>Nhấn để tải lên</span> hoặc kéo thả file vào đây</p>
                                    <p class="upload-hint-text">SVG, PNG, JPG hoặc GIF</p>
                                </div>
                                <div class="preview-image-wrapper <?= empty($dataCate['image']) ? 'd-none' : '' ?>" id="image-preview-wrapper">
                                    <img id="preview-img" src="<?= $dataCate['image'] ?? '#' ?>" alt="Preview">
                                    <div class="btn-delete-image" id="btn-clear-image" title="Xóa ảnh">
                                        <i class="icofont-ui-delete"></i>
                                    </div>
                                </div>
                                <input type="file" name="image" id="category-image-input" class="file-input-hidden" accept="image/*">
                            </div>
                            <p class="text-muted small mt-3 mb-0">
                                <i class="icofont-info-circle me-1"></i> Định dạng hỗ trợ: JPG, PNG, WEBP. Tối đa 5MB.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Content (Right) -->
                <div class="col-lg-4">
                    <!-- Display Status Card -->
                    <div class="premium-card">
                        <div class="card-header-premium">
                            <h2 class="card-title-premium">Trạng thái hiển thị</h2>
                        </div>
                        <div class="card-body-premium">
                            <div class="status-group">
                                <!-- Option: Public -->
                                <label class="status-card-option <?= $dataCate['status'] == 1 ? 'active' : '' ?>" id="label-active">
                                    <input type="radio" name="status" value="1" class="radio-input-hidden" <?= $dataCate['status'] == 1 ? 'checked' : '' ?>>
                                    <div class="radio-circle"></div>
                                    <div class="status-info-text">
                                        <h4>Công khai</h4>
                                        <p>Khách hàng có thể thấy và lọc sản phẩm theo danh mục này.</p>
                                    </div>
                                </label>

                                <!-- Option: Draft -->
                                <label class="status-card-option <?= $dataCate['status'] == 0 ? 'active' : '' ?>" id="label-draft">
                                    <input type="radio" name="status" value="0" class="radio-input-hidden" <?= $dataCate['status'] == 0 ? 'checked' : '' ?>>
                                    <div class="radio-circle"></div>
                                    <div class="status-info-text">
                                        <h4>Bản nháp</h4>
                                        <p>Tạm thời ẩn đi, chỉ quản trị viên mới có thể xem trong hệ thống.</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Info Alert Box -->
                    <div class="info-alert-box">
                        <i class="icofont-info-circle"></i>
                        <p><strong>Lưu ý:</strong> Đảm bảo logo có kích thước vuông (1:1) để hiển thị tốt nhất trên trang web.</p>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- Status Radio Button Logic ---
        const radioCards = document.querySelectorAll('.status-card-option');
        radioCards.forEach(card => {
            card.addEventListener('click', () => {
                radioCards.forEach(c => c.classList.remove('active'));
                card.classList.add('active');
                card.querySelector('input[type="radio"]').checked = true;
            });
        });

        // --- Image Preview Handling ---
        const imageInput = document.getElementById('category-image-input');
        const previewImg = document.getElementById('preview-img');
        const previewWrapper = document.getElementById('image-preview-wrapper');
        const placeholder = document.getElementById('image-placeholder');
        const clearBtn = document.getElementById('btn-clear-image');
        
        imageInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewWrapper.classList.remove('d-none');
                    placeholder.classList.add('d-none');
                }
                reader.readAsDataURL(file);
            }
        });

        clearBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            imageInput.value = ''; // Clear file input
            previewImg.src = '#';
            previewWrapper.classList.add('d-none');
            placeholder.classList.remove('d-none');
        });

        // --- Drag and Drop Handling ---
        const dropZone = document.getElementById('drop-zone');
        
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, e => {
                e.preventDefault();
                e.stopPropagation();
            }, false);
        });

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => dropZone.style.borderColor = 'var(--primary-color)', false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => dropZone.style.borderColor = '#cbd5e1', false);
        });

        dropZone.addEventListener('drop', e => {
            const dt = e.dataTransfer;
            const files = dt.files;
            imageInput.files = files;
            
            const event = new Event('change');
            imageInput.dispatchEvent(event);
        }, false);
    });
</script>
