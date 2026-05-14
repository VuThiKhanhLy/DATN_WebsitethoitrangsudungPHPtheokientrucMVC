<!-- Dashboard Premium Redesign -->

<?php
$profit = $totalRevenue - $sumPurchaseOrder;
$avgSale = ($totalSold > 0) ? $totalRevenue / $totalSold : 0;
$avgItemPerOrder = ($orderCount > 0) ? round($totalSold / $orderCount) : 0;
$visitors = $totalVisitors;
?>

<div class="dashboard-container body d-flex py-3">
    <div class="container-xxl">

        <!-- Page Header -->
        <div class="dash-page-header dash-animate dash-animate-delay-1">
            <h1><span>Dashboard</span> Tổng quan</h1>
            <div class="dash-date">
                <i class="fas fa-calendar-alt"></i>
                <?= date('d/m/Y') ?>
            </div>
        </div>

        <!-- Greeting Banner -->
        <div class="dash-welcome-banner dash-animate dash-animate-delay-1 mb-4">
            <div class="welcome-content">
                <h2 class="welcome-title">Chào mừng trở lại, <?= isset($userData) ? explode(' ', $userData['fullname'])[0] : 'Admin' ?>! 👋</h2>
                <p class="welcome-text">
                    Hôm nay hệ thống ghi nhận <strong><?= number_format($todayOrders) ?></strong> đơn hàng mới và 
                    <strong><?= number_format($todayVisitors) ?></strong> lượt truy cập. Hãy cùng xem các chỉ số nổi bật nhé!
                </p>
            </div>
            <div class="welcome-rocket">
                <img src="https://cdn-icons-png.flaticon.com/512/1041/1041926.png" alt="Rocket" width="100">
            </div>
        </div>

        <!-- ==========================================
             TOP KPI METRIC CARDS
        ========================================== -->
        <div class="dash-metrics-grid">

            <!-- Revenue Card -->
            <div class="dash-metric-card emerald dash-animate dash-animate-delay-1" id="card-revenue">
                <div class="metric-header">
                    <span class="metric-label">Doanh thu xác nhận</span>
                    <div class="metric-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
                <div>
                    <div class="metric-value"><?= Format::formatCurrency($totalRevenue) ?></div>
                    <div class="metric-footer">
                        <i class="fas fa-chart-line"></i> Dự kiến: <?= Format::formatCurrency($potentialRevenue) ?>
                    </div>
                </div>
            </div>

            <!-- Cost Card -->
            <div class="dash-metric-card coral dash-animate dash-animate-delay-2" id="card-cost">
                <div class="metric-header">
                    <span class="metric-label">Chi phí hàng</span>
                    <div class="metric-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                </div>
                <div>
                    <div class="metric-value"><?= Format::formatCurrency($sumPurchaseOrder) ?></div>
                    <div class="metric-footer">
                        <i class="fas fa-boxes"></i> Tổng chi phí nhập hàng
                    </div>
                </div>
            </div>

            <!-- Profit Card -->
            <div class="dash-metric-card amber dash-animate dash-animate-delay-3" id="card-profit">
                <div class="metric-header">
                    <span class="metric-label">Lợi nhuận ước tính</span>
                    <div class="metric-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
                <div>
                    <div class="metric-value"><?= Format::formatCurrency($profit) ?></div>
                    <div class="metric-footer">
                        <i class="fas fa-smile"></i> Doanh thu - Chi phí
                    </div>
                </div>
            </div>

            <!-- Products Card -->
            <div class="dash-metric-card indigo dash-animate dash-animate-delay-4" id="card-products">
                <div class="metric-header">
                    <span class="metric-label">Tổng sản phẩm</span>
                    <div class="metric-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                </div>
                <div>
                    <div class="metric-value"><?= number_format($prodCount) ?></div>
                    <div class="metric-footer">
                        <i class="fas fa-box"></i> Sản phẩm đang kinh doanh
                    </div>
                </div>
            </div>

        </div>

        <!-- ==========================================
             SUB-STAT CARDS (5 unique metrics only)
        ========================================== -->
        <div class="dash-stats-grid">

            <div class="dash-stat-card dash-animate dash-animate-delay-3" id="stat-customers">
                <div class="stat-left">
                    <span class="stat-label">Khách hàng</span>
                    <span class="stat-value"><?= number_format($userCount) ?></span>
                </div>
                <div class="stat-icon icon-orange">
                    <i class="fas fa-users"></i>
                </div>
            </div>

            <div class="dash-stat-card dash-animate dash-animate-delay-4" id="stat-orders">
                <div class="stat-left">
                    <span class="stat-label">Đơn hàng</span>
                    <span class="stat-value"><?= number_format($orderCount) ?></span>
                </div>
                <div class="stat-icon icon-purple">
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>

            <div class="dash-stat-card dash-animate dash-animate-delay-5" id="stat-avg-sale">
                <div class="stat-left">
                    <span class="stat-label">Giá bán trung bình</span>
                    <span class="stat-value"><?= Format::formatCurrency($avgSale) ?></span>
                </div>
                <div class="stat-icon icon-red">
                    <i class="fas fa-tag"></i>
                </div>
            </div>

            <div class="dash-stat-card dash-animate dash-animate-delay-5" id="stat-avg-item">
                <div class="stat-left">
                    <span class="stat-label">SP trung bình / đơn</span>
                    <span class="stat-value"><?= number_format($avgItemPerOrder) ?></span>
                </div>
                <div class="stat-icon icon-blue">
                    <i class="fas fa-calculator"></i>
                </div>
            </div>

            <div class="dash-stat-card dash-animate dash-animate-delay-6" id="stat-visitors">
                <div class="stat-left">
                    <span class="stat-label">Lượng truy cập</span>
                    <span class="stat-value"><?= number_format($visitors) ?></span>
                </div>
                <div class="stat-icon icon-teal">
                    <i class="fas fa-globe"></i>
                </div>
            </div>

        </div>

        <!-- ==========================================
             TOP LISTS: PRODUCTS & REVIEWS
        ========================================== -->
        <div class="row g-4 mb-4">
            <!-- Top Selling Products Table -->
            <div class="col-xl-8 col-lg-12">
                <div class="dash-chart-card h-100">
                    <div class="dash-chart-header d-flex justify-content-between align-items-center">
                        <h3>
                            <span class="chart-icon coral"><i class="fas fa-fire"></i></span>
                            Sản phẩm bán chạy
                        </h3>
                        <a href="admin/product" class="btn btn-sm btn-outline-primary rounded-pill">Tất cả</a>
                    </div>
                    <div class="dash-chart-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Sản phẩm</th>
                                        <th>Giá bán</th>
                                        <th>Đã bán</th>
                                        <th>Tồn kho</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($dataProdOrderBySold)):
                                        foreach ($dataProdOrderBySold as $prod): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="<?= $prod['thumb'] ?>" class="rounded me-3" width="45"
                                                            height="45" style="object-fit: cover;">
                                                        <div class="text-truncate" style="max-width: 250px;">
                                                            <div class="fw-bold text-dark"><?= $prod['title'] ?></div>
                                                            <small class="text-muted"><?= $prod['slug'] ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="fw-bold"><?= Format::formatCurrency($prod['price']) ?></td>
                                                <td>
                                                    <span
                                                        class="badge bg-soft-success text-success rounded-pill px-3"><?= number_format($prod['sold']) ?></span>
                                                </td>
                                                <td><?= number_format($prod['quantity']) ?></td>
                                            </tr>
                                        <?php endforeach; else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-4">Chưa có dữ liệu sản phẩm</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="col-xl-4 col-lg-12">
                <div class="dash-chart-card h-100">
                    <div class="dash-chart-header">
                        <h3>
                            <span class="chart-icon amber"><i class="fas fa-bolt"></i></span>
                            Hoạt động mới
                        </h3>
                    </div>
                    <div class="dash-chart-body p-3">
                        <div class="activities-list">
                            <?php if (!empty($recentActivities)):
                                foreach ($recentActivities as $act):
                                    $icon = 'fa-info-circle';
                                    $color = 'primary';
                                    $title = 'Hoạt động';
                                    switch ($act['type']) {
                                        case 'order':
                                            $icon = 'fa-shopping-cart';
                                            $color = 'success';
                                            $title = 'Đơn hàng mới';
                                            break;
                                        case 'user':
                                            $icon = 'fa-user-plus';
                                            $color = 'info';
                                            $title = 'Người dùng mới';
                                            break;
                                        case 'contact':
                                            $icon = 'fa-envelope';
                                            $color = 'warning';
                                            $title = 'Liên hệ mới';
                                            break;
                                        case 'review':
                                            $icon = 'fa-star';
                                            $color = 'amber';
                                            $title = 'Đánh giá mới';
                                            break;
                                    }
                                    ?>
                                    <div class="activity-item d-flex align-items-start mb-3 pb-3 border-bottom border-light">
                                        <div class="activity-icon bg-soft-<?= $color ?> text-<?= $color ?> rounded-circle d-flex align-items-center justify-content-center me-3"
                                            style="width: 35px; height: 35px; min-width: 35px;">
                                            <i class="fas <?= $icon ?> small"></i>
                                        </div>
                                        <div class="activity-content flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <span class="fw-bold small text-dark"><?= $act['fullname'] ?></span>
                                                <small
                                                    class="text-muted smaller"><?= date('H:i', strtotime($act['created_at'])) ?></small>
                                            </div>
                                            <div class="text-muted small mb-1">
                                                <span
                                                    class="badge bg-soft-<?= $color ?> text-<?= $color ?> py-0 px-2 smaller fw-normal"><?= $title ?></span>
                                            </div>
                                            <div class="small text-dark text-truncate-2" title="<?= $act['meta'] ?>">
                                                <?= $act['meta'] ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; else: ?>
                                <div class="text-center py-5 text-muted">Chưa có hoạt động nào</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==========================================
             REVENUE CHART (Full Width)
        ========================================== -->
        <div class="dash-charts-row dash-animate dash-animate-delay-7">
            <div class="dash-chart-card" id="chart-revenue-card">
                <div class="dash-chart-header">
                    <h3>
                        <span class="chart-icon emerald"><i class="fas fa-chart-area"></i></span>
                        Doanh thu cửa hàng
                    </h3>
                </div>
                <div class="dash-chart-body">
                    <div id="report-chart"></div>
                </div>
            </div>
        </div>

        <!-- ==========================================
             BOTTOM CHARTS: Donut + Radar
        ========================================== -->
        <div class="dash-charts-split dash-animate dash-animate-delay-8">
            <div class="dash-chart-card" id="chart-category-card">
                <div class="dash-chart-header">
                    <h3>
                        <span class="chart-icon indigo"><i class="fas fa-chart-pie"></i></span>
                        Sản phẩm danh mục
                    </h3>
                </div>
                <div class="dash-chart-body">
                    <div id="productCate"></div>
                </div>
            </div>

            <div class="dash-chart-card" id="chart-users-card">
                <div class="dash-chart-header">
                    <h3>
                        <span class="chart-icon amber"><i class="fas fa-signal"></i></span>
                        Lượng người dùng
                    </h3>
                </div>
                <div class="dash-chart-body">
                    <div id="apex-radar-polygon-fill"></div>
                </div>
            </div>
        </div>

    </div>
    <style>
        .dash-welcome-banner {
            background: linear-gradient(135deg, #7c3aed 0%, #a78bfa 100%);
            border-radius: 20px;
            padding: 35px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #fff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(124, 58, 237, 0.2);
        }

        .welcome-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .welcome-text {
            font-size: 1.05rem;
            opacity: 0.9;
            max-width: 600px;
            line-height: 1.6;
            margin: 0;
        }

        .welcome-text strong {
            font-weight: 800;
            background: rgba(255, 255, 255, 0.2);
            padding: 2px 8px;
            border-radius: 6px;
        }

        .welcome-rocket {
            transform: rotate(-15deg);
            filter: drop-shadow(0 10px 15px rgba(0, 0, 0, 0.1));
            animation: rocketFloat 3s ease-in-out infinite;
        }

        @keyframes rocketFloat {
            0%, 100% { transform: rotate(-15deg) translateY(0); }
            50% { transform: rotate(-10deg) translateY(-15px); }
        }

        .bg-soft-success {
            background-color: rgba(34, 197, 94, 0.1);
        }

        .bg-soft-info {
            background-color: rgba(6, 182, 212, 0.1);
        }

        .bg-soft-primary {
            background-color: rgba(36, 131, 226, 0.1);
        }

        .bg-soft-warning {
            background-color: rgba(245, 158, 11, 0.1);
        }

        .bg-soft-amber {
            background-color: rgba(255, 191, 0, 0.1);
        }

        .text-info {
            color: #06b6d4 !important;
        }

        .text-amber {
            color: #ffbf00 !important;
        }

        .text-truncate-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .smaller {
            font-size: 0.75rem;
        }

        .dash-chart-card {
            /* Restored to original design */
        }
    </style>
</div>