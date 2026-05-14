<link rel="stylesheet" href="public/admin/css/category.css?v=2">
<!-- Body: Body -->
<div class="body d-flex py-3">
    <div class="container-xxl">
        <div class="page-header-premium">
            <div>
                <h1 class="page-title-premium">Danh sách danh mục</h1>
                <p class="page-subtitle-premium">Quản lý và tổ chức các danh mục sản phẩm của cửa hàng.</p>
            </div>
            <a href="admin/add-category" class="btn-premium-add">
                <i class="icofont-plus-circle"></i>
                Thêm danh mục mới
            </a>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-12">
                <div class="card">
                    <div class="table-responsive">
                        <table id="myDataTable" class="table table-hover align-middle mb-0" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th class="text-start">TÊN DANH MỤC</th>
                                    <th class="text-center text-nowrap">NGÀY NHẬP</th>
                                    <th class="text-center">TRẠNG THÁI</th>
                                    <th class="text-center">THAO TÁC</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                foreach ($dataCate as $key => $dataCateItem) {
                                    extract($dataCateItem)
                                        ?>
                                    <tr>

                                        <td>
                                            <div class="d-flex align-items-center ">
                                                <img style="width: 50px;" class="rounded-2 me-3  object-fit-contain  "
                                                    src="<?= $image ?>" alt="<?= $name ?>">
                                                <p class="mb-0 text-dark" style="max-width: 250px;"><?= $name ?></p>
                                            </div>

                                        </td>
                                        <td class="text-center" data-order="<?= strtotime($create_at) ?>">
                                            <?= (isset($create_at) ? Format::formatDate($create_at) : 'Mới') ?></td>
                                        <td class="text-center">
                                            <span
                                                class="status-badge-premium <?= $status == 0 ? 'inactive' : 'active' ?>"><?= $status == 0 ? 'Bản nháp' : 'Công khai' ?></span>
                                        </td>

                                        <td class="text-center">
                                            <div class="btn-group-premium">
                                                <a href="admin/update-category/<?= $id ?>" class="btn-action-premium edit"
                                                    title="Chỉnh sửa">
                                                    <i class="icofont-edit"></i>
                                                </a>
                                                <button onclick="handleConfirm('admin/category/deleteCategory/<?= $id ?>')"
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
</div>

<script>
    $(document).ready(function () {
        // Destroy existing if any to avoid reinitialization error from layoutServer.php
        if ($.fn.DataTable.isDataTable('#myDataTable')) {
            $('#myDataTable').DataTable().destroy();
        }

        $('#myDataTable').DataTable({
            responsive: false,
            dom: '<"d-flex justify-content-between align-items-center mb-4"lf>rt<"d-flex justify-content-between align-items-center mt-4"ip>',
            columnDefs: [
                {
                    targets: [1, 2], // Ngày nhập, Trạng thái
                    className: 'text-center'
                },
                {
                    targets: 3, className: 'all text-center', orderable: false
                },
                {
                    targets: 0, // Tên danh mục
                    className: 'text-start'
                }
            ],
            order: [], // Respect server-side ordering (ID DESC)
            language: {
                search: "",
                searchPlaceholder: "Tìm kiếm nhanh...",
                lengthMenu: "Hiển thị _MENU_ bản ghi",
                info: "Hiển thị _START_ đến _END_ trong tổng số _TOTAL_ bản ghi",
                infoEmpty: "Không có dữ liệu",
                paginate: {
                    first: "Đầu",
                    last: "Cuối",
                    next: "Tiếp",
                    previous: "Trước"
                }
            }
        });
    });
</script>