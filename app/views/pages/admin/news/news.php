<!-- Body: Body -->
<div class="body d-flex py-3">
    <div class="container-xxl">
        <div class="page-header-premium">
            <div>
                <h1 class="page-title-premium">Danh sách bài viết</h1>
                <p class="page-subtitle-premium">Quản lý các bài viết và nội dung blog của cửa hàng.</p>
            </div>
            <a href="admin/add-news" class="btn-premium-add">
                <i class="icofont-plus-circle"></i>
                Thêm bài viết mới
            </a>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <?php
                        // echo '<pre>';
                        // print_r($dataNews);
                        // echo '</pre>';
                        ?>
                        <table id="myDataTable" class="table table-hover align-middle mb-0" style="width: 100%;">
                            <thead>

                                <tr>
                                    <th class="text-start">TIÊU ĐỀ</th>
                                    <th class="text-start text-nowrap">NGÀY ĐĂNG</th>
                                    <th class="text-start">NGƯỜI ĐĂNG</th>
                                    <th class="text-start">LƯỢT XEM</th>
                                    <th class="text-start">TRẠNG THÁI</th>
                                    <th class="text-center">THAO TÁC</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                foreach ($dataNews as $key => $dataNewsItem) {
                                    extract($dataNewsItem)
                                        ?>
                                    <tr>

                                        <td>
                                            <div class="d-flex align-items-center ">
                                                <img style="width: 50px; height: 50px;" class="rounded-2 me-3 object-fit-cover flex-shrink-0"
                                                    src="<?= $thumb ?>" alt="<?= $title ?>">
                                                <p class="mb-0 text-dark"><?= $title ?></p>
                                            </div>
                                        </td>
                                        <td class="text-start" data-order="<?= strtotime($create_at) ?>"><?= Format::formatDate($create_at) ?></td>
                                        <td class="text-start"><?= $fullname ?></td>
                                        <td class="text-start"><?= $view ?></td>
                                        <td class="text-start">
                                            <span
                                                class="status-badge-premium <?= $status == 0 ? 'inactive' : 'active' ?>"><?= $status == 0 ? 'Bản nháp' : 'Công khai' ?></span>
                                        </td>

                                        <td class="text-center">
                                            <div class="btn-group-premium">
                                                <a href="admin/update-news/<?= $id ?>" class="btn-action-premium edit" title="Chỉnh sửa">
                                                    <i class="icofont-edit"></i>
                                                </a>
                                                <button onclick="handleConfirm('admin/delete-news/<?= $id ?>')"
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
