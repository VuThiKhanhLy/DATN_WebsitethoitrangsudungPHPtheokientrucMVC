<style>
    /* ============================================================
       ADD CATEGORY - Premium Modern Styling (Refined)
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
        --radius: 12px;
    }

    /* --- Page Layout --- */
    .add-category-wrapper {
        padding: 2rem 0;
        background-color: transparent;
    }

    /* --- Header Section --- */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 2.5rem;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }

    .page-title {
        font-size: 1.875rem;
        font-weight: 700;
        color: var(--text-main);
        margin: 0;
        letter-spacing: -0.025em;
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

    /* --- Buttons --- */
    .btn-premium {
        padding: 0.625rem 1.5rem;
        font-size: 0.875rem;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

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

    /* --- Cards --- */
    .premium-card {
        background: var(--bg-white);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }

    .card-header-premium {
        padding: 1.5rem 1.5rem 0.75rem;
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
        padding: 1.5rem;
    }

    /* --- Form Elements --- */
    .label-premium {
        display: block;
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
    }

    .label-premium .required {
        color: #ef4444;
        margin-left: 2px;
    }

    .input-premium {
        width: 100%;
        padding: 0.75rem 1rem;
        font-size: 0.9375rem;
        background-color: var(--bg-light);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        color: var(--text-main);
        transition: all 0.3s;
    }

    .input-premium:focus {
        background-color: var(--bg-white);
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 4px rgba(93, 63, 211, 0.1);
    }

    /* --- Upload Area --- */
    .upload-zone {
        border: 2px dashed var(--border-color);
        border-radius: 12px;
        padding: 3rem 2rem;
        text-align: center;
        background-color: var(--bg-light);
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }

    .upload-zone:hover {
        border-color: var(--primary-color);
        background-color: #f5f3ff;
    }

    .upload-icon-wrapper {
        width: 64px;
        height: 64px;
        background: var(--bg-white);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.25rem;
        box-shadow: var(--shadow-sm);
    }

    .upload-icon-wrapper i {
        font-size: 1.75rem;
        color: var(--primary-color);
    }

    .upload-main-text {
        font-size: 0.9375rem;
        color: var(--text-muted);
        font-weight: 500;
        margin-bottom: 0.25rem;
    }

    .upload-main-text span {
        color: var(--primary-color);
        font-weight: 700;
    }

    .upload-hint-text {
        font-size: 0.75rem;
        color: #94a3b8;
    }

    .file-input-hidden {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
    }

    /* --- Status Radio Cards --- */
    .status-card-option {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.25rem;
        border: 2px solid var(--border-color);
        border-radius: 12px;
        margin-bottom: 1rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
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

    .status-content h4 {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-main);
        margin: 0 0 0.25rem 0;
    }

    .status-content p {
        font-size: 0.8125rem;
        color: var(--text-muted);
        margin: 0;
        line-height: 1.5;
    }

    .radio-input-hidden {
        display: none;
    }

    /* --- Info Box --- */
    .info-box-premium {
        background-color: #f0f9ff;
        border: 1px solid #e0f2fe;
        border-radius: 12px;
        padding: 1.25rem;
        display: flex;
        gap: 0.875rem;
        align-items: flex-start;
    }

    .info-box-premium i {
        font-size: 1.25rem;
        color: #0ea5e9;
    }

    .info-box-premium p {
        margin: 0;
        font-size: 0.8125rem;
        color: #0c4a6e;
        line-height: 1.5;
    }

    .info-box-premium p strong {
        color: #075985;
    }

    /* Image Preview */
    .preview-image-wrapper {
        position: relative;
        padding: 1rem;
        width: 100%;
        display: flex;
        justify-content: center;
    }

    #preview-img {
        max-width: 100%;
        max-height: 300px;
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

    .d-none {
        display: none !important;
    }

</style>

<div class="add-category-wrapper">
    <div class="container-xxl">
        <form action="" method="post" enctype="multipart/form-data">
            
            <!-- Page Header -->
            <header class="page-header">
                <div class="header-left d-flex align-items-center gap-3">
                    <a href="admin/category" class="btn-back-premium">
                        <i class="icofont-arrow-left"></i>
                    </a>
                    <div>
                        <h1 class="page-title">Thêm danh mục</h1>
                        <p class="page-subtitle">Điền các thông tin dưới đây để tạo danh mục mới.</p>
                    </div>
                </div>
                <div class="header-actions">
                    <a href="admin/category" class="btn-premium-cancel px-4">Hủy bỏ</a>
                    <button type="submit" class="btn-premium-save"><i class="icofont-save me-2"></i>Lưu danh mục</button>
                </div>
            </header>

            <div class="row g-4">
                <!-- Main Column (Left) -->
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
                                       value="<?= $dataValueOld['name'] ?? '' ?>" 
                                       class="input-premium" 
                                       placeholder="Nhập tên danh mục (VD: Áo thun, Váy đầm...)" 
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
                            <div class="upload-zone" id="drop-zone" style="position: relative; overflow: hidden; min-height: 200px;">
                                <div id="upload-placeholder">
                                    <div class="upload-icon-wrapper">
                                        <i class="icofont-cloud-upload"></i>
                                    </div>
                                    <p class="upload-main-text"><span>Nhấn để tải lên</span> hoặc kéo thả file vào đây</p>
                                    <p class="upload-hint-text">SVG, PNG, JPG hoặc GIF</p>
                                </div>
                                <div class="preview-image-wrapper d-none" id="image-preview-wrapper">
                                    <img id="preview-img" src="#" alt="Preview">
                                    <div class="btn-delete-image" id="btn-clear-image" title="Xóa ảnh">
                                        <i class="icofont-ui-delete"></i>
                                    </div>
                                </div>
                                <input type="file" name="image" id="category-image-input" class="file-input-hidden" accept="image/*">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Column (Right) -->
                <div class="col-lg-4">
                    <!-- Status Selection Card -->
                    <div class="premium-card">
                        <div class="card-header-premium">
                            <h2 class="card-title-premium">Trạng thái hiển thị</h2>
                        </div>
                        <div class="card-body-premium">
                            <!-- Option: Public -->
                            <label class="status-card-option active" id="label-active">
                                <input type="radio" name="status" value="1" class="radio-input-hidden" checked>
                                <div class="radio-circle"></div>
                                <div class="status-content">
                                    <h4>Công khai</h4>
                                    <p>Khách hàng có thể thấy và lọc sản phẩm theo danh mục này.</p>
                                </div>
                            </label>

                            <!-- Option: Draft -->
                            <label class="status-card-option" id="label-draft">
                                <input type="radio" name="status" value="0" class="radio-input-hidden">
                                <div class="radio-circle"></div>
                                <div class="status-content">
                                    <h4>Bản nháp</h4>
                                    <p>Tạm thời ẩn đi, chỉ quản trị viên mới có thể xem trong hệ thống.</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Info Alert Box -->
                    <div class="info-box-premium">
                        <i class="icofont-info-circle"></i>
                        <div class="info-text">
                            <p><strong>Lưu ý:</strong> Đảm bảo logo có kích thước vuông (1:1) để hiển thị tốt nhất trên trang web.</p>
                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- Status Radio Handling ---
        const radioOptions = document.querySelectorAll('.status-card-option');
        
        radioOptions.forEach(option => {
            const input = option.querySelector('input[type="radio"]');
            
            option.addEventListener('click', () => {
                // Remove active class from all
                radioOptions.forEach(opt => opt.classList.remove('active'));
                
                // Add active to current
                option.classList.add('active');
                
                // Check the hidden input
                input.checked = true;
            });
        });

        // --- Image Preview Handling ---
        const imageInput = document.getElementById('category-image-input');
        const previewImg = document.getElementById('preview-img');
        const previewWrapper = document.getElementById('image-preview-wrapper');
        const placeholder = document.getElementById('upload-placeholder');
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
            dropZone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => dropZone.style.borderColor = 'var(--primary-color)', false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => dropZone.style.borderColor = 'var(--border-color)', false);
        });

        dropZone.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            imageInput.files = files;
            
            const event = new Event('change');
            imageInput.dispatchEvent(event);
        }
    });
</script>
