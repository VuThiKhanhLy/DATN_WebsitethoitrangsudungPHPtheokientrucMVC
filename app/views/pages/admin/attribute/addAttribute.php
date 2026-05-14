<style>
    /* ============================================================
       ADD ATTRIBUTE - Premium Modern Styling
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
    .add-attribute-wrapper {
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
    .btn-premium-cancel {
        padding: 0.625rem 1.5rem;
        font-size: 0.875rem;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background-color: var(--bg-white);
        border: 1px solid var(--border-color);
        color: var(--text-main);
        text-decoration: none;
    }

    .btn-premium-cancel:hover {
        background-color: var(--bg-light);
        border-color: #cbd5e1;
        color: var(--text-main);
    }

    .btn-premium-save {
        padding: 0.625rem 1.5rem;
        font-size: 0.875rem;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background-color: var(--primary-color);
        border: 1px solid var(--primary-color);
        color: #fff !important;
        box-shadow: 0 4px 6px -1px rgba(93, 63, 211, 0.2);
        cursor: pointer;
    }

    .btn-premium-save:hover {
        background-color: var(--primary-hover);
        border-color: var(--primary-hover);
        transform: translateY(-1px);
        box-shadow: 0 10px 15px -3px rgba(93, 63, 211, 0.3);
    }
    
    .btn-back-premium {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background: var(--bg-white);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        color: var(--text-main);
        transition: all 0.2s;
        text-decoration: none;
    }

    .btn-back-premium:hover {
        background: var(--bg-light);
        color: var(--primary-color);
        border-color: #cbd5e1;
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
    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group:last-child {
        margin-bottom: 0;
    }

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
    
    .input-premium::placeholder {
        color: #94a3b8;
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

    /* --- Tag Input System --- */
    .tag-container-premium {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        padding: 8px;
        background-color: var(--bg-light);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        min-height: 48px;
        transition: all 0.3s;
    }

    .tag-container-premium:focus-within {
        background-color: var(--bg-white);
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(93, 63, 211, 0.1);
    }

    .tag-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background-color: rgba(93, 63, 211, 0.1);
        color: var(--primary-color);
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.8125rem;
        font-weight: 600;
    }

    .tag-item .remove-tag {
        cursor: pointer;
        display: flex;
        align-items: center;
        opacity: 0.6;
        transition: opacity 0.2s;
    }

    .tag-item .remove-tag:hover {
        opacity: 1;
    }

    .tag-input-premium {
        flex: 1;
        min-width: 120px;
        border: none;
        background: transparent;
        outline: none;
        padding: 4px;
        font-size: 0.9375rem;
        color: var(--text-main);
    }
</style>

<div class="add-attribute-wrapper">
    <div class="container-xxl">
        <form action="" method="post" enctype="multipart/form-data">
            
            <!-- Page Header -->
            <header class="page-header">
                <div class="header-left d-flex align-items-center gap-3">
                    <a href="admin/attributes" class="btn-back-premium">
                        <i class="icofont-arrow-left"></i>
                    </a>
                    <div>
                        <h1 class="page-title">Thêm thuộc tính</h1>
                        <p class="page-subtitle">Thiết lập thuộc tính sản phẩm mới (Màu sắc, kích thước...)</p>
                    </div>
                </div>
                <div class="header-actions">
                    <a href="admin/attributes" class="btn-premium-cancel">Hủy bỏ</a>
                    <button type="submit" class="btn-premium-save"><i class="icofont-save me-2"></i>Lưu thuộc tính</button>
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
                                <label class="label-premium">TÊN THUỘC TÍNH (NỘI BỘ) <span class="required">*</span></label>
                                <input type="text" name="name" 
                                       value="<?= $dataValueOld['name'] ?? '' ?>" 
                                       class="input-premium" 
                                       placeholder="VD: color, size, material..." 
                                       required>
                            </div>
                            
                            <div class="form-group">
                                <label class="label-premium">TÊN HIỂN THỊ (PUBLIC) <span class="required">*</span></label>
                                <input type="text" name="display_name" 
                                       value="<?= $dataValueOld['display_name'] ?? '' ?>" 
                                       class="input-premium" 
                                       placeholder="VD: Màu sắc, Kích thước, Chất liệu..." 
                                       required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="premium-card">
                        <div class="card-header-premium">
                            <h2 class="card-title-premium">Khởi tạo giá trị</h2>
                        </div>
                        <div class="card-body-premium">
                            <div class="form-group">
                                <label class="label-premium">DANH SÁCH GIÁ TRỊ</label>
                                <div class="tag-container-premium" id="tag-container">
                                    <input type="text" id="tag-input" 
                                           class="tag-input-premium" 
                                           placeholder="Nhập giá trị và nhấn Enter hoặc Dấu phẩy (,)">
                                </div>
                                <input type="hidden" name="value_name" id="hidden-value-name">
                                <p class="text-muted small mt-2">Ví dụ: Red, Blue, Green, XL, 256GB...</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Column (Right) -->
                <div class="col-lg-4">
                    <!-- Info Alert Box -->
                    <div class="info-box-premium mb-4">
                        <i class="icofont-info-circle"></i>
                        <div class="info-text">
                            <p><strong>Hướng dẫn:</strong> 
                                <br>- <b>Tên thuộc tính</b> dùng để quản lý hệ thống (thường viết liền không dấu, vd: <i>color</i>).
                                <br>- <b>Tên hiển thị</b> là tên khách hàng nhìn thấy trên website (vd: <i>Màu sắc</i>).
                                <br>- <b>Giá trị thuộc tính</b> nhập nhiều giá trị cách nhau bằng dấu phẩy (,). Có thể bỏ qua và thêm sau.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tagContainer = document.getElementById('tag-container');
        const tagInput = document.getElementById('tag-input');
        const hiddenInput = document.getElementById('hidden-value-name');
        const form = tagContainer.closest('form');
        
        let tags = [];

        // Pre-fill from existing value if any
        const initialValue = <?= json_encode($dataValueOld['value_name'] ?? '') ?>;
        if (initialValue) {
            initialValue.split(',').forEach(val => {
                if (val.trim()) addTag(val.trim());
            });
        }

        function addTag(text) {
            text = text.trim();
            if (!text || tags.includes(text)) return;

            tags.push(text);
            const tagEle = document.createElement('div');
            tagEle.className = 'tag-item';
            tagEle.innerHTML = `
                <span>${text}</span>
                <span class="remove-tag" data-tag="${text}">
                    <i class="icofont-close-line"></i>
                </span>
            `;
            tagContainer.insertBefore(tagEle, tagInput);
            tagInput.value = '';
            updateHiddenInput();
        }

        function removeTag(text) {
            tags = tags.filter(t => t !== text);
            const tagEles = tagContainer.querySelectorAll('.tag-item');
            tagEles.forEach(ele => {
                if (ele.querySelector('span').textContent === text) {
                    ele.remove();
                }
            });
            updateHiddenInput();
        }

        function updateHiddenInput() {
            hiddenInput.value = tags.join(',');
        }

        tagInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ',') {
                e.preventDefault();
                addTag(tagInput.value);
            }
            // Logic for Backspace (remove last tag if input is empty)
            if (e.key === 'Backspace' && tagInput.value === '' && tags.length > 0) {
                removeTag(tags[tags.length - 1]);
            }
        });

        tagContainer.addEventListener('click', (e) => {
            if (e.target.closest('.remove-tag')) {
                const tagText = e.target.closest('.remove-tag').dataset.tag;
                removeTag(tagText);
            } else {
                tagInput.focus();
            }
        });

        // Ensure we collect tags on submit just in case
        form.addEventListener('submit', () => {
            updateHiddenInput();
        });
    });
</script>
