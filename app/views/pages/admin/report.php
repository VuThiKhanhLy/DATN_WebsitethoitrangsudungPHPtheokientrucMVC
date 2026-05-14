<?php
function getPaginationUrl($p, $fields) {
    $params = $fields;
    $params['page'] = $p;
    return 'admin/report?' . http_build_query($params);
}
?>
<div class="dashboard-container body d-flex py-3">
    <div class="container-xxl">

        <!-- Page Header -->
        <div class="dash-page-header d-flex justify-content-between align-items-center mb-4 dash-animate dash-animate-delay-1">
            <div>
                <h1 class="h2 mb-1 fw-bold text-dark" style="letter-spacing: -0.5px;">
                    <?php 
                        if ($tab == 'product') echo 'Thống kê sản phẩm';
                        elseif ($tab == 'user') echo 'Thống kê người dùng';
                        else echo 'Thống kê doanh thu';
                    ?>
                </h1>
                <p class="text-muted mb-0 small fw-medium">Hệ thống phân tích tài chính chuyên nghiệp</p>
            </div>
            <div class="d-flex gap-2">
                <button id="btn-export-excel" class="btn btn-outline-success rounded-pill px-4 shadow-sm fw-bold">
                    <i class="fas fa-file-excel me-2"></i> Xuất Excel
                </button>
                <button id="btn-export-pdf" class="btn btn-outline-danger rounded-pill px-4 shadow-sm fw-bold">
                    <i class="fas fa-file-pdf me-2"></i> Xuất PDF
                </button>
            </div>
        </div>

        <!-- Tab Navigation -->
        <ul class="nav nav-pills mb-4 gap-2 dash-animate dash-animate-delay-1" id="reportTabs">
            <li class="nav-item">
                <a class="nav-link rounded-pill px-4 fw-bold <?= ($tab == 'revenue') ? 'active' : 'bg-white shadow-sm' ?>" href="admin/report?tab=revenue">
                    <i class="fas fa-money-bill-wave me-2"></i> Doanh thu
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-pill px-4 fw-bold <?= ($tab == 'product') ? 'active' : 'bg-white shadow-sm' ?>" href="admin/report?tab=product">
                    <i class="fas fa-box me-2"></i> Sản phẩm
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-pill px-4 fw-bold <?= ($tab == 'user') ? 'active' : 'bg-white shadow-sm' ?>" href="admin/report?tab=user">
                    <i class="fas fa-users me-2"></i> Người dùng
                </a>
            </li>
        </ul>

        <!-- Filter Bar -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 dash-animate dash-animate-delay-2">
            <div class="card-body py-3 px-4">
                <form method="GET" action="admin/report" id="filter-form">
                    <input type="hidden" name="tab" value="<?= $tab ?>">

                    <?php if ($tab == 'revenue'): ?>
                        <div class="row g-3 align-items-end">
                            <div class="col-md-2" id="wrap-start">
                                <label class="form-label small fw-bold text-muted mb-1" id="label-start">Từ ngày</label>
                                <input type="text" id="start_date" name="start_date" class="form-control form-control-sm rounded-3" value="<?= $rawStartDate ?? '' ?>" placeholder="Tất cả" autocomplete="off">
                            </div>
                            <div class="col-md-2" id="wrap-end">
                                <label class="form-label small fw-bold text-muted mb-1" id="label-end">Đến ngày</label>
                                <input type="text" id="end_date" name="end_date" class="form-control form-control-sm rounded-3" value="<?= $endDate ?>" autocomplete="off">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted mb-1">Gộp theo</label>
                                <select class="form-select form-select-sm rounded-3" name="group_by" id="group_by">
                                    <option value="day" <?= ($groupBy == 'day') ? 'selected' : '' ?>>Theo ngày</option>
                                    <option value="month" <?= ($groupBy == 'month') ? 'selected' : '' ?>>Theo tháng</option>
                                    <option value="year" <?= ($groupBy == 'year') ? 'selected' : '' ?>>Theo năm</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small fw-bold text-muted mb-1">Trạng thái</label>
                                <select class="form-select form-select-sm rounded-3" name="type">
                                    <option value="all" <?= ($reportType == 'all') ? 'selected' : '' ?>>Tất cả đơn</option>
                                    <option value="completed" <?= ($reportType == 'completed') ? 'selected' : '' ?>>Hoàn thành</option>
                                </select>
                            </div>
                            <div class="col-md-2 d-flex gap-2">
                                <button type="submit" class="btn btn-primary btn-sm rounded-3 flex-fill fw-bold">
                                    <i class="fas fa-filter me-1"></i> Lọc
                                </button>
                                <?php 
                                    $hasFilter = false;
                                    if(!empty($fields['start_date']) || !empty($fields['end_date']) || ($fields['type'] ?? 'all') !== 'all' || ($fields['group_by'] ?? 'day') !== 'day') {
                                        $hasFilter = true;
                                    }
                                    if($hasFilter): 
                                ?>
                                    <a href="admin/report?tab=revenue" class="btn btn-outline-secondary btn-sm rounded-3 fw-bold btn-clear-filter" title="Xóa lọc">
                                        <i class="fas fa-times"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php elseif ($tab == 'product'): ?>
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted mb-1">Danh mục</label>
                                <select class="form-select form-select-sm rounded-3" name="cate_id">
                                    <option value="">Tất cả danh mục</option>
                                    <?php foreach($categories as $c): ?>
                                    <option value="<?= $c['id'] ?>" <?= (($fields['cate_id'] ?? '') == $c['id']) ? 'selected' : '' ?>><?= $c['name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted mb-1">Trạng thái</label>
                                <select class="form-select form-select-sm rounded-3" name="status">
                                    <option value="">Tất cả</option>
                                    <option value="selling" <?= (($fields['status'] ?? '') == 'selling') ? 'selected' : '' ?>>Đang bán</option>
                                    <option value="out" <?= (($fields['status'] ?? '') == 'out') ? 'selected' : '' ?>>Hết hàng</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted mb-1">Khoảng doanh thu</label>
                                <div class="input-group input-group-sm">
                                    <input type="number" name="min_price" class="form-control rounded-start-3" placeholder="Min" value="<?= $fields['min_price'] ?? '' ?>">
                                    <input type="number" name="max_price" class="form-control rounded-end-3" placeholder="Max" value="<?= $fields['max_price'] ?? '' ?>">
                                </div>
                            </div>
                            <div class="col-md-2 d-flex gap-2">
                                <button type="submit" class="btn btn-primary btn-sm rounded-3 flex-fill fw-bold">
                                    <i class="fas fa-filter me-1"></i> Lọc
                                </button>
                                <?php 
                                    $hasFilter = false;
                                    foreach(['cate_id', 'status', 'min_price', 'max_price'] as $k) {
                                        if(!empty($fields[$k])) { $hasFilter = true; break; }
                                    }
                                    if($hasFilter): 
                                ?>
                                    <a href="admin/report?tab=product" class="btn btn-outline-secondary btn-sm rounded-3 fw-bold btn-clear-filter" title="Xóa lọc">
                                        <i class="fas fa-times"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php elseif ($tab == 'user'): ?>
                        <div class="row g-3 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted mb-1">Loại người dùng</label>
                                <select class="form-select form-select-sm rounded-3" name="user_type">
                                    <option value="">Tất cả</option>
                                    <option value="new" <?= (($fields['user_type'] ?? '') == 'new') ? 'selected' : '' ?>>Người dùng mới</option>
                                    <option value="loyal" <?= (($fields['user_type'] ?? '') == 'loyal') ? 'selected' : '' ?>>Người dùng thân thiết</option>
                                    <option value="inactive" <?= (($fields['user_type'] ?? '') == 'inactive') ? 'selected' : '' ?>>Không hoạt động</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted mb-1">Trạng thái</label>
                                <select class="form-select form-select-sm rounded-3" name="status">
                                    <option value="">Tất cả</option>
                                    <option value="0" <?= (($fields['status'] ?? '') === '0') ? 'selected' : '' ?>>Đang hoạt động</option>
                                    <option value="1" <?= (($fields['status'] ?? '') === '1') ? 'selected' : '' ?>>Bị khóa</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted mb-1">Tổng chi tiêu (Min - Max)</label>
                                <div class="input-group input-group-sm">
                                    <input type="number" name="min_spent" class="form-control rounded-start-3" placeholder="Min" value="<?= $fields['min_spent'] ?? '' ?>">
                                    <input type="number" name="max_spent" class="form-control rounded-end-3" placeholder="Max" value="<?= $fields['max_spent'] ?? '' ?>">
                                </div>
                            </div>
                            <div class="col-md-2 d-flex gap-2">
                                <button type="submit" class="btn btn-primary btn-sm rounded-3 flex-fill fw-bold">
                                    <i class="fas fa-filter me-1"></i> Lọc
                                </button>
                                <?php 
                                    $hasFilter = false;
                                    foreach(['user_type', 'status', 'min_spent', 'max_spent'] as $k) {
                                        if(!empty($fields[$k]) || (isset($fields[$k]) && $fields[$k] === '0')) { $hasFilter = true; break; }
                                    }
                                    if($hasFilter): 
                                ?>
                                    <a href="admin/report?tab=user" class="btn btn-outline-secondary btn-sm rounded-3 fw-bold btn-clear-filter" title="Xóa lọc">
                                        <i class="fas fa-times"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Analytics Content -->
        <div class="row g-4 dash-animate dash-animate-delay-3">
            <div class="col-xl-12">
                
                <?php if ($tab == 'revenue'): ?>
                    <!-- REVENUE TAB -->
                    <div class="dash-chart-card border-0 shadow-sm rounded-4">
                        <div class="dash-chart-header border-bottom p-3 px-4 d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-3">
                                <h5 class="mb-0 fw-bold">Thống kê doanh thu</h5>
                                <span class="badge bg-light text-dark border px-3 small"><?= $totalRows ?> bản ghi</span>
                            </div>
                        </div>
                        <div class="dash-chart-body p-0">
                            <div class="table-responsive">
                                <table id="revenue-table" class="table table-hover align-middle mb-0 custom-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Mốc thời gian</th>
                                            <th class="text-center">Số đơn</th>
                                            <th class="text-end">Doanh thu (Gross)</th>
                                            <th class="text-end">Giảm giá</th>
                                            <th class="text-end">Hoàn trả</th>
                                            <th class="text-end fw-bold text-primary">Doanh thu thuần</th>
                                            <th class="text-end pe-4 fw-bold text-success">Lợi nhuận</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($revenueData)): ?>
                                            <?php foreach($revenueData as $row): ?>
                                                <tr>
                                                    <td class="ps-4"><span class="fw-bold text-dark"><?= $row['report_date'] ?></span></td>
                                                    <td class="text-center"><span class="badge bg-light text-dark rounded-pill px-3 border"><?= number_format($row['total_orders']) ?></span></td>
                                                    <td class="text-end text-muted"><?= Format::formatCurrency($row['gross_revenue']) ?></td>
                                                    <td class="text-end text-danger small"><?= Format::formatCurrency($row['total_discount']) ?></td>
                                                    <td class="text-end text-warning small"><?= Format::formatCurrency($row['refund_amount']) ?></td>
                                                    <td class="text-end fw-bold text-primary"><?= Format::formatCurrency($row['net_revenue']) ?></td>
                                                    <td class="text-end pe-4 fw-bold text-success"><?= Format::formatCurrency($row['total_profit']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            <tr class="fw-bold" style="border-top: 2px solid #dee2e6; background: #f8f9fa;">
                                                <td class="ps-4 text-uppercase small text-muted">Tổng cộng</td>
                                                <td class="text-center"><?= number_format($grandTotals['total_orders']) ?></td>
                                                <td class="text-end text-muted"><?= Format::formatCurrency($grandTotals['gross_revenue']) ?></td>
                                                <td class="text-end text-danger"><?= Format::formatCurrency($grandTotals['total_discount']) ?></td>
                                                <td class="text-end text-warning"><?= Format::formatCurrency($grandTotals['refund_amount']) ?></td>
                                                <td class="text-end text-primary"><?= Format::formatCurrency($grandTotals['net_revenue']) ?></td>
                                                <td class="text-end pe-4 text-success"><?= Format::formatCurrency($grandTotals['total_profit']) ?></td>
                                            </tr>
                                        <?php else: ?>
                                            <tr><td colspan="7" class="text-center py-5"><h6 class="text-muted">Không có dữ liệu</h6></td></tr>
                                        <?php endif; ?>
                                 <?php elseif ($tab == 'product'): ?>
                    <!-- PRODUCT TAB -->
                    <div class="row g-4 mb-4">
                        <?php 
                            $isCateFiltered = !empty($fields['cate_id']);
                            $topCount = count($top5Products);
                        ?>
                        
                        <?php if ($topCount > 0): ?>
                        <div class="<?= $isCateFiltered ? 'col-md-12' : 'col-md-6' ?>">
                            <div class="card border-0 shadow-sm rounded-4 h-100 dash-animate dash-animate-delay-3">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-soft-primary p-2 rounded-3 me-3">
                                            <i class="fas fa-chart-bar text-primary"></i>
                                        </div>
                                        <h6 class="fw-bold mb-0">Top <?= $topCount ?> sản phẩm bán chạy nhất</h6>
                                    </div>
                                    <div id="chart-product-bar"></div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if (!$isCateFiltered): ?>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm rounded-4 h-100 dash-animate dash-animate-delay-3">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-soft-success p-2 rounded-3 me-3">
                                            <i class="fas fa-chart-pie text-success"></i>
                                        </div>
                                        <h6 class="fw-bold mb-0">Doanh thu theo danh mục</h6>
                                    </div>
                                    <div id="chart-product-pie"></div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if ($topCount == 0): ?>
                        <div class="col-12">
                            <div class="card border-0 shadow-sm rounded-4 py-5 text-center dash-animate dash-animate-delay-3">
                                <h6 class="text-muted mb-0">Không có dữ liệu biểu đồ cho bộ lọc này</h6>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4 dash-animate dash-animate-delay-4">
                        <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-list text-primary me-2"></i>
                                <h5 class="mb-0 fw-bold">Dữ liệu chi tiết</h5>
                            </div>
                            <span class="badge bg-light text-dark border px-3 py-2 small">
                                <i class="fas fa-box me-1"></i> <?= number_format($totalRows) ?> sản phẩm
                            </span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 custom-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Ảnh</th>
                                            <th>Tên SP</th>
                                            <th class="text-center">Đã bán</th>
                                            <th class="text-end">Doanh thu</th>
                                            <th class="text-center">Tồn kho</th>
                                            <th class="text-end pe-4">Lợi nhuận</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!empty($productAnalytics)): ?>
                                            <?php foreach($productAnalytics as $p): ?>
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="rounded-3 shadow-sm border overflow-hidden" style="width:50px; height:50px;">
                                                        <img src="<?= $p['thumb'] ?>" class="w-100 h-100" style="object-fit:cover;">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-dark"><?= $p['title'] ?></div>
                                                    <small class="text-muted smaller"><i class="fas fa-eye me-1"></i><?= number_format($p['view']) ?> lượt xem</small>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-soft-primary text-primary rounded-pill px-3"><?= number_format($p['total_sold']) ?></span>
                                                </td>
                                                <td class="text-end fw-bold text-dark"><?= Format::formatCurrency($p['gross_revenue']) ?></td>
                                                <td class="text-center">
                                                    <span class="badge bg-<?= ($p['stock'] < 10) ? 'danger' : 'light text-dark' ?> rounded-pill px-3 border">
                                                        <?= number_format($p['stock']) ?>
                                                    </span>
                                                </td>
                                                <td class="text-end pe-4 fw-bold text-success"><?= Format::formatCurrency($p['estimated_profit']) ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr><td colspan="6" class="text-center py-5">Không có dữ liệu phù hợp</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php elseif ($tab == 'user'): ?>
                    <!-- USER ANALYTICS TAB -->
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="card border-0 shadow-sm rounded-4 dash-animate dash-animate-delay-4">
                                <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-list text-primary me-2"></i>
                                        <h5 class="mb-0 fw-bold">Dữ liệu người dùng</h5>
                                    </div>
                                    <span class="badge bg-light text-dark border px-3 py-2 small">
                                        <i class="fas fa-user-friends me-1"></i> <?= number_format($totalRows) ?> người dùng
                                    </span>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0 custom-table">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="ps-4">Khách hàng</th>
                                                    <th class="text-center">Số đơn</th>
                                                    <th class="text-end">Tổng chi tiêu</th>
                                                    <th class="text-center">Lần mua cuối</th>
                                                    <th class="text-center pe-4">Trạng thái</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($userAnalytics as $u): 
                                                    $isBlocked = $u['isBlock'] == 1;
                                                ?>
                                                <tr>
                                                    <td class="ps-4">
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-sm bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width:35px; height:35px;">
                                                                <?php if(!empty($u['avatar'])): ?>
                                                                    <img src="<?= $u['avatar'] ?>" class="rounded-circle w-100 h-100" style="object-fit:cover;">
                                                                <?php else: ?>
                                                                    <i class="fas fa-user text-muted"></i>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div>
                                                                <div class="fw-bold text-dark small"><?= $u['fullname'] ?></div>
                                                                <small class="text-muted smaller"><?= $u['email'] ?></small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center"><span class="badge bg-light text-dark rounded-pill border px-3"><?= number_format($u['total_orders']) ?></span></td>
                                                    <td class="text-end fw-bold text-primary small"><?= Format::formatCurrency($u['total_spent']) ?></td>
                                                    <td class="text-center small text-muted"><?= $u['last_purchase'] ? date('d/m/Y', strtotime($u['last_purchase'])) : '-' ?></td>
                                                    <td class="text-center pe-4">
                                                        <?php if($isBlocked): ?>
                                                            <span class="badge bg-soft-danger text-danger rounded-pill px-3">Bị khóa</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-soft-success text-success rounded-pill px-3">Hoạt động</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <nav class="mt-4 dash-animate dash-animate-delay-4">
            <ul class="pagination justify-content-center">
                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link rounded-start-3" href="<?= getPaginationUrl($page - 1, $fields) ?>">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
                <?php for($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i == 1 || $i == $totalPages || ($i >= $page - 2 && $i <= $page + 2)): ?>
                        <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                            <a class="page-link" href="<?= getPaginationUrl($i, $fields) ?>"><?= $i ?></a>
                        </li>
                    <?php elseif ($i == $page - 3 || $i == $page + 3): ?>
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                    <?php endif; ?>
                <?php endfor; ?>
                <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                    <a class="page-link rounded-end-3" href="<?= getPaginationUrl($page + 1, $fields) ?>">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<style>
@import url('https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&display=swap');

.dashboard-container {
    font-family: 'Be Vietnam Pro', sans-serif !important;
    color: #1e293b;
}

.custom-table th {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.7rem;
    letter-spacing: 0.5px;
    padding: 1.2rem 0.5rem !important;
}
.custom-table td { padding: 1rem 0.5rem; font-size: 0.85rem; }
.btn-clear-filter:hover {
    background-color: #ef4444 !important;
    border-color: #ef4444 !important;
    color: white !important;
}
#date_range { cursor: pointer; background-color: #fff !important; }

/* Soft background colors for badges/icons */
.bg-soft-primary { background-color: rgba(93, 63, 211, 0.1) !important; }
.bg-soft-success { background-color: rgba(34, 197, 94, 0.1) !important; }
.bg-soft-info { background-color: rgba(6, 182, 212, 0.1) !important; }
.bg-soft-warning { background-color: rgba(245, 158, 11, 0.1) !important; }
.bg-soft-secondary { background-color: rgba(108, 117, 125, 0.1) !important; }

.smaller { font-size: 0.75rem !important; }

/* Unified Premium Pagination */
.pagination {
    gap: 6px;
}
.pagination .page-link {
    border: 1px solid #e2e8f0;
    border-radius: 10px !important;
    min-width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    background: #fff;
    color: #64748b;
    padding: 0 12px;
}
.pagination .page-item.active .page-link {
    background-color: #5D3FD3 !important;
    border-color: #5D3FD3 !important;
    color: #fff !important;
    box-shadow: 0 4px 12px rgba(93, 63, 211, 0.25);
}
.pagination .page-item.disabled .page-link {
    background: #f8fafc;
    color: #cbd5e1;
    border-color: #f1f5f9;
}
.pagination .page-link:hover:not(.disabled) {
    background-color: #f5f3ff;
    color: #5D3FD3;
    border-color: #5D3FD3;
    transform: translateY(-2px);
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
}

/* Flatpickr Custom Theme */
.flatpickr-day.selected, .flatpickr-day.startRange, .flatpickr-day.endRange, 
.flatpickr-day.selected.inRange, .flatpickr-day.startRange.inRange, 
.flatpickr-day.endRange.inRange, .flatpickr-day.selected:focus, 
.flatpickr-day.startRange:focus, .flatpickr-day.endRange:focus, 
.flatpickr-day.selected:hover, .flatpickr-day.startRange:hover, 
.flatpickr-day.endRange:hover, .flatpickr-day.selected.prevMonthDay, 
.flatpickr-day.startRange.prevMonthDay, .flatpickr-day.endRange.prevMonthDay, 
.flatpickr-day.selected.nextMonthDay, .flatpickr-day.startRange.nextMonthDay, 
.flatpickr-day.endRange.nextMonthDay {
    background: #5D3FD3 !important;
    border-color: #5D3FD3 !important;
}
.flatpickr-day.inRange {
    background: rgba(93, 63, 211, 0.15) !important;
    box-shadow: -5px 0 0 rgba(93, 63, 211, 0.15), 5px 0 0 rgba(93, 63, 211, 0.15) !important;
}
.flatpickr-day.inRange, .flatpickr-day.prevMonthDay.inRange, 
.flatpickr-day.nextMonthDay.inRange, .flatpickr-day.today.inRange, 
.flatpickr-day.onTransitionEnd.inRange {
    border-color: transparent !important;
    color: #5D3FD3 !important;
}
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/vn.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
<script src="https://cdn.sheetjs.com/xlsx-0.20.1/package/dist/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>


document.addEventListener("DOMContentLoaded", function() {
    const currentGroupBy = "<?= $groupBy ?>";
    const currentTab = "<?= $tab ?>";
    let fpStart, fpEnd;

    // Khởi tạo biểu đồ cho Tab Sản phẩm
    if (currentTab === 'product') {
        const prodData = <?= json_encode($top5Products) ?>;
        const cateData = <?= json_encode($revenueByCategory) ?>;

        if (prodData.length > 0) {
            new ApexCharts(document.querySelector("#chart-product-bar"), {
                series: [{ name: 'Đã bán', data: prodData.map(p => p.total_sold) }],
                chart: { type: 'bar', height: 350, toolbar: {show:false}, fontFamily: 'Inter' },
                plotOptions: { 
                    bar: { 
                        borderRadius: 6, 
                        horizontal: true, 
                        barHeight: '65%', 
                        distributed: true 
                    } 
                },
                colors: ['#5D3FD3', '#22c55e', '#f59e0b', '#3b82f6', '#ef4444'],
                dataLabels: { 
                    enabled: false
                },
                legend: { show: false },
                xaxis: { 
                    categories: prodData.map(p => p.title),
                    labels: { style: { fontWeight: 600 } }
                },
                yaxis: {
                    labels: {
                        show: true,
                        maxWidth: 200,
                        align: 'left',
                        style: { 
                            fontWeight: 500,
                            fontSize: '11px'
                        },
                        formatter: function(val) {
                            return val.length > 28 ? val.substring(0, 25) + '...' : val;
                        }
                    }
                },
                tooltip: {
                    shared: false,
                    intersect: true,
                    y: {
                        formatter: function(val) {
                            return val + ' SP';
                        }
                    },
                    custom: function({series, seriesIndex, dataPointIndex, w}) {
                        const title = w.globals.labels[dataPointIndex];
                        const val = series[seriesIndex][dataPointIndex];
                        return '<div class="p-2 shadow-sm" style="background:#fff; border-radius:8px; border:1px solid #e2e8f0;">' +
                               '<div class="fw-bold mb-1" style="font-size:12px; color:#1a2332; max-width:250px; white-space:normal;">' + title + '</div>' +
                               '<div class="text-primary fw-bold" style="font-size:13px;">Đã bán: ' + val + ' sản phẩm</div>' +
                               '</div>';
                    }
                }
            }).render();
        }

        if (cateData.length > 0) {
            new ApexCharts(document.querySelector("#chart-product-pie"), {
                series: cateData.map(c => parseFloat(c.revenue)),
                labels: cateData.map(c => c.category_name),
                chart: { type: 'donut', height: 350, fontFamily: 'Inter' },
                colors: ['#5D3FD3', '#22c55e', '#f59e0b', '#3b82f6', '#ef4444', '#8b5cf6', '#ec4899'],
                legend: { position: 'bottom', fontSize: '12px' },
                dataLabels: { enabled: false },
                tooltip: { y: { formatter: (v) => new Intl.NumberFormat('vi-VN').format(v) + ' đ' } }
            }).render();
        }
    }



    function initPickers(mode) {
        // Hủy các đối tượng cũ để tránh xung đột
        if (fpStart && typeof fpStart.destroy === 'function') fpStart.destroy();
        if (fpEnd && typeof fpEnd.destroy === 'function') fpEnd.destroy();

        const baseConfig = { locale: "vn", maxDate: "today", allowInput: false };

        const startEl = document.getElementById('start_date');
        startEl.type = 'text'; // Đảm bảo kiểu dữ liệu là 'text' để thư viện flatpickr hoạt động chính xác

        if (mode === 'day') {
            document.getElementById('label-start').textContent = 'Từ ngày';
            document.getElementById('label-end').textContent   = 'Đến ngày';
            document.getElementById('wrap-end').style.display  = '';
            fpStart = flatpickr("#start_date", { 
                ...baseConfig, 
                dateFormat: "Y-m-d", 
                altInput: true, 
                altFormat: "d/m/Y",
                placeholder: "Tất cả"
            });
            fpEnd = flatpickr("#end_date", { 
                ...baseConfig, 
                dateFormat: "Y-m-d", 
                altInput: true, 
                altFormat: "d/m/Y"
            });
        } else if (mode === 'month') {
            document.getElementById('label-start').textContent = 'Tháng';
            document.getElementById('wrap-end').style.display  = 'none';
            
            const monthCfg = { 
                ...baseConfig, 
                dateFormat: "Y-m-d", 
                altInput: true, 
                altFormat: "m/Y",
                plugins: [new monthSelectPlugin({ shorthand: true, dateFormat: "Y-m-d", altFormat: "m/Y" })] 
            };
            fpStart = flatpickr("#start_date", monthCfg);
        } else if (mode === 'year') {
            document.getElementById('label-start').textContent = 'Năm';
            document.getElementById('wrap-end').style.display  = 'none';
            
            // Đối với năm, chúng ta có thể sử dụng phương pháp đơn giản hơn
            // Sử dụng input kiểu số giúp giao diện gọn gàng hơn
            startEl.type = 'number';
            startEl.min  = '2020';
            startEl.max  = new Date().getFullYear();
            startEl.classList.add('form-control-sm');
            
            if (startEl.value && startEl.value.includes('-')) {
                startEl.value = startEl.value.split('-')[0];
            }
        }
    }

    // Khởi tạo lại khi thay đổi kiểu gộp (ngày/tháng/năm)
    const groupByEl = document.getElementById('group_by');
    if (groupByEl) {
        groupByEl.addEventListener('change', function() {
            initPickers(this.value);
        });
    }

    // Khởi tạo khi tải trang CHỈ KHI các phần tử tồn tại (Tab Doanh thu)
    if (document.getElementById('start_date')) {
        if (currentGroupBy === 'year') {
            initPickers('year');
        } else if (currentGroupBy === 'month') {
            initPickers('month');
        } else {
            initPickers('day');
        }
    }


    const storeName = "<?= isset($storeName) ? $storeName : 'BLOOM CHIC' ?>";
    const reportTitle = "BÁO CÁO DOANH THU";
    const startDateStr = "<?= date('d/m/Y', strtotime($startDate)) ?>";
    const endDateStr = "<?= date('d/m/Y', strtotime($endDate)) ?>";
    const dateRange = startDateStr === endDateStr ? `Thời gian: ${startDateStr}` : `Thời gian: ${startDateStr} - ${endDateStr}`;
    
    let timeSuffix = "";
    if (currentTab === 'revenue') {
        if (currentGroupBy === 'year') {
            timeSuffix = `Nam_${startDateStr.split('/')[2]}`;
        } else if (currentGroupBy === 'month') {
            const parts = startDateStr.split('/');
            timeSuffix = `Thang_${parts[1]}_${parts[2]}`;
        } else {
            timeSuffix = `${startDateStr.replace(/\//g, '.')}_den_${endDateStr.replace(/\//g, '.')}`;
        }
    } else {
        // Đối với tab Sản phẩm và Người dùng, chỉ sử dụng ngày xuất file hiện tại
        timeSuffix = new Date().toLocaleDateString('vi-VN').replace(/\//g, '.');
    }
    
    const tableData = <?= json_encode(array_merge(
        array_map(function($r) {
            return [
                $r['report_date'],
                (int)$r['total_orders'],
                (float)$r['gross_revenue'],
                (float)$r['total_discount'],
                (float)$r['refund_amount'],
                (float)$r['net_revenue'],
                (float)$r['total_profit']
            ];
        }, $fullRevenueData ?? []),
        !empty($fullRevenueData) ? [
            [
                "TỔNG CỘNG",
                array_sum(array_column($fullRevenueData, 'total_orders')),
                array_sum(array_column($fullRevenueData, 'gross_revenue')),
                array_sum(array_column($fullRevenueData, 'total_discount')),
                array_sum(array_column($fullRevenueData, 'refund_amount')),
                array_sum(array_column($fullRevenueData, 'net_revenue')),
                array_sum(array_column($fullRevenueData, 'total_profit'))
            ]
        ] : []
    )) ?>;

    const tableDataProduct = <?= json_encode(array_map(function($p) {
        return [
            $p['title'],
            (int)$p['total_sold'],
            (float)$p['gross_revenue'],
            (int)$p['stock'],
            (float)$p['estimated_profit']
        ];
    }, $exportProductData ?? []), JSON_INVALID_UTF8_SUBSTITUTE) ?: '[]' ?>;

    const tableDataUser = <?= json_encode(array_map(function($u) {
        return [
            $u['fullname'],
            (int)$u['total_orders'],
            (float)$u['total_spent'],
            $u['last_purchase'] ? date('d/m/Y', strtotime($u['last_purchase'])) : '-',
            $u['isBlock'] == 1 ? 'Bị khóa' : 'Hoạt động'
        ];
    }, $exportUserData ?? []), JSON_INVALID_UTF8_SUBSTITUTE) ?: '[]' ?>;

    document.getElementById('btn-export-excel').addEventListener('click', function() {
        let wsHeaders = [];
        let exportData = [];
        let fileName = "";
        let colWidths = [];

        if (currentTab === 'product') {
            wsHeaders = ["Tên sản phẩm", "Đã bán", "Doanh thu", "Tồn kho", "Lợi nhuận"];
            exportData = tableDataProduct;
            fileName = `Bao_cao_san_pham_${timeSuffix}.xlsx`;
            colWidths = [{wch:40}, {wch:10}, {wch:20}, {wch:10}, {wch:20}];
        } else if (currentTab === 'user') {
            wsHeaders = ["Khách hàng", "Số đơn", "Tổng chi tiêu", "Lần mua cuối", "Trạng thái"];
            exportData = tableDataUser;
            fileName = `Bao_cao_nguoi_dung_${timeSuffix}.xlsx`;
            colWidths = [{wch:30}, {wch:10}, {wch:20}, {wch:20}, {wch:15}];
        } else {
            wsHeaders = ["Mốc thời gian", "Số đơn", "Doanh thu Gross", "Giảm giá", "Hoàn trả", "Doanh thu thuần", "Lợi nhuận"];
            exportData = tableData;
            fileName = `Bao_cao_doanh_thu_${timeSuffix}.xlsx`;
            colWidths = [{wch:15}, {wch:10}, {wch:20}, {wch:15}, {wch:15}, {wch:20}, {wch:20}];
        }

        const wsData = [
            [storeName], 
            [currentTab === 'product' ? 'BÁO CÁO THỐNG KÊ SẢN PHẨM' : (currentTab === 'user' ? 'BÁO CÁO THỐNG KÊ NGƯỜI DÙNG' : 'BÁO CÁO DOANH THU')], 
            [dateRange], 
            [], 
            wsHeaders
        ];
        wsData.push(...exportData);

        const ws = XLSX.utils.aoa_to_sheet(wsData);
        const colCount = wsHeaders.length;
        ws["!merges"] = [
            {s:{r:0,c:0}, e:{r:0,c:colCount-1}}, 
            {s:{r:1,c:0}, e:{r:1,c:colCount-1}}, 
            {s:{r:2,c:0}, e:{r:2,c:colCount-1}}
        ];
        ws["!cols"] = colWidths;

        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, "Dữ liệu chi tiết");
        XLSX.writeFile(wb, fileName);
    });


    document.getElementById('btn-export-pdf').addEventListener('click', function() {
        const pdfContainer = document.createElement('div');
        pdfContainer.style.padding = '30px'; pdfContainer.style.fontFamily = "sans-serif";
        const fmt = (v) => new Intl.NumberFormat('vi-VN').format(v) + ' đ';
        const num = (v) => new Intl.NumberFormat('vi-VN').format(v);

        let titleText = currentTab === 'product' ? 'BÁO CÁO THỐNG KÊ SẢN PHẨM' : (currentTab === 'user' ? 'BÁO CÁO THỐNG KÊ NGƯỜI DÙNG' : 'BÁO CÁO DOANH THU');
        let headers = [];
        let rowsHtml = '';

        if (currentTab === 'product') {
            headers = ["Tên sản phẩm", "Đã bán", "Doanh thu", "Tồn kho", "Lợi nhuận"];
            tableDataProduct.forEach(row => {
                rowsHtml += `
                    <tr>
                        <td style="padding:10px; border:1px solid #000; text-align:left; font-size:9px;">${row[0]}</td>
                        <td style="padding:10px; border:1px solid #000; text-align:center;">${num(row[1])}</td>
                        <td style="padding:10px; border:1px solid #000; text-align:right;">${fmt(row[2])}</td>
                        <td style="padding:10px; border:1px solid #000; text-align:center;">${num(row[3])}</td>
                        <td style="padding:10px; border:1px solid #000; text-align:right; font-weight:bold; color:green;">${fmt(row[4])}</td>
                    </tr>`;
            });
        } else if (currentTab === 'user') {
            headers = ["Khách hàng", "Số đơn", "Tổng chi tiêu", "Lần mua cuối", "Trạng thái"];
            tableDataUser.forEach(row => {
                rowsHtml += `
                    <tr>
                        <td style="padding:10px; border:1px solid #000; text-align:left;">${row[0]}</td>
                        <td style="padding:10px; border:1px solid #000; text-align:center;">${num(row[1])}</td>
                        <td style="padding:10px; border:1px solid #000; text-align:right;">${fmt(row[2])}</td>
                        <td style="padding:10px; border:1px solid #000; text-align:center;">${row[3]}</td>
                        <td style="padding:10px; border:1px solid #000; text-align:center;">${row[4]}</td>
                    </tr>`;
            });
        } else {
            headers = ["Mốc thời gian", "Số đơn", "Doanh thu Gross", "Giảm giá", "Hoàn trả", "Doanh thu thuần", "Lợi nhuận"];
            tableData.forEach((row, idx) => {
                const isTotal = idx === tableData.length - 1;
                const rowBg = isTotal ? '#f2f2f2' : '#fff';
                const fontWeight = isTotal ? 'bold' : 'normal';
                rowsHtml += `
                    <tr style="background:${rowBg}; font-weight:${fontWeight};">
                        <td style="padding:10px; border:1px solid #000; text-align:left;">${row[0]}</td>
                        <td style="padding:10px; border:1px solid #000; text-align:center;">${row[1]}</td>
                        <td style="padding:10px; border:1px solid #000; text-align:right;">${fmt(row[2])}</td>
                        <td style="padding:10px; border:1px solid #000; text-align:right;">${fmt(row[3])}</td>
                        <td style="padding:10px; border:1px solid #000; text-align:right;">${fmt(row[4])}</td>
                        <td style="padding:10px; border:1px solid #000; text-align:right;">${fmt(row[5])}</td>
                        <td style="padding:10px; border:1px solid #000; text-align:right;">${fmt(row[6])}</td>
                    </tr>`;
            });
        }

        pdfContainer.innerHTML = `
            <div style="text-align:center; margin-bottom:25px;">
                <h2 style="margin:0; font-size:18px; color:#333;">${storeName}</h2>
                <h3 style="margin:10px 0; color:#000; font-size:22px;">${titleText}</h3>
                <p style="font-size:12px; color:#666;">${dateRange}</p>
            </div>
            <table style="width:100%; border-collapse:collapse; font-size:10px; border:1px solid #000;">
                <thead>
                    <tr style="background:#e9ecef; color:#000;">
                        ${headers.map(h => `<th style="padding:12px 8px; border:1px solid #000; text-align:center;">${h}</th>`).join('')}
                    </tr>
                </thead>
                <tbody>${rowsHtml}</tbody>
            </table>
            <div style="margin-top:30px; text-align:right; font-size:11px;">
                <p>Ngày xuất báo cáo: ${new Date().toLocaleDateString('vi-VN')} ${new Date().toLocaleTimeString('vi-VN')}</p>
                <p style="margin-top:40px; margin-right:50px; font-weight:bold;">Ký và ghi rõ họ tên</p>
            </div>
        `;

        html2pdf().set({ 
            margin: 10, 
            filename: `${currentTab === 'product' ? 'Bao_cao_san_pham' : (currentTab === 'user' ? 'Bao_cao_nguoi_dung' : 'Bao_cao_doanh_thu')}_${timeSuffix}.pdf`, 
            html2canvas: { scale: 2 }, 
            jsPDF: { format: 'a4', orientation: 'landscape' } 
        }).from(pdfContainer).save();
    });
});
</script>
