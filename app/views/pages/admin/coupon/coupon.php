<link rel="stylesheet" href="public/admin/css/coupon.css">
<!-- Body: Body -->
<div class="body d-flex py-3">
    <div class="container-xxl">
        <div class="page-header-premium">
            <div>
                <h1 class="page-title-premium">Danh sách khuyến mãi</h1>
                <p class="page-subtitle-premium">Quản lý và cập nhật thông tin các chương trình khuyến mãi.</p>
            </div>
            <a href="admin/add-coupon" class="btn-premium-add">
                <i class="icofont-plus-circle"></i>
                Thêm khuyến mãi mới
            </a>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-12">
                <div class="card">
                    <?php
                    // echo '<pre>';
                    // print_r($dataCoupon);
                    // echo '</pre>';
                    ?>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="couponTable" class="table table-hover align-middle mb-0" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>ẢNH</th>
                                        <th>MÃ</th>
                                        <th>TIÊU ĐỀ</th>
                                        <th>HẾT HẠN</th>
                                        <th>GIÁ TRỊ</th>
                                        <th>TỐI THIỂU</th>
                                        <th class="text-center">TRẠNG THÁI</th>
                                        <th class="text-center">THAO TÁC</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($dataCoupon as $dataCouponItem) {
                                        extract($dataCouponItem);

                                        ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center ">
                                                    <img style="width: 50px;" class="rounded-2 me-3  object-fit-contain  "
                                                        src="<?= $thumb ?>" alt="<?= $title ?>">

                                                </div>

                                            </td>
                                            <td><?= $code ?></td>
                                            <td><?= $title ?></td>
                                            <td data-order="<?= strtotime($expired) ?>"><?= Format::formatDate($expired) ?>
                                            </td>
                                            <td><?= $value ?></td>
                                            <td class="text-nowrap"><?= Format::formatCurrency($min_amount) ?></td>
                                            <td>
                                                <?php
                                                $isExpired = strtotime($expired) < time();
                                                $badgeClass = $isExpired ? 'inactive' : ($status == 1 ? 'active' : 'draft');
                                                $badgeText = $isExpired ? 'Hết hạn' : ($status == 1 ? 'Công khai' : 'Bản nháp');
                                                ?>
                                                <span
                                                    class="status-badge-premium <?= $badgeClass ?>"><?= $badgeText ?></span>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group-premium">
                                                    <?php if (strtotime($expired) >= time()): ?>
                                                        <a href="admin/update-coupon/<?= $id ?>" class="btn-action-premium edit"
                                                            title="Chỉnh sửa">
                                                            <i class="icofont-edit"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    <button onclick="handleConfirm('admin/coupon/deleteCoupon/<?= $id ?>')"
                                                        type="button" class="btn-action-premium delete" title="Xóa">
                                                        <i class="icofont-ui-delete"></i>
                                                    </button>
                                                </div>
                                            </td>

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
        // Destroy existing if any to avoid reinitialization error
        if ($.fn.DataTable.isDataTable('#couponTable')) {
            $('#couponTable').DataTable().destroy();
        }

        $('#couponTable').DataTable({
            responsive: false,
            // dom: l - length, f - filtering, r - processing, t - table, i - information, p - pagination
            // Push search (f) to the right and length (l) to the left
            dom: '<"d-flex justify-content-between align-items-center mb-4"lf>rt<"d-flex justify-content-between align-items-center mt-4"ip>',
            columnDefs: [{
                targets: -1,
                className: 'all text-center',
                orderable: false
            },
            {
                targets: -2,
                className: 'text-center'
            },
            {
                targets: 2,
                width: '15%'
            }, // Title
            {
                targets: 3,
                width: '15%'
            }, // Date
            {
                targets: 1,
                width: '10%'
            } // Code
            ],
            order: [],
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