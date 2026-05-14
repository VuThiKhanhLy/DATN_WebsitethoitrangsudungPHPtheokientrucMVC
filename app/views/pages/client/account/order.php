<style>
/* Premium Account CSS Base */
.acc-wrapper { padding: 60px 0; background-color: #f8fafc; font-family: 'Inter', sans-serif; }
.acc-sidebar { background: #ffffff; border-radius: 16px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); margin-bottom: 30px; }
.acc-nav-list { list-style: none; padding: 0; margin: 0; }
.acc-nav-item { margin-bottom: 8px; }
.acc-nav-link { display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #475569; font-weight: 500; border-radius: 10px; text-decoration: none; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); }
.acc-nav-link i { font-size: 18px; color: #94a3b8; transition: color 0.2s; width: 24px; text-align: center; }
.acc-nav-link:hover, .acc-nav-link.active { background-color: #eff6ff; color: #2563eb; }
.acc-nav-link:hover i, .acc-nav-link.active i { color: #2563eb; }
.acc-card { background: #ffffff; border-radius: 16px; padding: 30px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03); margin-bottom: 30px; }

/* Table adjustments for premium feel */
.ec-vendor-card-header h5 { font-size: 18px; font-weight: 700; color: #1e293b; margin-bottom: 20px; }
.ec-table thead th { background-color: #f8fafc; border-bottom: 2px solid #e2e8f0; color: #475569; font-weight: 600; padding: 15px; text-align: center; }
.ec-table tbody td, .ec-table tbody th { padding: 15px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; text-align: center; }
.ec-table thead th:first-child, .ec-table tbody th:first-child, .ec-table tbody td:first-child { text-align: center !important; }
.btn-primary { background-color: #2563eb; border-color: #2563eb; }
.btn-primary:hover { background-color: #1d4ed8; border-color: #1d4ed8; }
</style>

<!-- User history section -->
<section class="acc-wrapper">
    <div class="container">
        <div class="row">
            
            <!-- Sidebar Area -->
            <div class="col-lg-3 col-md-12">
                <div class="acc-sidebar">
                    <ul class="acc-nav-list">
                        <li class="acc-nav-item">
                            <a href="my-account" class="acc-nav-link">
                                <i class="fi-rr-user"></i> Hồ sơ của bạn
                            </a>
                        </li>
                        <li class="acc-nav-item">
                            <a href="my-wallet" class="acc-nav-link">
                                <i class="fi-rr-wallet"></i> Ví tiền của bạn
                            </a>
                        </li>
                        <li class="acc-nav-item">
                            <a href="account/addresses" class="acc-nav-link">
                                <i class="fi-rr-marker"></i> Sổ địa chỉ
                            </a>
                        </li>
                        <li class="acc-nav-item">
                            <a href="my-order" class="acc-nav-link active">
                                <i class="fi-rr-shopping-bag"></i> Lịch sử mua hàng
                            </a>
                        </li>
                        <li class="acc-nav-item">
                            <a href="my-ratings" class="acc-nav-link">
                                <i class="fi-rr-star"></i> Đánh giá & Phản hồi
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Content Area -->
            <div class="col-lg-9 col-md-12">
                <div class="acc-card">
                    <div class="ec-vendor-card-header">
                        <h5>Lịch sử mua hàng</h5>
                    </div>
                    <div class="ec-vendor-card-body">
                        <div class="ec-vendor-card-table">
                            <table class="table ec-table">
                                <thead>
                                    <tr>
                                        <th>Mã đơn</th>
                                        <th>Ngày đặt hàng</th>
                                        <th>Phương thức</th>
                                        <th>Trạng thái</th>
                                        <th>Tổng cộng</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($dataOrder as $orderItemDetail) {
                                    ?>
                                        <tr>
                                            <td class="fw-bold"><span> <?= '#' . $orderItemDetail['order_code'] ?></span></td>
                                            <td><span><?= Format::formatDate($orderItemDetail['order_date']) ?></span></td>
                                            <td><span> <?= $orderItemDetail['payment_method_name'] ?></span></td>
                                            <td class="fw-bold  <?= $orderItemDetail['order_status_id'] == 5 ? 'text-danger' : 'text-success' ?>">
                                                <span class="fw-medium">
                                                    <?= $orderItemDetail['order_status_name'] ?>
                                                </span>
                                            </td>
                                            <td><span><?= Format::formatCurrency($orderItemDetail['total_money']) ?></span></td>
                                            <td><span class="tbl-btn"><a class="btn btn-sm btn-primary rounded" href="order-detail/<?= "{$orderItemDetail['order_id']}-{$orderItemDetail['order_code']}" ?>">Chi tiết</a></span></td>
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
</section>
<!-- End User history section -->

