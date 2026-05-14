<style>
    :root {
        --primary-color: #5D3FD3;
        --border-color: #e2e8f0;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --bg-white: #ffffff;
    }
    .dash-page-header {
        padding: 1.5rem 0;
        margin-bottom: 2rem;
        border-bottom: 1px solid var(--border-color);
    }
    .btn-premium-save {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 0.6rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s;
        text-transform: none !important;
    }
    .btn-premium-save:hover {
        background: #4b2cb5;
        transform: translateY(-2px);
    }
    .btn-premium-cancel {
        background: white;
        color: var(--text-main);
        border: 1px solid var(--border-color);
        padding: 0.6rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s;
        text-transform: none !important;
    }
    .btn-premium-cancel:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }
    .switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 26px;
    }
    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 34px;
    }
    .slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }
    input:checked + .slider {
        background-color: var(--primary-color);
    }
    input:checked + .slider:before {
        transform: translateX(24px);
    }
</style>

<section class="add-wrap-admin">
    <div class="container-xxl">
        <form method="POST" enctype="multipart/form-data">
            <div class="dash-page-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <a href="admin/payment-method" class="btn-back-premium">
                        <i class="icofont-arrow-left"></i>
                    </a>
                    <div>
                        <h1 class="mb-1" style="font-size: 1.6rem; font-weight: 800; color: #1a2332;">Cập nhật hình thức thanh toán</h1>
                        <p class="text-muted small mb-0">Chỉnh sửa thông tin phương thức thanh toán.</p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="admin/payment-method" class="btn-premium-cancel">Hủy bỏ</a>
                    <button type="submit" class="btn-premium-save">
                        <i class="icofont-save"></i> Lưu hình thức
                    </button>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12">
                    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                        <div class="card-body p-4">
                            <div class="form-input">
                                <div class="mb-4 row align-items-center">
                                    <label class="form-label-title col-sm-3 mb-0 fw-bold">Tên mã hiệu <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input name="name" class="form-control" style="border-radius: 10px; padding: 0.8rem;" value="<?= $dataPaymentMethod['name'] ?? '' ?>" type="text" placeholder="VD: cod, vnpay, momo..." required>
                                    </div>
                                </div>

                                <div class="mb-4 row align-items-center">
                                    <label class="form-label-title col-sm-3 mb-0 fw-bold">Tên hiển thị <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input name="display_name" class="form-control" style="border-radius: 10px; padding: 0.8rem;" value="<?= $dataPaymentMethod['display_name'] ?? '' ?>" type="text" placeholder="Tên hiển thị khách hàng nhìn thấy" required>
                                    </div>
                                </div>

                                <div class="mb-4 row align-items-center">
                                    <label class="form-label-title col-sm-3 mb-0 fw-bold">Mô tả <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <textarea name="description" class="form-control" style="border-radius: 10px; padding: 0.8rem;" cols="1" rows="3" placeholder="Mô tả ngắn gọn"><?= $dataPaymentMethod['description'] ?? '' ?></textarea>
                                    </div>
                                </div>

                                <div class="mb-4 row align-items-center">
                                    <label class="form-label-title col-sm-3 mb-0 fw-bold">Trạng thái</label>
                                    <div class="col-sm-9">
                                        <label class="switch">
                                            <?php
                                            $status = $dataPaymentMethod['status'] ?? '';
                                            $checkedStatus = $status == 1 ? 'checked' : '';
                                            ?>
                                            <input name="status" <?= $checkedStatus ?> value="1" type="checkbox">
                                            <span class="slider"></span>
                                        </label>
                                    </div>
                                </div>

                                <div class="mb-0 row align-items-center">
                                    <label class="form-label-title col-sm-3 mb-0 fw-bold">Ảnh hiện tại</label>
                                    <div class="col-sm-6">
                                        <input name="image" class="form-control" style="border-radius: 10px; padding: 0.6rem;" type="file">
                                    </div>
                                    <div class="col-sm-3">
                                        <img class="img-review rounded shadow-sm" style="max-height: 100px; padding: 5px; border: 1px solid #eee;" src="<?= $dataPaymentMethod['thumb'] ?>" alt="<?= $dataPaymentMethod['name'] ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
