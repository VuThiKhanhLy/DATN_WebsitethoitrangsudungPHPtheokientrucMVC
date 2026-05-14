<?php
// echo '<pre>';
// print_r($dataRole);
// echo '</pre>';
?>
<style>
    .btn-premium-save {
        background: #5D3FD3;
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
        color: #1e293b;
        border: 1px solid #e2e8f0;
        padding: 0.6rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s;
        text-transform: none !important;
    }
    .btn-premium-cancel:hover {
        background: #f8fafc;
    }
</style>

<section class="add-wrap-admin py-4">
    <div class="container-xxl">
        <form method="POST" enctype="multipart/form-data">
            <header class="page-header mb-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <a href="admin/role" class="btn-back-premium" title="Quay lại">
                        <i class="icofont-arrow-left"></i>
                    </a>
                    <div>
                        <h1 class="page-title" style="font-size: 1.5rem; font-weight: 700; color: #1e293b; margin: 0;">Cập nhật vai trò</h1>
                        <p class="text-muted small mb-0">Chỉnh sửa tên và mô tả cho vai trò <strong><?= $dataRole['name'] ?></strong>.</p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="admin/role" class="btn-premium-cancel">Hủy bỏ</a>
                    <button type="submit" class="btn-premium-save">
                        <i class="icofont-save"></i> Lưu vai trò
                    </button>
                </div>
            </header>

            <div class="row">
                <div class="col-sm-10 col-md-8 m-auto ">
                    <div class="card">
                        <div class="card-title-top">
                            <h5>Thông tin vai trò</h5>
                        </div>
                        <div class="form-input">
                            <div class="mb-5 row align-items-center">
                                <label class="form-label-title col-sm-3 mb-0">Tên vai trò <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <input name="name" class="form-control input-text" value="<?= $dataRole['name'] ?? '' ?>" type="text" placeholder="Tên vai trò không viết tiếng việt" required>
                                </div>
                            </div>
                            <!--  -->

                            <div class="mb-5 row align-items-center">
                                <label class="form-label-title col-sm-3 mb-0">Mô tả <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <input name="description" class="form-control input-text" value="<?= $dataRole['description'] ?? '' ?>" type="text" placeholder="Mô tả cho vai trò" required>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
