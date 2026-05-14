<?php
// echo '<pre>';
// print_r($dataUserAd);
// echo '</pre>';
?>
<!-- Body: Body -->
<div class="body d-flex py-3">
    <div class="container-xxl">
        <div class="page-header-premium">
            <div>
                <h1 class="page-title-premium">Danh sách người dùng</h1>
                <p class="page-subtitle-premium">Quản lý danh sách người dùng và thông tin tài khoản.</p>
            </div>
            <a href="admin/add-user" class="btn-premium-add">
                <i class="icofont-plus-circle"></i>
                Thêm người dùng mới
            </a>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <table id="myDataTable" class="table table-hover align-middle mb-0" style="width: 100%;">
                            <thead>

                                <tr>
                                    <th>HỌ VÀ TÊN</th>
                                    <th class="text-nowrap">NGÀY THAM GIA</th>
                                    <th>EMAIL</th>
                                    <th>SỐ ĐIỆN THOẠI</th>
                                    <th>TRẠNG THÁI</th>
                                    <th class="text-center">THAO TÁC</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                foreach ($dataUserAd as $key => $dataUserAdItem) {
                                    extract($dataUserAdItem)
                                        ?>
                                    <tr>

                                        <td>
                                            <div class="d-flex align-items-center ">
                                                <img style="width: 50px;" class="rounded-2 me-3  object-fit-contain  "
                                                    src="<?= $avatar ?>" alt="<?= $fullname ?>">
                                                <p class="mb-0 text-dark"><?= $fullname ?></p>
                                            </div>

                                        </td>
                                        <td data-order="<?= strtotime($create_At) ?>"><?= Format::formatDate($create_At) ?>
                                        </td>
                                        <td><?= $email ?></td>
                                        <td><?= $phone ?></td>
                                        <td>
                                            <span
                                                class="status-badge-premium <?= $isBlock == 1 ? 'inactive' : 'active' ?>"><?= $isBlock == 1 ? 'Bị khoá' : 'Công khai' ?></span>
                                        </td>

                                        <td class="text-center">
                                            <div class="btn-group-premium">
                                                <a href="admin/update-user/<?= $id ?>" class="btn-action-premium edit"
                                                    title="Chỉnh sửa">
                                                    <i class="icofont-edit"></i>
                                                </a>
                                                <button onclick="handleConfirm('admin/user/deleteUser/<?= $id ?>')"
                                                    type="button" class="btn-action-premium delete" title="Xóa">
                                                    <i class="icofont-ui-delete"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } ?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>