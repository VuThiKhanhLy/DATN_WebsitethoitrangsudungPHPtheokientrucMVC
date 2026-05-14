<!-- Body: Body -->
<div class="body d-flex py-3">
    <div class="container-xxl">
        <div class="page-header-premium">
            <div>
                <h1 class="page-title-premium">Danh sách nhà cung cấp</h1>
                <p class="page-subtitle-premium">Quản lý thông tin liên hệ và danh sách các nhà cung cấp.</p>
            </div>
            <a href="admin/add-suppliers" class="btn-premium-add">
                <i class="icofont-plus-circle"></i>
                Thêm nhà cung cấp mới
            </a>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="myDataTable" class="table table-hover align-middle mb-0" style="width: 100%;">
                                <thead>
    
                                    <tr>
                                        <th>TÊN NHÀ CUNG CẤP</th>
                                        <th class="text-nowrap">NGÀY THAM GIA</th>
                                        <th>EMAIL</th>
                                        <th>SỐ ĐIỆN THOẠI</th>
                                        <th>ĐỊA CHỈ</th>
                                        <th class="text-center">THAO TÁC</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($dataSuppliers as $key => $dataSuppliersItem) {
                                        extract($dataSuppliersItem)
                                            ?>
                                        <tr>
    
                                            <td>
                                                <div class="text-dark"><?= $name ?></div>
                                            </td>
                                            <td data-order="<?= strtotime($create_at) ?>"><?= Format::formatDate($create_at) ?></td>
                                            <td><?= $email ?></td>
                                            <td><?= $phone ?></td>
                                            <td><?= $address ?></td>
    
                                            <td class="text-center">
                                                <div class="btn-group-premium">
                                                    <a href="admin/update-suppliers/<?= $id ?>"
                                                        class="btn-action-premium edit" title="Chỉnh sửa">
                                                        <i class="icofont-edit"></i>
                                                    </a>
                                                    <button
                                                        onclick="handleConfirm('admin/suppliers/deleteSuppliers/<?= $id ?>')"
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
    $(document).ready(function() {
        // Destroy existing initialization if any
        if ($.fn.DataTable.isDataTable('#myDataTable')) {
            $('#myDataTable').DataTable().destroy();
        }

        $('#myDataTable').dataTable({
            responsive: false,
            columnDefs: [
                { targets: 0, className: 'all' }, // Tên nhà cung cấp
                { targets: 1, className: 'all' }, // Ngày tham gia
                { targets: 5, className: 'all text-center', orderable: false } // Thao tác
            ],
            dom: '<"d-flex justify-content-between align-items-center mb-4"<"d-flex align-items-center gap-2"l><"d-flex align-items-center gap-2"f>>rt<"d-flex justify-content-between align-items-center mt-4"ip>',
            order: [[1, 'desc']],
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
