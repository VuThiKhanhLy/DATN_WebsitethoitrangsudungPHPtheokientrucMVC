<style>
    /* ============================================================ 
       UPDATE SUPPLIERS - Premium Modern Styling
       ============================================================ */
    :root {
        --primary-color: #5D3FD3;
        --primary-hover: #4b2cb5;
        --border-color: #e2e8f0;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --bg-light: #f8fafc;
        --bg-white: #ffffff;
        --radius: 16px;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    }

    .update-supplier-wrapper {
        padding: 2rem 0;
    }

    /* --- Page Header --- */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2.5rem;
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
        padding: 1.5rem 1.75rem 0.5rem;
        border-bottom: none;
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
    .form-group-premium {
        margin-bottom: 1.25rem;
    }

    .label-premium {
        display: block;
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
    }

    .required {
        color: #ef4444;
        margin-left: 2px;
    }

    .input-premium {
        width: 100%;
        padding: 0.75rem 1.25rem;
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

    .textarea-premium {
        min-height: 120px;
        resize: vertical;
    }

    /* --- Status Selection --- */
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

    .status-text h4 {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-main);
        margin: 0 0 0.25rem 0;
    }

    .status-text p {
        font-size: 0.8125rem;
        color: var(--text-muted);
        margin: 0;
        line-height: 1.5;
    }

    .radio-input-hidden {
        display: none;
    }
</style>

<div class="update-supplier-wrapper">
    <div class="container-xxl">
        <form method="post" enctype="multipart/form-data">
            
            <!-- Page Header -->
            <header class="page-header">
                <div class="header-info">
                    <a href="admin/suppliers" class="btn-back-premium" title="Quay lại">
                        <i class="icofont-arrow-left"></i>
                    </a>
                    <div class="page-title-group">
                        <h1>Cập nhật nhà cung cấp</h1>
                        <p class="page-subtitle">Chỉnh sửa thông tin chi tiết cho nhà cung cấp của bạn.</p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="admin/suppliers" class="btn-premium-cancel px-4">Hủy bỏ</a>
                    <button type="submit" class="btn-premium-save px-4"><i class="icofont-save me-2"></i>Lưu nhà cung cấp</button>
                </div>
            </header>

            <div class="row g-4">
                <!-- Main Content (Left) -->
                <div class="col-lg-8">
                    <div class="premium-card">
                        <div class="card-header-premium">
                            <h2 class="card-title-premium">Thông tin cơ bản</h2>
                        </div>
                        <div class="card-body-premium">
                            <div class="form-group-premium">
                                <label class="label-premium">TÊN NHÀ CUNG CẤP <span class="required">*</span></label>
                                <input type="text" value="<?= $dataSuppliers['name'] ?? '' ?>" name="name" class="input-premium" placeholder="Nhập tên nhà cung cấp..." required>
                            </div>

                            <div class="form-group-premium">
                                <label class="label-premium">SỐ ĐIỆN THOẠI</label>
                                <input type="tel" value="<?= $dataSuppliers['phone'] ?? '' ?>" name="phone" class="input-premium" placeholder="Nhập số điện thoại...">
                            </div>

                            <div class="form-group-premium">
                                <label class="label-premium">EMAIL</label>
                                <input type="email" name="email" value="<?= $dataSuppliers['email'] ?? '' ?>" class="input-premium" placeholder="Nhập địa chỉ email...">
                            </div>

                            <div class="form-group-premium">
                                <label class="label-premium">ĐỊA CHỈ</label>
                                <textarea name="address" class="input-premium textarea-premium" placeholder="Nhập địa chỉ chi tiết..."><?= $dataSuppliers['address'] ?? '' ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar (Right) -->
                <div class="col-lg-4">
                    <div class="premium-card">
                        <div class="card-header-premium">
                            <h2 class="card-title-premium">Trạng thái hiển thị</h2>
                        </div>
                        <div class="card-body-premium">
                            <div class="status-group">
                                <!-- Option: Public -->
                                <label class="status-card-option <?= ($dataSuppliers['status'] ?? 1) == 1 ? 'active' : '' ?>" id="label-active">
                                    <input type="radio" name="status" value="1" class="radio-input-hidden" <?= ($dataSuppliers['status'] ?? 1) == 1 ? 'checked' : '' ?>>
                                    <div class="radio-circle"></div>
                                    <div class="status-text">
                                        <h4>Công khai</h4>
                                        <p>Hiển thị nhà cung cấp này trong danh sách hệ thống.</p>
                                    </div>
                                </label>

                                <!-- Option: Draft -->
                                <label class="status-card-option <?= ($dataSuppliers['status'] ?? 1) == 0 ? 'active' : '' ?>" id="label-draft">
                                    <input type="radio" name="status" value="0" class="radio-input-hidden" <?= ($dataSuppliers['status'] ?? 1) == 0 ? 'checked' : '' ?>>
                                    <div class="radio-circle"></div>
                                    <div class="status-text">
                                        <h4>Bản nháp</h4>
                                        <p>Tạm thời ẩn đi, chỉ quản trị viên mới có thể xem trong hệ thống.</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const radioCards = document.querySelectorAll('.status-card-option');
        
        radioCards.forEach(card => {
            card.addEventListener('click', () => {
                radioCards.forEach(c => c.classList.remove('active'));
                card.classList.add('active');
                card.querySelector('input[type="radio"]').checked = true;
            });
        });
    });
</script>
