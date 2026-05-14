<?php
$toastMessage = Session::get('toastMessage');
$toastType = Session::get('toastType');
?>
<style>
    /* Premium Table Styling */
    .table-premium {
        background: white;
        border-radius: 12px;
        overflow: hidden;
    }
    .table-premium thead th {
        background: #f8f9fa !important;
        color: #495057 !important;
        font-weight: 700 !important;
        text-transform: uppercase;
        font-size: 11px !important;
        letter-spacing: 0.8px;
        padding: 16px 12px !important;
        border-bottom: 2px solid #edf2f9 !important;
        white-space: nowrap;
    }
    .table-premium tbody td {
        padding: 16px 12px !important;
        vertical-align: middle;
        font-size: 14px;
        color: #2b3445;
        border-bottom: 1px solid #f1f5f9;
    }
    
    /* Order Code Styling */
    .order-code-link {
        font-family: 'Monaco', 'Consolas', monospace;
        font-weight: 700;
        color: #6366f1 !important;
        text-decoration: none;
        background: rgba(99, 102, 241, 0.1);
        padding: 4px 10px;
        border-radius: 6px;
        transition: all 0.2s;
        font-size: 13px;
    }
    .order-code-link:hover {
        background: #6366f1;
        color: white !important;
    }

    /* Helper Classes */
    .nowrap-cell {
        white-space: nowrap !important;
        width: 1%;
    }
    
    /* Ensure DataTable doesn't squeeze our buttons */
    #myDataTable_wrapper .dataTables_scrollBody {
        overflow: visible !important;
    }
</style>

<!-- Body: Body -->
<div class="body d-flex py-3">
    <div class="container-xxl">
        <div class="page-header-premium">
            <div>
                <h1 class="page-title-premium">Quản lý Yêu Cầu Rút Tiền</h1>
                <p class="page-subtitle-premium">Theo dõi, quản lý và xử lý yêu cầu rút tiền từ ví của khách hàng.</p>
            </div>
        </div>
        
        <div class="row g-3 mb-3">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="myDataTable" class="table table-hover align-middle mb-0 table-premium" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th style="width: 100px;">Mã YC</th>
                                        <th>Khách Hàng</th>
                                        <th>Số Tiền</th>
                                        <th>Thông Tin Ngân Hàng</th>
                                        <th>Thời Gian</th>
                                        <th>Trạng Thái</th>
                                        <th class="text-center nowrap-cell">Hành Động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($requests)): ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-5 text-muted">Không có yêu cầu rút tiền nào.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($requests as $req): ?>
                                            <tr>
                                                <td>
                                                    <span class="order-code-link">
                                                        #WR<?= $req['id'] ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($req['fullname']) ?></div>
                                                    <small class="text-muted"><i class="icofont-envelope me-1"></i><?= htmlspecialchars($req['email']) ?></small>
                                                </td>
                                                <td>
                                                    <span class="text-danger fw-bold fs-6"><?= number_format($req['amount'], 0, ',', '.') ?> đ</span>
                                                </td>
                                                <td>
                                                    <div class="text-wrap text-muted" style="max-width: 250px; font-size: 13.5px; line-height: 1.5;">
                                                        <?= nl2br(htmlspecialchars($req['bank_info'])) ?>
                                                    </div>
                                                </td>
                                                <td class="nowrap-cell" data-order="<?= strtotime($req['created_at']) ?>">
                                                    <span class="text-dark fw-medium"><?= date('d/m/Y', strtotime($req['created_at'])) ?></span><br>
                                                    <small class="text-muted"><?= date('H:i', strtotime($req['created_at'])) ?></small>
                                                </td>
                                                <td>
                                                    <?php if ($req['status'] == 'pending'): ?>
                                                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2" style="font-size: 12px; font-weight: 600;">Chờ xử lý</span>
                                                    <?php elseif ($req['status'] == 'approved'): ?>
                                                        <span class="badge bg-success rounded-pill px-3 py-2" style="font-size: 12px; font-weight: 600;">Đã duyệt</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger rounded-pill px-3 py-2" style="font-size: 12px; font-weight: 600;">Từ chối</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center nowrap-cell">
                                                    <?php if ($req['status'] == 'pending'): ?>
                                                        <a href="<?= _WEB_ROOT ?>/admin/withdraw/approve/<?= $req['id'] ?>" class="btn btn-success rounded-3 px-3 py-2 me-1 shadow-sm" onclick="return confirm('Bạn có chắc chắn đã chuyển khoản thành công cho user này chưa?');" title="Duyệt yêu cầu">
                                                            <i class="icofont-check fs-6 me-1"></i> Duyệt
                                                        </a>
                                                        <a href="<?= _WEB_ROOT ?>/admin/withdraw/reject/<?= $req['id'] ?>" class="btn btn-outline-danger rounded-3 px-3 py-2" onclick="return confirm('Bạn có chắc chắn muốn từ chối yêu cầu này (Tiền sẽ được hoàn lại vào Ví user)?');" title="Từ chối yêu cầu">
                                                            <i class="icofont-close fs-6"></i>
                                                        </a>
                                                    <?php else: ?>
                                                        <span class="text-muted fw-medium"><i class="icofont-check-circled text-success me-1 fs-5 align-middle"></i>Đã xử lý</span>
                                                    <?php endif; ?>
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
        </div>
    </div>
</div>
