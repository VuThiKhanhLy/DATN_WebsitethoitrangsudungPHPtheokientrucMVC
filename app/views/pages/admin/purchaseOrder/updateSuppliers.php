<!-- Body: Body -->
<div class="body d-flex py-3">
    <div class="container-xxl">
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
            }
            .btn-premium-cancel:hover {
                background: #f8fafc;
            }
        </style>
        <form method="post" enctype="multipart/form-data">
            <div class="row align-items-center">
                <div class="border-0 mb-4">
                    <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                        <h3 class="fw-bold mb-0">Cập nhật nhà cung cấp</h3>
                        <div class="d-flex gap-2">
                            <a href="admin/suppliers" class="btn-premium-cancel">Hủy bỏ</a>
                            <button type="submit" class="btn-premium-save">
                                <i class="icofont-save"></i> Lưu thay đổi
                            </button>
                        </div>
                    </div>
                </div>
            </div> <!-- Row end  -->

            <div class="row g-3 mb-3">
                <div class="col-lg-4">
                    <div class="sticky-lg-top">
                        <div class="card mb-3">
                            <div class="card-header py-3 d-flex justify-content-between align-items-center bg-transparent border-bottom-0">
                                <h6 class="m-0 fw-bold">Trạng thái hiển thị</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-check">
                                    <input class="form-check-input" value="1" id="radio1Public" type="radio" name="status" checked>
                                    <label for="radio1Public" class="form-check-label">
                                        Công khai
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" value="0" id="radio1Hiden" type="radio" name="status">
                                    <label for="radio1Hiden" class="form-check-label">
                                        Ẩn
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card mb-3">
                        <div class="card-header py-3 d-flex justify-content-between bg-transparent border-bottom-0">
                            <h6 class="mb-0 fw-bold ">Thông tin cơ bản</h6>
                        </div>
                        <div class="card-body">

                            <div class="row g-3 align-items-center">
                                <div class="col-md-12">
                                    <label class="form-label">Tên nhà cung cấp </label>
                                    <input type="text" value="<?= $dataSuppliers['name'] ?? '' ?>" name="name" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Số điện thoại</label>
                                    <input type="tel" value="<?= $dataSuppliers['phone'] ?? '' ?>" name="phone" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" value="<?= $dataSuppliers['email'] ?? '' ?>" class="form-control">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Địa chỉ</label>
                                    <textarea name="address" class="form-control" cols="30" rows="2"><?= $dataSuppliers['address'] ?? '' ?></textarea>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div><!-- Row end  -->
        </form>

    </div>
</div>
