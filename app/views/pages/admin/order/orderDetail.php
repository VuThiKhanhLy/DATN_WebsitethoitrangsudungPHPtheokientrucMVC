<style>
    /* ============================================================
       ORDER DETAIL - Premium Modern Styling
       ============================================================ */

    :root {
        --primary-color: #5D3FD3;
        --primary-hover: #4b2cb5;
        --border-color: #e2e8f0;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --bg-light: #f8fafc;
        --bg-white: #ffffff;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --radius: 16px;
    }

    .order-detail-wrapper {
        padding: 2rem 0;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2.5rem;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .header-info {
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }

    .page-title-group h1 {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-main);
        margin: 0;
        letter-spacing: -0.02em;
    }

    .btn-back-premium {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        color: var(--text-main);
        transition: all 0.3s;
        text-decoration: none;
    }

    .btn-back-premium:hover {
        background: var(--bg-light);
        border-color: #cbd5e1;
        transform: translateX(-3px);
        color: var(--text-main);
    }

    /* Order Metric Cards */
    .metric-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .metric-card-premium {
        background: var(--bg-white);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1.25rem;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
    }

    .metric-card-premium:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
        border-color: var(--primary-color);
    }

    .metric-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .icon-date {
        background: #eff6ff;
        color: #3b82f6;
    }

    .icon-user {
        background: #fef2f2;
        color: #ef4444;
    }

    .icon-location {
        background: #fffbeb;
        color: #f59e0b;
    }

    .icon-phone {
        background: #ecfdf5;
        color: #10b981;
    }

    .metric-info h6 {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        margin-bottom: 0.25rem;
        letter-spacing: 0.05em;
    }

    .metric-info span {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-main);
        display: block;
        word-break: break-word;
    }

    .premium-card {
        background: var(--bg-white);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }

    .card-header-premium {
        padding: 1.5rem 1.75rem 0.5rem;
        border-bottom: none;
        background: transparent;
    }

    .card-title-premium {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--text-main);
        margin: 0;
    }

    .card-body-premium {
        padding: 1.5rem 1.75rem 1.75rem;
    }

    /* Order Table Items */
    .table-order-items th {
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--text-muted);
        letter-spacing: 0.05em;
        border-bottom: 1px solid var(--border-color);
        padding: 1rem;
    }

    .table-order-items td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        color: var(--text-main);
    }

    .table-order-items tbody tr:last-child td {
        border-bottom: none;
    }

    .item-thumbnail {
        width: 60px;
        height: 60px;
        border-radius: 10px;
        object-fit: contain;
        background: var(--bg-light);
        border: 1px solid var(--border-color);
    }

    .item-title {
        font-weight: 600;
        font-size: 0.95rem;
        margin-bottom: 0.25rem;
        color: var(--text-main);
    }

    .item-attributes {
        font-size: 0.8rem;
        color: var(--primary-color);
        background: rgba(93, 63, 211, 0.08);
        padding: 0.2rem 0.5rem;
        border-radius: 6px;
        display: inline-block;
        font-weight: 600;
    }

    /* Checkout Totals */
    .order-totals-box {
        background: var(--bg-light);
        border-radius: 12px;
        padding: 1.5rem;
        margin-top: 1rem;
    }

    .total-row {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 2rem;
        margin-bottom: 0.75rem;
    }

    .total-row:last-child {
        margin-bottom: 0;
        padding-top: 0.75rem;
        border-top: 1px dashed #cbd5e1;
    }

    .total-label {
        color: var(--text-muted);
        font-weight: 600;
        font-size: 0.9rem;
    }

    .total-value {
        font-weight: 600;
        color: var(--text-main);
        font-size: 1rem;
        min-width: 120px;
        text-align: right;
    }

    .total-payable .total-label {
        color: var(--text-main);
        font-size: 1rem;
    }

    .total-payable .total-value {
        color: var(--primary-color);
        font-size: 1.25rem;
        font-weight: 800;
    }

    /* Forms */
    .label-premium {
        display: block;
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--text-muted);
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .input-premium,
    .select-premium {
        width: 100%;
        padding: 0.75rem 1.25rem;
        font-size: 0.9375rem;
        background-color: var(--bg-light);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        color: var(--text-main);
        transition: all 0.3s;
    }

    .input-premium:focus,
    .select-premium:focus {
        background-color: var(--bg-white);
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 4px rgba(93, 63, 211, 0.1);
    }

    .input-premium[readonly] {
        background-color: #f1f5f9;
        color: var(--text-muted);
        cursor: not-allowed;
    }

    .btn-premium-save {
        background: var(--primary-color);
        color: white !important;
        border: none;
        padding: 0.75rem 1.75rem;
        border-radius: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s;
        width: 100%;
        justify-content: center;
        margin-top: 1.5rem;
    }

    .btn-premium-save:hover {
        background: var(--primary-hover);
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(93, 63, 211, 0.3);
    }

    .btn-disabled-status {
        width: 100%;
        padding: 0.75rem 1.75rem;
        border-radius: 12px;
        font-weight: 600;
        display: block;
        text-align: center;
        margin-top: 1.5rem;
        cursor: not-allowed;
        text-transform: none !important;
    }
</style>

<div class="order-detail-wrapper">
    <div class="container-xxl">
        <!-- Header -->
        <header class="page-header">
            <div class="header-info">
                <a href="admin/order" class="btn-back-premium">
                    <i class="icofont-arrow-left"></i>
                </a>
                <div class="page-title-group">
                    <h1>Chi tiết đơn hàng: #<?= $dataOrder[0]['order_code'] ?></h1>
                    <p class="text-muted small mt-1 mb-0">Quản lý và cập nhật trạng thái giao hàng</p>
                </div>
            </div>
        </header>

        <!-- Order Metric Cards -->
        <div class="metric-grid">
            <div class="metric-card-premium">
                <div class="metric-icon icon-date">
                    <i class="icofont-shopping-cart"></i>
                </div>
                <div class="metric-info">
                    <h6>Thời gian tạo</h6>
                    <span><?= Format::formatDate($dataOrder[0]['order_date']) ?></span>
                </div>
            </div>

            <div class="metric-card-premium">
                <div class="metric-icon icon-user">
                    <i class="icofont-user-alt-3"></i>
                </div>
                <div class="metric-info">
                    <h6>Khách hàng</h6>
                    <span><?= $dataOrder[0]['fullname'] ?></span>
                </div>
            </div>

            <div class="metric-card-premium">
                <div class="metric-icon icon-phone">
                    <i class="icofont-phone"></i>
                </div>
                <div class="metric-info">
                    <h6>Số điện thoại</h6>
                    <span><?= $dataOrder[0]['phone'] ?></span>
                </div>
            </div>

            <div class="metric-card-premium">
                <div class="metric-icon icon-location">
                    <i class="icofont-location-pin"></i>
                </div>
                <div class="metric-info">
                    <h6>Địa chỉ giao hàng</h6>
                    <span><?= $dataOrder[0]['address'] ?></span>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Column: Order Items Summary -->
            <div class="col-xl-8">
                <div class="premium-card h-100">
                    <div class="card-header-premium border-bottom"
                        style="border-color: var(--border-color) !important;">
                        <h2 class="card-title-premium">Tóm tắt sản phẩm</h2>
                    </div>
                    <div class="card-body-premium p-0">
                        <div class="table-responsive">
                            <table class="table table-borderless table-order-items mb-0">
                                <thead>
                                    <tr>
                                        <th style="padding-left: 1.75rem;">Sản phẩm</th>
                                        <th class="text-center">Số lượng</th>
                                        <th class="text-end" style="padding-right: 1.75rem;">Đơn giá</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $subtotal = 0;
                                    foreach ($dataOrder as $dataOrderItem) {
                                        extract($dataOrderItem);
                                        $subtotal += $sub_total;
                                        ?>
                                        <tr>
                                            <td style="padding-left: 1.75rem;">
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="<?= $thumb ?>" class="item-thumbnail" alt="<?= $title ?>">
                                                    <div>
                                                        <h6 class="item-title"><?= $title ?></h6>
                                                        <span class="item-attributes"><?= $attribute_values ?></span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center fw-semibold">
                                                x<?= $quantity ?>
                                            </td>
                                            <td class="text-end fw-semibold nowrap"
                                                style="padding-right: 1.75rem; white-space: nowrap;">
                                                <?= Format::formatCurrency($price) ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="px-4 pb-4">
                            <div class="order-totals-box">
                                <div class="total-row">
                                    <span class="total-label">Tổng phụ:</span>
                                    <span class="total-value"><?= Format::formatCurrency($subtotal) ?></span>
                                </div>
                                <?php
                                // Source of truth for shipping fee
                                $shipping_fee = 30000;
                                if (isset($shipping_coupon_id) && $shipping_coupon_id > 0) {
                                    $shipping_fee = 0;
                                }

                                $final_total = $total_money ?? $subtotal;
                                $expected_total = $subtotal + $shipping_fee;

                                // Handle any discrepancy without using "Phí khác"
                                if ($final_total > $expected_total) {
                                    // If the paid total is higher than subtotal + standard shipping,
                                    // we assume the shipping was increased or another fee was added.
                                    $shipping_fee = $final_total - $subtotal;
                                    $discount_amount = 0;
                                } else {
                                    // If paid total is lower, the difference is the discount.
                                    $discount_amount = $expected_total - $final_total;
                                }
                                ?>
                                <div class="total-row">
                                    <span class="total-label">Phí vận chuyển (+):</span>
                                    <span class="total-value">+ <?= Format::formatCurrency($shipping_fee) ?></span>
                                </div>

                                <?php if ($discount_amount > 0): ?>
                                    <div class="total-row">
                                        <span class="total-label">Ưu đãi (-):</span>
                                        <span class="total-value">- <?= Format::formatCurrency($discount_amount) ?></span>
                                    </div>
                                <?php endif; ?>

                                <div class="total-row total-payable">
                                    <span class="total-label">Thành tiền:</span>
                                    <span class="total-value"><?= Format::formatCurrency($final_total) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Status Update -->
            <div class="col-xl-4">
                <div class="premium-card">
                    <div class="card-header-premium border-bottom"
                        style="border-color: var(--border-color) !important;">
                        <h2 class="card-title-premium">Thông tin thanh toán & Trạng thái</h2>
                    </div>
                    <div class="card-body-premium">
                        <form method="post" action="admin/order/updateOrderStatus">
                            <input type="hidden" value="<?= $order_id ?>" name="order_id">
                            <input type="hidden" value="<?= $idData ?>" name="idData">

                            <div class="mb-4">
                                <label class="label-premium">Phương thức thanh toán</label>
                                <div
                                    style="background: var(--bg-light); padding: 1rem 1.25rem; border-radius: 12px; display: flex; align-items: center; gap: 0.75rem; border: 1px solid var(--border-color);">
                                    <div
                                        style="width: 32px; height: 32px; background: #fff; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--primary-color); border: 1px solid var(--border-color);">
                                        <i class="icofont-wallet" style="font-size: 1rem;"></i>
                                    </div>
                                    <span
                                        style="font-weight: 700; color: var(--text-main);"><?= $payment_method_name ?? 'Chưa cập nhật' ?></span>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="label-premium">Trạng thái hiện tại</label>
                                <?php
                                $statusColors = [
                                    1 => ['bg' => '#eff6ff', 'text' => '#3b82f6', 'icon' => 'icofont-clock-time'],
                                    2 => ['bg' => '#f5f3ff', 'text' => '#7c3aed', 'icon' => 'icofont-settings'],
                                    3 => ['bg' => '#fffbeb', 'text' => '#f59e0b', 'icon' => 'icofont-fast-delivery'],
                                    4 => ['bg' => '#ecfdf5', 'text' => '#10b981', 'icon' => 'icofont-check-circled'],
                                    5 => ['bg' => '#fef2f2', 'text' => '#ef4444', 'icon' => 'icofont-close-circled'],
                                ];
                                $currentStatusId = isset($order_status_id) ? (int)$order_status_id : 1;
                                $currentStyle = $statusColors[$currentStatusId] ?? $statusColors[1];

                                foreach ($dataOrderStatus as $item) {
                                    if ($item['id'] == $order_status_id) {
                                        ?>
                                        <div class="status-banner-premium"
                                            style="background: <?= $currentStyle['bg'] ?>; border: 1px solid <?= $currentStyle['text'] ?>20; padding: 1.25rem; border-radius: 12px; display: flex; align-items: center; gap: 1rem;">
                                            <div
                                                style="width: 40px; height: 40px; background: #fff; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: <?= $currentStyle['text'] ?>; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                                                <i class="<?= $currentStyle['icon'] ?>" style="font-size: 1.2rem;"></i>
                                            </div>
                                            <div>
                                                <div
                                                    style="font-weight: 800; color: <?= $currentStyle['text'] ?>; font-size: 0.95rem; line-height: 1.2; text-transform: uppercase; letter-spacing: 0.5px;">
                                                    <?= $item['name'] ?>
                                                </div>
                                                <div style="color: var(--text-muted); font-size: 0.8rem; margin-top: 2px;">
                                                    <?= $item['description'] ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php }
                                } ?>
                            </div>

                            <div class="mb-2">
                                <label class="label-premium">Cập nhật trạng thái</label>
                                <select name="order_status_id" class="select-premium" <?= in_array($order_status_id, [3, 4, 5]) ? 'disabled' : '' ?>>
                                    <?php
                                    foreach ($dataOrderStatus as $dataOrderStatusItem) {
                                        // Disable options that are "earlier" in the flow assuming id correlates with progression.
                                        $isDisabled = ($dataOrderStatusItem['id'] < $order_status_id) ? 'disabled' : '';
                                        ?>
                                        <option <?= $isDisabled ?>     <?= $dataOrderStatusItem['id'] == $order_status_id ? 'selected' : '' ?> value="<?= $dataOrderStatusItem['id'] ?>">
                                            <?= $dataOrderStatusItem['name'] ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <?php if (!in_array($order_status_id, [3, 4, 5])): ?>
                                <button type="submit" class="btn-premium-save">
                                    <i class="icofont-save"></i> Cập nhật ngay
                                </button>
                            <?php else: ?>
                                <?php
                                $btnClass = $order_status_id == 5 ? 'btn-danger' : 'btn-success';
                                $statusText = '';
                                if ($order_status_id == 3):
                                    $statusText = 'Sắp đến tay người dùng';
                                elseif ($order_status_id == 4):
                                    $statusText = 'Hoàn tất giao hàng';
                                else:
                                    $statusText = 'Đơn hàng đã huỷ';
                                endif;
                                ?>
                                <button type="button" class="btn btn-disabled-status <?= $btnClass ?>" disabled>
                                    <i class="icofont-check-circled me-1"></i> <?= $statusText ?>
                                </button>
                            <?php endif ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>