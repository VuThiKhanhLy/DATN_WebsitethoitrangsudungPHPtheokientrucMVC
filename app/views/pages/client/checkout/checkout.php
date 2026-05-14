<?php
$subtotal = $subtotal ?? 0;
$orderCoupons = [];
$shippingCoupons = [];
if (!empty($dataCoupon)) {
    foreach ($dataCoupon as $cp) {
        $is_valid = ($cp['status'] == 1 && $cp['quantity'] > 0 && strtotime($cp['expired']) >= time() && $subtotal >= $cp['min_amount']);
        if ($is_valid) {
            // Smart classification based on code name as well as type
            if ($cp['type'] == 1 || stripos($cp['code'], 'FREESHIP') !== false || stripos($cp['code'], 'SHIP') !== false) {
                $shippingCoupons[] = $cp;
            } else {
                $orderCoupons[] = $cp;
            }
        }
    }
}
?>
<div class="checkout-page-modern py-5" style="background-color: #f7f8fa; min-height: 100vh;">
    <!-- Ec checkout page -->
    <form action="checkout-final" method="post" id="checkout-main-form">
        <input type="hidden" name="cart_item_ids" value="<?= htmlspecialchars($_GET['ids'] ?? '') ?>">
        <section class="ec-page-content">
            <div class="container checkout-container">
                <div class="row g-4">
                    <!-- Khu vực nhập thông tin (Bên trái) -->
                    <div class="col-lg-8 col-md-12">
                        
                        <!-- Card: Thông tin giao hàng (Sổ địa chỉ) -->
                        <div class="checkout-card bg-white rounded-3 shadow-sm mb-4">
                            <div class="checkout-card-header border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                                <h4 class="m-0 fw-bold fs-5 text-dark"><i class="fi-rr-map-marker-home me-2 text-primary"></i>Chọn địa chỉ giao hàng</h4>
                                <a href="account/addresses" target="_blank" class="text-primary text-decoration-none fw-medium" style="font-size: 14px;"><i class="fi-rr-settings me-1"></i>Quản lý</a>
                            </div>
                            <div class="checkout-card-body p-4">
                                <?php if (empty($dataAddress)) { ?>
                                    <div class="text-center py-4">
                                        <i class="fi-rr-marker-cross text-muted" style="font-size: 32px;"></i>
                                        <p class="text-secondary mt-2 mb-3">Bạn chưa có địa chỉ giao hàng nào.</p>
                                        <a href="account/addresses" class="btn btn-primary px-4 rounded-pill">Thêm địa chỉ giao hàng</a>
                                    </div>
                                    <!-- Empty required fields so validation fails if user forces submit -->
                                    <input type="hidden" name="fullname" value="" required>
                                    <input type="hidden" name="phone" value="" required>
                                    <input type="hidden" name="address" value="" required>
                                <?php } else { ?>
                                    <div class="address-selector-list">
                                        <?php foreach ($dataAddress as $index => $addr) { 
                                            // Khoảng trống (space) nếu AddressBook chưa set Default thì auto chọn cái đầu
                                            $isDef = isset($addr['is_default']) && $addr['is_default'] == 1;
                                            $fallbackDef = ($index == 0 && array_search(1, array_column($dataAddress, 'is_default')) === false);
                                            $isChecked = ($isDef || $fallbackDef) ? 'checked' : '';
                                        ?>
                                            <label class="address-box border rounded-3 p-3 mb-3 d-block cursor-pointer <?= $isChecked ? 'border-primary bg-primary-subtle' : '' ?>" id="addr-box-<?= $addr['id'] ?>">
                                                <div class="d-flex align-items-start">
                                                    <input type="radio" name="address_id" value="<?= $addr['id'] ?>" class="form-check-input mt-1 me-3 address-radio-btn" <?= $isChecked ?> 
                                                        data-fullname="<?= htmlspecialchars($addr['fullname']) ?>" 
                                                        data-phone="<?= htmlspecialchars($addr['phone']) ?>" 
                                                        data-address="<?= htmlspecialchars($addr['address']) ?>"
                                                        onchange="selectAddressCheckout(this, '<?= $addr['id'] ?>')">
                                                    <div class="flex-grow-1">
                                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                                            <h6 class="m-0 fw-bold text-dark"><?= htmlspecialchars($addr['fullname']) ?></h6>
                                                            <?php if ($addr['is_default']) { ?>
                                                                <span class="badge bg-primary text-white rounded-pill px-2" style="font-size:11px;">Mặc định</span>
                                                            <?php } ?>
                                                        </div>
                                                        <div class="text-secondary mb-1" style="font-size: 14px;"><i class="fi-rr-smartphone me-1"></i><?= htmlspecialchars($addr['phone']) ?></div>
                                                        <div class="text-secondary text-truncate" style="font-size: 14px; max-width: 90%;"><i class="fi-rr-marker me-1"></i><?= htmlspecialchars($addr['address']) ?></div>
                                                    </div>
                                                </div>
                                            </label>
                                        <?php } ?>
                                    </div>
                                    
                                    <!-- Hidden Inputs that Checkout.php expects -->
                                    <?php 
                                        $initialAddr = array_filter($dataAddress, function($a) { return $a['is_default'] == 1; });
                                        $initialAddr = !empty($initialAddr) ? reset($initialAddr) : (isset($dataAddress[0]) ? $dataAddress[0] : null);
                                    ?>
                                    <input type="hidden" name="fullname" id="hidden_fullname" value="<?= htmlspecialchars($initialAddr['fullname'] ?? '') ?>" required>
                                    <input type="hidden" name="phone" id="hidden_phone" value="<?= htmlspecialchars($initialAddr['phone'] ?? '') ?>" required>
                                    <input type="hidden" name="address" id="hidden_address" value="<?= htmlspecialchars($initialAddr['address'] ?? '') ?>" required>

                                <?php } ?>
                            </div>
                        </div>

                        <!-- Javascript for handling UI toggle -->
                        <script>
                        function selectAddressCheckout(radioEl, id) {
                            // Update hidden inputs
                            document.getElementById('hidden_fullname').value = radioEl.getAttribute('data-fullname');
                            document.getElementById('hidden_phone').value = radioEl.getAttribute('data-phone');
                            document.getElementById('hidden_address').value = radioEl.getAttribute('data-address');

                            // Update styling bounds
                            document.querySelectorAll('.address-box').forEach(box => {
                                box.classList.remove('border-primary', 'bg-primary-subtle');
                            });
                            document.getElementById('addr-box-' + id).classList.add('border-primary', 'bg-primary-subtle');
                        }
                        </script>

                        <!-- Card: Sản phẩm -->
                        <div class="checkout-card bg-white rounded-3 shadow-sm mb-4">
                            <div class="checkout-card-header border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                                <h4 class="m-0 fw-bold fs-5 text-dark"><i class="fi-rr-box-alt me-2 text-primary"></i>Sản phẩm đơn hàng</h4>
                                <span class="badge bg-secondary rounded-pill"><?= count($dataCart) ?></span>
                            </div>
                            <div class="checkout-card-body p-0">
                                <div class="order-items-scrollable px-4 py-3">
                                    <?php foreach ($dataCart as $cartItem) { ?>
                                        <div class="d-flex align-items-center mb-3 pb-3 border-bottom last-no-border">
                                            <div class="position-relative me-3 flex-shrink-0">
                                                <img src="<?= $cartItem['thumb'] ?>" alt="<?= $cartItem['title'] ?>" class="rounded border" style="width: 65px; height: 65px; object-fit: cover;">
                                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-secondary border border-light" style="font-size: 0.7rem;"><?= $cartItem['quantity'] ?></span>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="m-0 text-dark fw-semibold" style="font-size: 14px;" title="<?= $cartItem['title'] ?>"><?= $cartItem['title'] ?></h6>
                                                <small class="text-muted d-block mt-1">Loại: <?= $cartItem['attribute_values'] ?></small>
                                                <div class="fw-bold mt-1 text-dark" style="font-size: 14px;"><?= Format::formatCurrency($cartItem['price']) ?></div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>

                        <!-- Card: Phương thức thanh toán -->
                        <div class="checkout-card bg-white rounded-3 shadow-sm mb-4">
                            <div class="checkout-card-header border-bottom px-4 py-3">
                                <h4 class="m-0 fw-bold fs-5 text-dark"><i class="fi-rr-credit-card me-2 text-primary"></i>Phương thức thanh toán</h4>
                            </div>
                            <div class="checkout-card-body p-4">
                                <div class="payment-methods-grid">
                                    <?php foreach ($dataPaymentMethod as $index => $paymentMethod) { ?>
                                        <label class="payment-method-box border rounded-3 p-3 mb-3 d-flex align-items-center cursor-pointer <?= $index == 0 ? 'border-primary bg-primary-subtle' : '' ?>">
                                            <input type="radio" class="form-check-input me-3 mt-0" name="payment_method" id="<?= $paymentMethod['name'] ?>" value="<?= $paymentMethod['id'] ?> - <?= $paymentMethod['name'] ?>" <?= $index == 0 ? 'checked' : '' ?> onchange="highlightPaymentBox(this)">
                                            
                                            <div>
                                                <h6 class="m-0 fw-bold text-dark"><?= $paymentMethod['display_name'] ?></h6>
                                                <?php if($paymentMethod['name'] == 'cash_on_delivery') { ?>
                                                    <small class="text-muted">Thanh toán khi nhận hàng (COD)</small>
                                                <?php } elseif($paymentMethod['name'] == 'momo') { ?>
                                                    <small class="text-muted">Thanh toán bằng ví MoMo hoặc Thẻ nội địa/Quốc tế qua MoMo</small>
                                                <?php } elseif($paymentMethod['name'] == 'vnpay') { ?>
                                                    <small class="text-muted">Thanh toán qua cổng VNPay (ATM, QR Code, Thẻ quốc tế)</small>
                                                <?php } elseif($paymentMethod['name'] == 'onepay') { ?>
                                                    <small class="text-muted">Thanh toán an toàn qua cổng OnePay (Visa, Master, JCB, ATM)</small>
                                                <?php } elseif($paymentMethod['name'] == 'wallet') { ?>
                                                    <small class="text-muted">Thanh toán qua Ví tiền của bạn</small>
                                                <?php } else { ?>
                                                    <small class="text-muted">Thanh toán an toàn qua cổng <?= $paymentMethod['display_name'] ?></small>
                                                <?php } ?>
                                            </div>
                                        </label>
                                    <?php } ?>
                                </div>

                                <div class="mt-4 border-top pt-4">
                                    <label class="form-label fw-medium text-secondary"><i class="fi-rr-comment-alt me-2"></i>Lời nhắn cho người bán (Tuỳ chọn)</label>
                                    <textarea class="form-control border-light-subtle" name="note" placeholder="Ví dụ: Giao hàng vào buổi sáng..." rows="2"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Khu vực tóm tắt đơn hàng (Bên phải) -->
                    <div class="col-lg-4 col-md-12">
                        <div class="checkout-sidebar sticky-top" style="top: 100px; z-index: 99;">
                            


                            <!-- Card: Mã giảm giá (HỖ TRỢ ÁP 2 MÃ) -->
                            <div class="checkout-card border border-primary rounded-3 shadow-sm mb-4" style="background: #f8fbff;">
                                <div class="checkout-card-body p-4">
                                    <h5 class="fw-bold fs-6 mb-3 text-primary"><i class="fi-rr-ticket me-2"></i>Áp dụng mã giảm giá</h5>
                                    
                                    <!-- Mã Voucher Sản Phẩm -->
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">Mã giảm giá đơn hàng</small>
                                        <div class="input-group">
                                            <input type="text" name="coupon_code" id="coupon_code_input" class="form-control border-primary text-uppercase" placeholder="Nhập mã giảm giá..." style="font-weight: 500;">
                                            <button class="btn btn-outline-primary fw-medium" type="button" onclick="applyDualCoupons(<?= $subtotal ?>, <?= $shipping_fee ?>)">Áp dụng</button>
                                        </div>
                                        <small id="discount_msg" class="text-success mt-1 d-none" style="font-size: 12px;"></small>

                                        <!-- Suggested Order Coupons -->
                                        <?php if (!empty($orderCoupons)) { ?>
                                            <div class="mt-2 text-start d-flex flex-wrap gap-2">
                                                <small class="text-primary w-100 mb-1" style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Mã phù hợp cho bạn:</small>
                                                <?php foreach ($orderCoupons as $oc) { ?>
                                                    <div class="coupon-chip" onclick="selectCoupon('<?= $oc['code'] ?>', 'coupon_code_input')">
                                                        <i class="fi-rr-star me-1 text-warning"></i>
                                                        <span class="fw-bold"><?= $oc['code'] ?></span>
                                                        <span class="ms-1 opacity-75">(-<?= $oc['value'] . (strpos($oc['value'], '%') === false ? 'đ' : '') ?>)</span>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        <?php } ?>
                                    </div>

                                    <!-- Mã Freeship -->
                                    <div>
                                        <small class="text-muted d-block mb-1">Mã miễn phí vận chuyển</small>
                                        <div class="input-group">
                                            <input type="text" name="shipping_coupon_code" id="shipping_coupon_input" class="form-control border-primary text-uppercase" placeholder="Nhập mã Freeship..." style="font-weight: 500;">
                                            <button class="btn btn-outline-primary fw-medium" type="button" onclick="applyDualCoupons(<?= $subtotal ?>, <?= $shipping_fee ?>)">Áp dụng</button>
                                        </div>
                                        <small id="shipping_msg" class="text-success mt-1 d-none" style="font-size: 12px;"></small>

                                        <!-- Suggested Shipping Coupons -->
                                        <?php if (!empty($shippingCoupons)) { ?>
                                            <div class="mt-2 text-start d-flex flex-wrap gap-2">
                                                <small class="text-success w-100 mb-1" style="font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Ưu đãi vận chuyển:</small>
                                                <?php foreach ($shippingCoupons as $sc) { ?>
                                                    <div class="coupon-chip chip-freeship" onclick="selectCoupon('<?= $sc['code'] ?>', 'shipping_coupon_input')">
                                                        <i class="fi-rr-truck-side me-1"></i>
                                                        <span class="fw-bold"><?= $sc['code'] ?></span>
                                                        <span class="ms-1 opacity-75">(Freeship)</span>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Card: Tóm tắt thanh toán -->
                            <div class="checkout-card bg-white rounded-3 shadow-sm mb-4">
                                <div class="checkout-card-body p-4">
                                    
                                    <div class="d-flex justify-content-between mb-2 pb-1 text-dark">
                                        <span>Tổng phụ</span>
                                        <span class="fw-medium" id="display_subtotal" data-value="<?= $subtotal ?>"><?= Format::formatCurrency($subtotal) ?></span>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between mb-2 pb-1 text-dark">
                                        <span>Phí vận chuyển</span>
                                        <span class="fw-medium" id="display_shipping" data-value="<?= $shipping_fee ?>"><?= Format::formatCurrency($shipping_fee) ?></span>
                                    </div>

                                    <div class="d-flex justify-content-between mb-2 pb-1 text-dark discount-row <?= ($discountAmount ?? 0) > 0 ? '' : 'd-none' ?>">
                                        <span>Ưu đãi đơn hàng</span>
                                        <span class="fw-medium" id="display_discount_amount">-<?= Format::formatCurrency($discountAmount ?? 0) ?></span>
                                    </div>

                                    <div class="border-top pt-3 d-flex justify-content-between align-items-center mb-4">
                                        <span class="fw-bold fs-6 text-dark d-block">Thành tiền</span>
                                        <div class="text-end">
                                            <h3 class="m-0 fw-bold text-primary" id="display_final_total"><?= Format::formatCurrency($subtotal + $shipping_fee - ($discountAmount ?? 0)) ?></h3>
                                            <small class="text-muted">(Đã bao gồm VAT nếu có)</small>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-3 fw-bold shadow position-relative overflow-hidden d-flex align-items-center justify-content-center" style="font-size: 16px;">
                                        <span>ĐẶT HÀNG NGAY</span> <i class="fi-rr-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </form>
</div>

<!-- AJAX Xử lý API Áp 2 mã đồng thời thay thế cho logic cũ trong cartService -->
<script>
    function highlightPaymentBox(radio) {
        document.querySelectorAll('.payment-method-box').forEach(box => {
            box.classList.remove('border-primary', 'bg-primary-subtle');
        });
        if (radio.checked) {
            radio.closest('.payment-method-box').classList.add('border-primary', 'bg-primary-subtle');
        }
    }

    // Gán biến toàn cục để format đúng trong JS
    window.formatCurrency = window.formatCurrency || function(amount) {
        return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount).replace('₫', 'đ');
    };

    // JS Xử lý 2 mã giảm giá riêng biệt
    async function applyDualCoupons(subtotalValue, baseShipping) {
        const discountInput = document.getElementById('coupon_code_input').value.trim();
        const shippingInput = document.getElementById('shipping_coupon_input').value.trim();

        if (!discountInput && !shippingInput) {
            if(typeof showToast !== 'undefined') {
                return showToast('warning', 'Vui lòng nhập mã giảm giá hoặc mã freeship.');
            } else {
                alert('Vui lòng nhập mã giảm giá hoặc mã freeship.');
                return;
            }
        }

        let discountAmount = 0;
        let freeshipAmount = 0;

        // Reset UI Messages before applying
        document.getElementById('discount_msg').classList.add('d-none');
        document.getElementById('shipping_msg').classList.add('d-none');
        if (document.querySelector('.discount-row')) document.querySelector('.discount-row').classList.add('d-none');
        if (document.querySelector('.shipping-discount-row')) document.querySelector('.shipping-discount-row').classList.add('d-none');

        try {
            // Check Discount Coupon using existing API endpoint
            if (discountInput) {
                const res = await fetch(`coupon/applyCouponApi/${discountInput}/${subtotalValue}`, { method: 'GET' });
                if (res.ok) {
                    const data = await res.json();
                    if (data.code == 200 && data.data.couponType != 1) { // Type 1 is usually shipping but depends on backend
                        const currentDiscountValue = data.data.discountAmount;
                        // Some backends return total price minus discount, we need the raw discount
                        discountAmount = currentDiscountValue > 0 ? currentDiscountValue : (subtotalValue - data.data.totalPrice);
                        // Fallback logic in case api behaves differently
                        if(!discountAmount) discountAmount = 0;

                        document.getElementById('discount_msg').textContent = "Đã áp dụng thành công mã giảm giá!";
                        document.getElementById('discount_msg').classList.remove('d-none', 'text-danger');
                        document.getElementById('discount_msg').classList.add('text-success');
                        
                        if (document.querySelector('.discount-row')) document.querySelector('.discount-row').classList.remove('d-none');
                        document.getElementById('display_discount_amount').textContent = '-' + window.formatCurrency(discountAmount);
                    } else if (data.code == 200 && data.data.couponType == 1) {
                         document.getElementById('discount_msg').textContent = "Lỗi: Bạn nhập nhầm mã Freeship vào ô Giảm Giá Đơn Hàng.";
                         document.getElementById('discount_msg').classList.remove('d-none', 'text-success');
                         document.getElementById('discount_msg').classList.add('text-danger');
                    } else {
                         document.getElementById('discount_msg').textContent = data.message || "Mã không hợp lệ.";
                         document.getElementById('discount_msg').classList.remove('d-none', 'text-success');
                         document.getElementById('discount_msg').classList.add('text-danger');
                    }
                }
            }

            // Check Shipping Coupon
            if (shippingInput) {
                const resShip = await fetch(`coupon/applyCouponApi/${shippingInput}/${subtotalValue}`, { method: 'GET' });
                if (resShip.ok) {
                    const dataShip = await resShip.json();
                    if (dataShip.code == 200 && dataShip.data.couponType == 1) { // Miễn phí vận chuyển
                        freeshipAmount = baseShipping; // Miễn toàn bộ phí
                        document.getElementById('shipping_msg').textContent = "Đã áp dụng mã Freeship 30k!";
                        document.getElementById('shipping_msg').classList.remove('d-none', 'text-danger');
                        document.getElementById('shipping_msg').classList.add('text-success');
                    } else if (dataShip.code == 200 && dataShip.data.couponType != 1) {
                         document.getElementById('shipping_msg').textContent = "Lỗi: Bạn nhập nhầm mã hóa đơn vào ô Freeship.";
                         document.getElementById('shipping_msg').classList.remove('d-none', 'text-success');
                         document.getElementById('shipping_msg').classList.add('text-danger');
                    } else {
                         document.getElementById('shipping_msg').textContent = dataShip.message || "Mã Freeship không hợp lệ.";
                         document.getElementById('shipping_msg').classList.remove('d-none', 'text-success');
                         document.getElementById('shipping_msg').classList.add('text-danger');
                    }
                }
            }

            // Update Final Total
            let finalTotal = subtotalValue - discountAmount + baseShipping - freeshipAmount;
            if (finalTotal < 0) finalTotal = 0;

            document.getElementById('display_final_total').textContent = window.formatCurrency(finalTotal);
            
            // Visual feedback for shipping line
            if (freeshipAmount > 0) {
                document.getElementById('display_shipping').innerHTML = '<del class="text-muted me-2" style="font-size: 13px;">' + window.formatCurrency(baseShipping) + '</del><span class="text-success">0đ</span>';
            } else {
                document.getElementById('display_shipping').textContent = window.formatCurrency(baseShipping);
            }

            // if both were valid, maybe show a toast
            if (typeof showToast !== 'undefined' && (discountAmount > 0 || freeshipAmount > 0)) {
                showToast('success', 'Đã cập nhật biểu giá thanh toán.');
            }

        } catch (err) {
            console.error(err);
            if(typeof showToast !== 'undefined') showToast('error', 'Lỗi máy chủ khi áp dụng mã.');
        }
    }

    // Helper: Select and Apply coupon automatically
    function selectCoupon(code, inputId) {
        document.getElementById(inputId).value = code;
        const subtotal = <?= (int)$subtotal ?>;
        const shipping = <?= (int)$shipping_fee ?>;
        applyDualCoupons(subtotal, shipping);
    }
</script>

<style>
/* CSS Nâng cấp giao diện Checkout chuyên nghiệp */
.checkout-page-modern {
    font-family: 'Inter', 'Helvetica Neue', sans-serif;
}

.checkout-card {
    border: 1px solid rgba(0,0,0,0.05);
}

.last-no-border:last-child {
    border-bottom: none !important;
    padding-bottom: 0 !important;
    margin-bottom: 0 !important;
}

.payment-method-box {
    transition: all 0.2s ease;
}

.payment-method-box:hover {
    border-color: #0d6efd !important;
    background-color: #f8fbff;
}

.bg-primary-subtle {
    background-color: #f0f7ff !important;
}

.cursor-pointer {
    cursor: pointer;
}

/* Scrollbar tinh tế cho danh sách sản phẩm dài */
.order-items-scrollable::-webkit-scrollbar {
    width: 6px;
}
.order-items-scrollable::-webkit-scrollbar-track {
    background: #f1f1f1; 
    border-radius: 4px;
}
.order-items-scrollable::-webkit-scrollbar-thumb {
    background: #ccc; 
    border-radius: 4px;
}
.order-items-scrollable::-webkit-scrollbar-thumb:hover {
    background: #aaa; 
}

/* Fix chiều cao input và button mã giảm giá bằng nhau */
.checkout-sidebar .input-group .form-control,
.checkout-sidebar .input-group .btn {
    height: 45px !important;
    display: flex;
    align-items: center;
    justify-content: center;
}

.checkout-sidebar .input-group .form-control {
    padding-top: 0;
    padding-bottom: 0;
}

/* Coupon Chips Style */
.coupon-chip {
    padding: 6px 12px;
    background: #fff;
    border: 1.5px dashed #0d6efd;
    border-radius: 8px;
    color: #0d6efd;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    box-shadow: 0 2px 4px rgba(13, 110, 253, 0.05);
}

.coupon-chip:hover {
    background: #0d6efd;
    color: #fff;
    border-style: solid;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(13, 110, 253, 0.15);
}

.chip-freeship {
    border-color: #28a745;
    color: #28a745;
}

.chip-freeship:hover {
    background: #28a745;
    color: #fff;
    border-color: #28a745;
}
</style>
