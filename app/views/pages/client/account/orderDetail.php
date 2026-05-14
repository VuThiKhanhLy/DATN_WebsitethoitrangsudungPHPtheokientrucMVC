<?php
// echo '<pre>';
// print_r($dataOrder);
// echo '</pre>';
?>
<style>
/* Modern Order Detail Styles */
.od-wrapper { background: #f8fafc; padding: 60px 0; font-family: 'Inter', sans-serif; }
.od-card { background: #fff; border-radius: 16px; padding: 30px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin-bottom: 30px; }
.od-header { border-bottom: 1px solid #f1f5f9; padding-bottom: 20px; margin-bottom: 25px; }
.od-header h4 { font-size: 20px; font-weight: 700; color: #0f172a; margin: 0; }
.od-header p { color: #64748b; font-size: 14px; margin: 5px 0 0 0; }

.od-table { width: 100%; border-collapse: separate; border-spacing: 0; }
.od-table th { font-size: 13px; text-transform: uppercase; color: #94a3b8; font-weight: 600; padding: 10px 15px; border-bottom: 1px solid #e2e8f0; white-space: nowrap; }
.od-table td { padding: 20px 15px; vertical-align: middle; border-bottom: 1px solid #f8fafc; white-space: nowrap; }
.od-table td:first-child { white-space: normal; }
.od-product-cell { display: flex; gap: 15px; align-items: center; }
.od-product-img { width: 70px; height: 70px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0; }
.od-product-info h6 { margin: 0 0 5px 0; font-size: 15px; font-weight: 600; }
.od-product-info h6 a { color: #1e293b; text-decoration: none; transition: 0.2s; }
.od-product-info h6 a:hover { color: #2563eb; }
.od-product-info p { margin: 0; font-size: 13px; color: #64748b; }

/* Pricing Breakdown */
.od-summary-box { max-width: 350px; margin-left: auto; margin-top: 20px; }
.od-summary-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; }
.od-summary-label { font-size: 14px; color: #64748b; font-weight: 500; }
.od-summary-val { font-size: 15px; color: #1e293b; font-weight: 600; font-family: 'Inter', sans-serif; min-width: 100px; text-align: right; }
.od-summary-val.discount { color: #ef4444; }
.od-summary-total { border-top: 2px dashed #e2e8f0; margin-top: 10px; padding-top: 15px; }
.od-summary-total .od-summary-label { font-size: 16px; font-weight: 700; color: #0f172a; }
.od-summary-total .od-summary-val { font-size: 18px; font-weight: 800; color: #2563eb; }

/* Sidebar Info */
.od-info-list { list-style: none; padding: 0; margin: 0; }
.od-info-list li { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 15px; font-size: 14px; color: #475569; }
.od-info-list i { color: #94a3b8; font-size: 16px; width: 20px; text-align: center; line-height: 1.5; }
.od-info-list strong { color: #1e293b; margin-right: 5px; }

.od-status { padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; display: inline-block; }
.od-status.active { background: #dcfce7; color: #166534; }
.od-status.inactive { background: #fee2e2; color: #991b1b; }

.od-action-btn { width: 100%; border-radius: 8px; font-weight: 600; padding: 12px; margin-bottom: 10px; transition: all 0.2s; display: flex; align-items: center; justify-content: center; text-align: center; }
.btn-cancel-order { color: #ef4444; border: 2px solid #ef4444; background: transparent; }
.btn-cancel-order:hover { background-color: #ef4444; color: #fff; border-color: #ef4444; }

@media (max-width: 768px) {
    .od-summary-box { max-width: 100%; margin-left: 0; }
}
</style>

<section class="od-wrapper">
    <div class="container">
        <div class="row g-4">
            <!-- Left: Main Order Details -->
            <div class="col-lg-8">
                <div class="od-card">
                    <div class="od-header">
                        <h4>Danh sách mặt hàng</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="od-table">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-end">Đơn giá</th>
                                    <?php if ($dataOrder[0]['order_status_id'] == 4): ?>
                                    <th class="text-center">Thao tác</th>
                                    <?php endif; ?>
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
                                    <td>
                                        <div class="od-product-cell">
                                            <a href="product/<?= "{$slug}-{$prod_id}" ?>" target="_blank">
                                                <img src="<?= $thumb ?>" class="od-product-img" alt="<?= $title ?>">
                                            </a>
                                            <div class="od-product-info">
                                                <h6><a href="product/<?= "{$slug}-{$prod_id}" ?>" target="_blank"><?= $title ?></a></h6>
                                                <p>Phân loại: <?= $attribute_values ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center fw-medium"><?= $quantity ?></td>
                                    <td class="text-end fw-semibold"><?= Format::formatCurrency($price) ?></td>
                                    <?php if ($dataOrder[0]['order_status_id'] == 4): ?>
                                    <td class="text-center">
                                        <?php if (!empty($rating_id)): ?>
                                            <span class="badge bg-success" style="font-size: 11px; font-weight: 600; padding: 6px 12px; border-radius: 6px;">Đã đánh giá</span>
                                        <?php else: ?>
                                            <a href="product/<?= "{$slug}-{$prod_id}?tab=reviews" ?>" class="btn btn-outline-primary" style="display: inline-flex; align-items: center; justify-content: center; height: 32px; padding: 0 16px; font-size: 12px; font-weight: 600; border-radius: 6px; white-space: nowrap;">Đánh giá</a>
                                        <?php endif; ?>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="od-summary-box">
                        <div class="od-summary-row">
                            <span class="od-summary-label">Tổng phụ:</span>
                            <span class="od-summary-val"><?= Format::formatCurrency($subtotal) ?></span>
                        </div>

                        <?php 
                        $hasFreeship = (isset($dataOrder[0]['shipping_coupon_id']) && $dataOrder[0]['shipping_coupon_id'] > 0);
                        $shippingFeeValue = $hasFreeship ? 0 : 30000;
                        $grandTotal = $dataOrder[0]['total_money'] ?? 0;
                        // Determine order-level discount (if any)
                        $orderDiscount = $subtotal + $shippingFeeValue - $grandTotal;
                        ?>

                        <div class="od-summary-row">
                            <span class="od-summary-label">Phí vận chuyển:</span>
                            <span class="od-summary-val">
                                <?php if ($hasFreeship): ?>
                                    <del class="text-muted fw-normal me-2" style="font-size: 13px;"><?= Format::formatCurrency(30000) ?></del>
                                    <span class="text-success">0đ</span>
                                <?php else: ?>
                                    <?= Format::formatCurrency(30000) ?>
                                <?php endif; ?>
                            </span>
                        </div>

                        <?php if ($orderDiscount > 0): ?>
                        <div class="od-summary-row">
                            <span class="od-summary-label">Ưu đãi đơn hàng:</span>
                            <span class="od-summary-val text-danger">- <?= Format::formatCurrency($orderDiscount) ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <div class="od-summary-row od-summary-total">
                            <span class="od-summary-label">Thành tiền:</span>
                            <span class="od-summary-val"><?= Format::formatCurrency($grandTotal) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Order Info Sidebar -->
            <div class="col-lg-4">
                <div class="od-card">
                    <div class="od-header">
                        <h4>Mã đơn #<?= $dataOrder[0]['order_code'] ?></h4>
                        <p>Ngày đặt: <?= date('d/m/Y H:i', strtotime($dataOrder[0]['order_date'])) ?></p>
                    </div>

                    <ul class="od-info-list">
                        <li>
                            <i class="fi-rr-marker"></i>
                            <div>
                                <strong>Giao tới:</strong><br>
                                <?= $dataOrder[0]['fullname'] ?> - <?= $dataOrder[0]['phone'] ?><br>
                                <?= $dataOrder[0]['address'] ?>
                            </div>
                        </li>
                        <li>
                            <i class="fi-rr-credit-card"></i>
                            <div>
                                <strong>Thanh toán:</strong><br>
                                <?= $dataOrder[0]['payment_method_name'] ?>
                            </div>
                        </li>
                        <li>
                            <i class="fi-rr-info"></i>
                            <div>
                                <strong>Trạng thái:</strong><br>
                                <?php
                                foreach ($dataOrderStatus as $item) {
                                    if ($item['id'] == $dataOrder[0]['order_status_id']) {
                                        $badgeClass = ($item['id'] == 5) ? 'inactive' : 'active';
                                        echo "<span class='od-status $badgeClass mt-1'>{$item['name']}</span>";
                                    }
                                }
                                ?>
                            </div>
                        </li>
                    </ul>

                    <hr style="border-color: #e2e8f0; margin: 25px 0;">

                    <div class="od-actions">
                        <?php
                        $status = $dataOrder[0]['order_status_id'];
                        $order_id = $dataOrder[0]['order_id'];
                        $prod_id = $dataOrder[0]['prod_id']; // For reference in modal

                        if ($status == 1 || $status == 2): ?>
                            <button onclick="setDataIdToInput(5)" data-bs-toggle="modal" data-bs-target="#deleteConfirm" class="btn btn-cancel-order od-action-btn">Huỷ đơn hàng</button>
                        <?php elseif ($status == 3): ?>
                            <button onclick="setDataIdToInput(4)" data-bs-toggle="modal" data-bs-target="#deleteConfirm" class="btn btn-success od-action-btn text-white">Đã nhận được hàng</button>
                        <?php endif; ?>
                        
                        <?php if ($status != 5): ?>
                        <div class="mt-4 text-center p-3 bg-light rounded" style="border: 1px dashed #cbd5e1;">
                            <p class="mb-1 text-muted" style="font-size: 13px;">Dự kiến giao hàng tới nơi</p>
                            <h6 class="text-primary fw-bold m-0 fs-5"><?= date('d/m/Y', strtotime($dataOrder[0]['order_date']) + 3 * 24 * 3600) ?></h6>
                        </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function setDataIdToInput(id) {
        document.getElementById('order_status_id').value = id;
    }
</script>

<!-- Action Confirmation Modal -->
<div class="modal fade" id="deleteConfirm" aria-hidden="true" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
            <div class="modal-header border-0 d-block text-center pt-4 pb-0">
                <h5 class="modal-title w-100 fw-bold">Xác nhận thao tác</h5>
            </div>
            <div class="modal-body text-center py-4">
                <p class="mb-0 text-muted" style="font-size: 15px;">Bạn có chắc chắn muốn thực hiện hành động này không? Hành động này không thể hoàn tác.</p>
            </div>
            <div class="modal-footer border-0 justify-content-center pb-4">
                <form method="POST" action="update-order-status" class="m-0">
                    <input type="hidden" value="<?= $order_id ?>" name="order_id">
                    <input type="hidden" value="<?= $prod_id ?>" name="prod_id">
                    <input type="hidden" id="order_status_id" name="order_status_id">
                    <button type="submit" class="btn btn-primary px-4 fw-bold" style="border-radius: 8px;">Đồng ý</button>
                    <button type="button" class="btn btn-light px-4 ms-2 fw-bold" data-bs-dismiss="modal" style="border-radius: 8px; background: #f1f5f9; color: #475569;">Huỷ</button>
                </form>
            </div>
        </div>
    </div>
</div>
