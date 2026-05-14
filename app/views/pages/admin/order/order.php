<?php
// CSS được tinh chỉnh để có khoảng cách tốt hơn và không xuống dòng cho các nút thao tác
?>
<style>
    /* Định dạng bảng cao cấp */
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
    
    /* Định dạng mã đơn hàng */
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

    /* Nút thao tác cố định */
    .btn-status-update {
        display: inline-flex !important;
        align-items: center;
        gap: 8px;
        background-color: transparent;
        color: #6366f1 !important;
        border: 1.5px solid #6366f1 !important;
        padding: 8px 16px !important;
        font-weight: 600;
        font-size: 13px;
        border-radius: 8px;
        text-decoration: none !important;
        white-space: nowrap !important;
        transition: all 0.2s ease;
        line-height: 1;
        width: auto !important; /* Bắt buộc chiều rộng tự động */
        min-width: max-content !important;
    }
    .btn-status-update:hover {
        background-color: #6366f1 !important;
        color: white !important;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
    }
    .btn-status-update i {
        font-size: 16px;
    }

    /* Các class hỗ trợ */
    .nowrap-cell {
        white-space: nowrap !important;
        width: 1%; /* Thu nhỏ để vừa với nội dung */
    }
    
    /* Đảm bảo DataTable không ép nhỏ các nút của chúng ta */
    #myDataTable_wrapper .dataTables_scrollBody {
        overflow: visible !important;
    }
</style>

<!-- Phần thân: Body -->
<div class="body d-flex py-3">
    <div class="container-xxl">
        <div class="page-header-premium">
            <div>
                <h1 class="page-title-premium">Danh sách hoá đơn</h1>
                <p class="page-subtitle-premium">Theo dõi, quản lý và xử lý thông tin các đơn hàng của khách hàng.</p>
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-0">
                        <table id="myDataTable" class="table table-hover align-middle mb-0 table-premium" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th style="width: 140px;">Mã đơn hàng</th>
                                    <th>Ngày tạo</th>
                                    <th>Khách hàng</th>
                                    <th>Thanh toán</th>
                                    <th>Tổng tiền</th>
                                    <th>Trạng thái</th>
                                    <th class="text-center">Hoá đơn</th>
                                    <th class="text-end" style="min-width: 180px;">Cập nhật trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                foreach ($dataOrder as $key => $dataOrderItem) {
                                    extract($dataOrderItem)
                                        ?>
                                    <tr>
                                        <td>
                                            <a href="admin/order-detail/<?= "$order_id-$order_code" ?>" class="order-code-link">
                                                #<?= $order_code ?>
                                            </a>
                                        </td>
                                        <td class="nowrap-cell" data-order="<?= strtotime($order_date) ?>"><?= Format::formatDate($order_date) ?></td>
                                        <td>
                                            <div class="text-dark"><?= $fullname ?></div>
                                        </td>
                                        <td>
                                            <span class="text-muted" style="font-size: 13px;">
                                                <i class="icofont-credit-card me-1"></i><?= $payment_method_name ?? 'Chưa cập nhật' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-dark"><?= Format::formatCurrency($total_money) ?></span>
                                        </td>
                                        <td>
                                            <?php
                                            $statusClass = 'bg-success';
                                            if ($order_status_id == 5) $statusClass = 'bg-danger';
                                            if ($order_status_id == 1) $statusClass = 'bg-warning text-dark';
                                            ?>
                                            <span class="badge <?= $statusClass ?> rounded-pill px-3 py-2" style="font-size: 11px;"><?= $order_status_name ?></span>
                                        </td>
                                        <td class="text-center nowrap-cell">
                                            <button type="button" class="btn btn-link text-dark p-1 me-2" title="In hoá đơn"
                                                onclick="printInvoice(<?= $order_id ?>)"><i
                                                    class="icofont-print fs-5"></i></button>
                                            <a class="btn btn-link text-dark p-1" title="Tải hoá đơn"
                                                href="admin/order/downloadInvoice/<?= $order_id ?>"><i
                                                    class="icofont-download fs-5"></i></a>
                                        </td>
                                        <td class="text-end nowrap-cell">
                                            <a class="btn-status-update" href="admin/order-detail/<?= "$order_id-$order_code" ?>">
                                                <i class="icofont-refresh"></i>
                                                <span>Cập nhật trạng thái</span>
                                            </a>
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