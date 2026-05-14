<section class="coupon-area ec-page-content">
    <div class="container">
        <?php
        $discountCoupons = [];
        $shippingCoupons = [];
        $now = time();
        
        if (!empty($dataCoupon)) {
            foreach ($dataCoupon as $item) {
                // Chỉ hiển thị mã còn hạn, còn lượt dùng và trạng thái đang hoạt động
                $isExpired = strtotime($item['expired']) < $now;
                $isAvailable = ($item['status'] == 1 && $item['quantity'] > 0 && !$isExpired);
                
                if ($isAvailable) {
                    if (isset($item['type']) && $item['type'] == 1) {
                        $shippingCoupons[] = $item;
                    } else {
                        $discountCoupons[] = $item;
                    }
                }
            }
        }
        ?>

        <!-- Section: Mã Giảm Giá -->
        <?php if (!empty($discountCoupons)): ?>
            <h3 class="coupon-group-title"><i class="fi-rr-label"></i> Mã Giảm Giá</h3>
            <div class="row mb-5">
                <?php foreach ($discountCoupons as $dataCouponItem): 
                    extract($dataCouponItem);
                    preg_match('/(\d+)(%)/', $value, $couponValueArr);
                    $isPercent = end($couponValueArr) == '%';
                    $displayValue = $isPercent ? $couponValueArr[1] : number_format($value, 0, '.', '.');
                    $displayUnit = $isPercent ? '%' : '₫';
                    $isExpired = strtotime($expired) < time();
                ?>
                    <div class="col-lg-6 col-md-12">
                        <div class="coupon-card <?= $isExpired ? 'expired' : '' ?>">
                            <div class="coupon-left">
                                <div class="coupon-thumb-wrapper">
                                    <img src="<?= $thumb ?>" alt="<?= $title ?>">
                                </div>
                                <div class="coupon-info">
                                    <div class="coupon-expiry"><i class="fi-rr-clock"></i> Hạn dùng: <?= date('d-m-Y', strtotime($expired)) ?></div>
                                    <h3 class="coupon-title"><?= $title ?></h3>
                                    <div class="coupon-value">- <?= $displayValue ?> <span><?= $displayUnit ?></span></div>
                                </div>
                            </div>
                            <div class="coupon-divider-wrap"><div class="coupon-divider"></div></div>
                            <div class="coupon-right">
                                <div class="status-badge <?= $isExpired ? 'status-expired' : 'status-active' ?>"><div class="status-dot"></div><?= $isExpired ? 'Đã hết hạn' : 'Đang diễn ra' ?></div>
                                <div class="coupon-code-box" data-code="<?= $code ?>" title="<?= $isExpired ? 'Mã đã hết hạn' : 'Nhấn để sao chép mã' ?>">
                                    <?= $code ?> <?php if (!$isExpired): ?><i class="fi-rr-copy"></i><?php endif; ?>
                                </div>
                                <p class="coupon-condition">* Áp dụng cho đơn hàng từ <span style="white-space: nowrap;"><?= Format::formatCurrency($min_amount) ?></span></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Section: Miễn Phí Vận Chuyển -->
        <?php if (!empty($shippingCoupons)): ?>
            <h3 class="coupon-group-title"><i class="fi-rr-truck"></i> Miễn Phí Vận Chuyển</h3>
            <div class="row">
                <?php foreach ($shippingCoupons as $dataCouponItem): 
                    extract($dataCouponItem);
                    $isExpired = strtotime($expired) < time();
                    // For shipping vouchers, value might mean the max amount covered or just standard discount
                    preg_match('/(\d+)(%)/', $value, $couponValueArr);
                    $isPercent = end($couponValueArr) == '%';
                    $displayValue = $isPercent ? $couponValueArr[1] : number_format($value, 0, '.', '.');
                    $displayUnit = $isPercent ? '%' : '₫';
                ?>
                    <div class="col-lg-6 col-md-12">
                        <div class="coupon-card <?= $isExpired ? 'expired' : '' ?>">
                            <div class="coupon-left">
                                <div class="coupon-thumb-wrapper">
                                    <img src="<?= $thumb ?>" alt="<?= $title ?>">
                                </div>
                                <div class="coupon-info">
                                    <div class="coupon-expiry"><i class="fi-rr-clock"></i> Hạn dùng: <?= date('d-m-Y', strtotime($expired)) ?></div>
                                    <h3 class="coupon-title"><?= $title ?></h3>
                                    <div class="coupon-value">Free <span>Ship</span></div>
                                </div>
                            </div>
                            <div class="coupon-divider-wrap"><div class="coupon-divider"></div></div>
                            <div class="coupon-right">
                                <div class="status-badge <?= $isExpired ? 'status-expired' : 'status-active' ?>"><div class="status-dot"></div><?= $isExpired ? 'Đã hết hạn' : 'Đang diễn ra' ?></div>
                                <div class="coupon-code-box" data-code="<?= $code ?>" title="<?= $isExpired ? 'Mã đã hết hạn' : 'Nhấn để sao chép mã' ?>">
                                    <?= $code ?> <?php if (!$isExpired): ?><i class="fi-rr-copy"></i><?php endif; ?>
                                </div>
                                <p class="coupon-condition">* Áp dụng cho đơn hàng từ <span style="white-space: nowrap;"><?= Format::formatCurrency($min_amount) ?></span></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
