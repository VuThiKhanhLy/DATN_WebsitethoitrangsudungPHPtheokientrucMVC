<link rel="stylesheet" href="public/admin/css/brand.css">

<?php
// Calculate statistics
$totalBrands = count($dataBrand);
$publishedBrands = count(array_filter($dataBrand, fn($b) => $b['status'] == 1));
$unpublishedBrands = count(array_filter($dataBrand, fn($b) => $b['status'] == 0));
?>

<div class="body d-flex py-3">
    <div class="container-xxl">
        <div class="page-header-premium">
            <div>
                <h1 class="page-title-premium">Danh sách thương hiệu</h1>
                <p class="page-subtitle-premium">Quản lý và cập nhật thông tin các thương hiệu đối tác.</p>
            </div>
            <a href="admin/add-brand" class="btn-premium-add">
                <i class="icofont-plus-circle"></i>
                Thêm thương hiệu mới
            </a>
        </div>

        <!-- Stats Grid -->
        <div class="brand-stats-grid">
            <div class="brand-stat-card">
                <div class="brand-stat-icon total">
                    <i class="icofont-listing-box"></i>
                </div>
                <div class="brand-stat-info">
                    <span class="brand-stat-label">Tổng thương hiệu</span>
                    <span class="brand-stat-value"><?= $totalBrands ?></span>
                </div>
            </div>
            <div class="brand-stat-card">
                <div class="brand-stat-icon active">
                    <i class="icofont-verification-check"></i>
                </div>
                <div class="brand-stat-info">
                    <span class="brand-stat-label">Đang công khai</span>
                    <span class="brand-stat-value"><?= $publishedBrands ?></span>
                </div>
            </div>
            <div class="brand-stat-card">
                <div class="brand-stat-icon inactive">
                    <i class="icofont-box"></i>
                </div>
                <div class="brand-stat-info">
                    <span class="brand-stat-label">Bản nháp</span>
                    <span class="brand-stat-value"><?= $unpublishedBrands ?></span>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="brand-table-card p-4 bg-white">
            <table id="brandListTable" class="brand-table">
                <thead>
                    <tr>
                        <th class="text-start">TÊN THƯƠNG HIỆU</th>
                        <th class="text-nowrap">NGÀY CẬP NHẬT</th>
                        <th class="text-center">TRẠNG THÁI</th>
                        <th class="text-center">THAO TÁC</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($dataBrand)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">Không có dữ liệu thương hiệu nào.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($dataBrand as $brand): ?>
                            <tr>
                                <td>
                                    <div class="brand-identity d-flex align-items-center gap-3">
                                        <div class="brand-avatar"
                                            style="width: 50px; height: 50px; border-radius: 12px; overflow: hidden; background: #f8fafc; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: center;">
                                            <?php if (!empty($brand['image'])): ?>
                                                <img src="<?= $brand['image'] ?>" alt="<?= $brand['name'] ?>"
                                                    style="width: 100%; height: 100%; object-fit: cover;">
                                            <?php else: ?>
                                                <span
                                                    class="text-primary fw-bold"><?= strtoupper(substr($brand['name'], 0, 2)) ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="brand-info">
                                            <div class="brand-name text-dark" style="font-weight: 500;"><?= $brand['name'] ?>
                                            </div>
                                            <div class="brand-id text-muted" style="font-size: 0.75rem;">ID:
                                                BR-<?= str_pad($brand['id'], 4, '0', STR_PAD_LEFT) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="brand-update-date"
                                        data-order="<?= strtotime($brand['create_at']) ?>"><?= Format::formatDate($brand['create_at']) ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="status-badge-premium <?= $brand['status'] == 1 ? 'active' : 'inactive' ?>">
                                        <?= $brand['status'] == 1 ? 'Công khai' : 'Bản nháp' ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group-premium">
                                        <a href="admin/update-brand/<?= $brand['id'] ?>" class="btn-action-premium edit"
                                            title="Chỉnh sửa">
                                            <i class="icofont-edit"></i>
                                        </a>
                                        <button onclick="handleConfirm('admin/brand/deleteBrand/<?= $brand['id'] ?>')"
                                            class="btn-action-premium delete" title="Xóa">
                                            <i class="icofont-ui-delete"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>

<script>
    $(document).ready(function () {
        // Check if DataTables is already initialized
        if ($.fn.DataTable.isDataTable('#brandListTable')) {
            $('#brandListTable').DataTable().destroy();
        }

        const table = $('#brandListTable').DataTable({
            responsive: false,
            // Match the layout: Length on left, Search and Filter on right
            dom: '<"d-flex justify-content-between align-items-center mb-4"lf>rt<"d-flex justify-content-between align-items-center mt-4"ip>',
            columnDefs: [
                { targets: 0, className: 'all' }, // Brand Name
                { targets: 1, className: 'all' }, // Date
                { targets: 2, className: 'all' }, // Status
                { targets: 3, className: 'all text-center', orderable: false }  // Actions
            ],
            buttons: [
                {
                    text: '<i class="icofont-filter"></i> Lọc',
                    className: 'btn btn-outline-secondary btn-filter-custom'
                }
            ],
            pageLength: 10,
            order: [[1, 'desc']],
            language: {
                processing: "Đang xử lý...",
                search: "",
                searchPlaceholder: "Tìm kiếm thương hiệu...",
                lengthMenu: "Hiển thị _MENU_ bản ghi",
                info: "Hiển thị _START_ đến _END_ trong tổng số _TOTAL_ kết quả",
                infoEmpty: "Hiển thị 0 đến 0 trong tổng số 0 kết quả",
                infoFiltered: "(được lọc từ _MAX_ mục)",
                loadingRecords: "Đang tải...",
                zeroRecords: "Không tìm thấy dữ liệu",
                emptyTable: "Không có dữ liệu trong bảng",
                paginate: {
                    first: "Đầu",
                    previous: "Trước",
                    next: "Tiếp",
                    last: "Cuối"
                }
            }
        });

        // Custom styling for the filter button and search input
        $('.btn-filter-custom').css({
            'border-radius': '10px',
            'background-color': '#fff',
            'border': '1px solid #e2e8f0',
            'color': '#64748b',
            'padding': '0.5rem 1rem',
            'font-weight': '500',
            'font-size': '0.875rem'
        });
    });
</script>