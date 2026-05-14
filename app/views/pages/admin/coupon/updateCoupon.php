<link rel="stylesheet" href="public/admin/css/coupon.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<?php
$savedType = $dataCoupon['type'] ?? '';
$couponTitle = $dataCoupon['title'] ?? '';
$couponCode = $dataCoupon['code'] ?? '';

// Robust detection for shipping coupons (handles both numeric mapping and legacy data)
$isShipping = ($savedType == 1) || 
               ($savedType === 'shipping_fixed') || 
               (stripos($couponTitle, 'vận chuyển') !== false) || 
               (stripos($couponTitle, 'freeship') !== false) ||
               (stripos($couponCode, 'SHIP') !== false);

$isPercentage = (strpos($dataCoupon['value'] ?? '', '%') !== false);

$initialText = 'VNĐ';
if ($isPercentage) {
    $initialText = '%';
}

$initialValue = $isShipping ? 'shipping_fixed' : ($isPercentage ? 'percentage' : 'fixed');
$initialTab = $isShipping ? 'shipping' : 'discount';
?>

<div class="body d-flex py-3">
    <div class="container-xxl">
        <form action="" method="post" enctype="multipart/form-data" id="promoForm" class="dirty-check-form">
            <!-- Header Section -->
            <div class="promo-page-header d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <a href="admin/coupon" class="btn-back-premium" title="Quay lại">
                        <i class="icofont-arrow-left"></i>
                    </a>
                    <div>
                        <h1 class="promo-page-title">Cập nhật khuyến mãi</h1>
                        <p class="promo-page-subtitle">Sửa đổi thông tin cho chương trình
                            <strong><?= $dataCoupon['title'] ?? '' ?></strong></p>
                    </div>
                </div>
                <div class="d-flex gap-3 dirty-check-actions">
                    <a href="admin/coupon" class="btn-premium-cancel px-4">Hủy bỏ</a>
                    <button type="submit" class="btn-premium-save px-5">
                        <i class="icofont-save me-2"></i> Lưu khuyến mãi
                    </button>
                </div>
            </div>

            <div class="row g-4 mt-1">
                <!-- Main Configuration (Left) -->
                <div class="col-lg-8">
                    <!-- Tab Navigation -->
                    <style>
                        .promo-tabs.locked .promo-tab-item:not(.active) {
                            cursor: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23ef4444' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='12' cy='12' r='10'/%3E%3Cline x1='4.93' y1='4.93' x2='19.07' y2='19.07'/%3E%3C/svg%3E") 12 12, not-allowed !important;
                            pointer-events: none;
                            opacity: 0.7;
                        }
                        .promo-tabs.locked .promo-tab-item.active {
                            cursor: default;
                            pointer-events: none; /* Still prevent clicking even if it's active */
                        }
                    </style>
                    <div class="promo-tabs mb-4 locked" title="Loại mã không thể thay đổi khi đang cập nhật">
                        <button type="button" class="promo-tab-item <?= $initialTab === 'discount' ? 'active' : '' ?>"
                            data-tab="discount">
                            <i class="icofont-ticket"></i> Mã giảm giá
                        </button>
                        <button type="button" class="promo-tab-item <?= $initialTab === 'shipping' ? 'active' : '' ?>"
                            data-tab="shipping">
                            <i class="icofont-fast-delivery"></i> Miễn phí vận chuyển
                        </button>
                    </div>
                    <!-- Config Card -->
                    <div class="promo-card">
                        <div class="promo-card-title-group">
                            <div class="promo-card-icon" id="configCardIcon">
                                <i class="icofont-ticket"></i>
                            </div>
                            <div>
                                <h3 class="promo-card-title" id="configCardTitle">Cấu hình mã giảm giá</h3>
                                <p class="promo-card-subtitle">Thiết lập mức giảm giá cho sản phẩm hoặc đơn hàng</p>
                            </div>
                        </div>

                        <div class="row g-4">
                            <div class="col-12">
                                <label class="label-premium">Tên chương trình</label>
                                <input type="text" name="title" class="form-control input-premium"
                                    placeholder="VD: Siêu sale mùa hè 2024" value="<?= $dataCoupon['title'] ?? '' ?>"
                                    required>
                            </div>

                            <div class="col-md-6">
                                <label class="label-premium">Mã áp dụng</label>
                                <div class="input-group-premium">
                                    <input type="text" name="code" id="couponCode" class="form-control input-premium"
                                        placeholder="BLOOMSUMMER" value="<?= $dataCoupon['code'] ?? '' ?>" required>
                                    <button type="button" class="btn-generate-code" onclick="generateCode()">Tạo
                                        mã</button>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="label-premium" id="valueLabel">Hình thức giảm giá</label>
                                <div class="input-group">
                                    <div class="custom-select-container" id="promoTypeContainer">
                                        <div class="custom-select-trigger" id="promoTypeTrigger"><?= $initialText ?></div>
                                        <div class="custom-options" id="promoTypeOptions">
                                            <div class="custom-option <?= $isPercentage ? 'selected' : '' ?>" data-value="percentage">%</div>
                                            <div class="custom-option <?= !$isPercentage ? 'selected' : '' ?>" data-value="fixed">VNĐ</div>
                                        </div>
                                        <input type="hidden" name="type" id="promoType" value="<?= $initialValue ?>">
                                    </div>
                                    <input type="text" name="value" class="form-control input-premium ms-2" placeholder="10"
                                        value="<?= str_replace('%', '', $dataCoupon['value'] ?? '') ?>" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="label-premium">Đơn tối thiểu áp dụng (VNĐ)</label>
                                <input type="text" name="min_amount" class="form-control input-premium"
                                    placeholder="200,000" value="<?= $dataCoupon['min_amount'] ?? '0' ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="label-premium">Tổng lượt sử dụng tối đa</label>
                                <input type="number" name="quantity" class="form-control input-premium"
                                    placeholder="VD: 1000" value="<?= $dataCoupon['quantity'] ?? '' ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Banner Card -->
                    <div class="promo-card">
                        <div class="promo-card-title-group">
                            <div class="promo-card-icon">
                                <i class="icofont-image"></i>
                            </div>
                            <div>
                                <h3 class="promo-card-title">Banner / Hình ảnh</h3>
                                <p class="promo-card-subtitle">Hình ảnh nổi bật hiển thị trên website và app</p>
                            </div>
                        </div>

                        <div class="promo-dropzone" onclick="document.getElementById('bannerInput').click()">
                            <input type="file" name="thumb" id="bannerInput" hidden accept="image/*"
                                onchange="previewBanner(this)">
                            <div id="dropzoneContent"
                                style="<?= !empty($dataCoupon['thumb']) ? 'display: none;' : '' ?>">
                                <div class="dropzone-icon-circle">
                                    <i class="icofont-cloud-upload"></i>
                                </div>
                                <div class="fw-bold text-main mb-1">
                                    Kéo thả hình ảnh vào đây hoặc <span
                                        class="text-primary text-decoration-underline">tải lên từ máy</span>
                                </div>
                                <p class="promo-card-subtitle">Định dạng hỗ trợ: JPG, PNG, WEBP. Dung lượng tối đa
                                    5MB.<br>Kích thước đề xuất: 1200 x 600px.</p>
                            </div>
                            <div id="bannerPreviewContainer"
                                style="<?= !empty($dataCoupon['thumb']) ? 'display: block;' : '' ?>">
                                <img id="bannerPreview" src="<?= $dataCoupon['thumb'] ?? '#' ?>" alt="Banner Preview"
                                    style="max-width: 100%; border-radius: 12px;">
                                <p class="mt-3 text-primary fw-bold small">Nhấp để thay đổi hình ảnh</p>
                            </div>
                        </div>
                    </div>

                    <!-- Scope Card -->
                    <div class="promo-card">
                        <div class="promo-card-title-group">
                            <div class="promo-card-icon">
                                <i class="icofont-layers"></i>
                            </div>
                            <div>
                                <h3 class="promo-card-title">Phạm vi áp dụng</h3>
                                <p class="promo-card-subtitle">Giới hạn nơi mã giảm giá có hiệu lực</p>
                            </div>
                        </div>

                        <?php $isAll = ($dataCoupon['is_all_product'] ?? 1) == 1; ?>
                        <div class="promo-radio-cards row-cols">
                            <label class="radio-card-premium <?= $isAll ? 'active' : '' ?>" data-scope="all">
                                <input type="radio" name="is_all_product" value="1" <?= $isAll ? 'checked' : '' ?>
                                    onchange="toggleScopeUI('all')">
                                <div class="radio-dot"></div>
                                <div class="status-info">
                                    <h5>Áp dụng toàn sàn</h5>
                                    <p>Không giới hạn danh mục hay khu vực.</p>
                                </div>
                            </label>

                            <label class="radio-card-premium <?= !$isAll ? 'active' : '' ?>" data-scope="specific">
                                <input type="radio" name="is_all_product" value="0" <?= !$isAll ? 'checked' : '' ?>
                                    onchange="toggleScopeUI('specific')">
                                <div class="radio-dot"></div>
                                <div class="status-info">
                                    <h5>Danh mục chỉ định</h5>
                                    <p>Chỉ áp dụng cho các dòng sản phẩm bạn chọn.</p>
                                </div>
                            </label>
                        </div>

                        <!-- Category Selector -->
                        <div id="categorySelectionArea" style="<?= $isAll ? 'display: none;' : 'display: block;' ?>">
                            <div class="category-chips-list">
                                <span class="text-overline w-100 mb-3">Danh sách danh mục:</span>
                                <?php if (!empty($dataCategory)):
                                    foreach ($dataCategory as $cate): ?>
                                        <?php $isSelected = in_array($cate['id'], $selectedCategoryIds ?? []); ?>
                                        <label class="tag-chip <?= $isSelected ? 'selected' : '' ?>"
                                            for="cate_<?= $cate['id'] ?>">
                                            <input type="checkbox" name="category_ids[]" value="<?= $cate['id'] ?>"
                                                id="cate_<?= $cate['id'] ?>" hidden onchange="toggleTagActive(this)"
                                                <?= $isSelected ? 'checked' : '' ?>>
                                            <?= $cate['name'] ?>
                                        </label>
                                    <?php endforeach; endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Settings (Right) -->
                <div class="col-lg-4">
                    <!-- Status Card -->
                    <div class="promo-card">
                        <div class="promo-card-title-group mb-3">
                            <h3 class="promo-card-title" style="font-size: 1rem;">Trạng thái</h3>
                        </div>
                        <?php $status = $dataCoupon['status'] ?? 0; ?>
                        <div class="promo-radio-cards">
                            <label class="radio-card-premium <?= $status == 1 ? 'active' : '' ?>" data-status="1">
                                <input type="radio" name="status" value="1" <?= $status == 1 ? 'checked' : '' ?>
                                    onchange="updateStatusCardUI(this)">
                                <div class="radio-dot"></div>
                                <div class="status-info">
                                    <h5>Công khai</h5>
                                    <p>Mã có hiệu lực ngay sau khi bấm lưu.</p>
                                </div>
                            </label>

                            <label class="radio-card-premium <?= $status == 0 ? 'active' : '' ?>" data-status="0">
                                <input type="radio" name="status" value="0" <?= $status == 0 ? 'checked' : '' ?>
                                    onchange="updateStatusCardUI(this)">
                                <div class="radio-dot"></div>
                                <div class="status-info">
                                    <h5>Bản nháp</h5>
                                    <p>Lưu để quản lý và kích hoạt sau.</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Usage Limit Card -->
                    <div class="promo-card">
                        <div class="promo-card-title-group mb-3">
                            <h3 class="promo-card-title" style="font-size: 1rem;">Giới hạn người dùng</h3>
                        </div>
                        <div class="mb-0">
                            <label class="label-premium">Tối đa mỗi khách hàng</label>
                            <input name="limit_per_user" value="<?= $dataCoupon['limit_per_user'] ?? '0' ?>"
                                type="number" min="0" class="form-control input-premium">
                            <small class="text-muted mt-2 d-block">Nhập 0 nếu không giới hạn.</small>
                        </div>
                    </div>

                    <!-- Timeline Card -->
                    <div class="promo-card">
                        <div class="promo-card-title-group mb-4">
                            <div class="d-flex align-items-center gap-2">
                                <i class="icofont-ui-calendar text-primary"></i>
                                <h3 class="promo-card-title" style="font-size: 1rem;">Thời hạn</h3>
                            </div>
                        </div>

                        <div class="mb-4">
                            <span class="text-overline">Từ ngày</span>
                            <input type="text" name="create_at" id="create_at" class="form-control input-premium"
                                value="<?= isset($dataCoupon['create_at']) ? date('Y-m-d H:i', strtotime($dataCoupon['create_at'])) : date('Y-m-d H:i') ?>">
                        </div>

                        <div class="mb-2">
                            <span class="text-overline">Đến ngày</span>
                            <input type="text" name="expired" id="expired" class="form-control input-premium"
                                value="<?= isset($dataCoupon['expired']) ? date('Y-m-d H:i', strtotime($dataCoupon['expired'])) : '' ?>">
                        </div>
                    </div>

                    <!-- Suggestion Card (Purple) -->
                    <div class="suggestion-card purple" id="suggestCard">
                        <div class="suggest-icon">
                            <i class="icofont-magic"></i>
                        </div>
                        <div class="suggest-title" id="suggestTitle">Gợi ý tối ưu</div>
                        <div class="suggest-body" id="suggestBody">
                            Hãy tạo mã giảm giá 10% cho đơn hàng đầu tiên để thu hút khách hàng mới đăng ký tài khoản.
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    // Custom Dropdown Logic
    const promoTypeContainer = document.getElementById('promoTypeContainer');
    const promoTypeTrigger = document.getElementById('promoTypeTrigger');
    const promoTypeOptions = document.getElementById('promoTypeOptions');
    const promoTypeHidden = document.getElementById('promoType');

    promoTypeTrigger.addEventListener('click', () => {
        promoTypeContainer.classList.toggle('open');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (!promoTypeContainer.contains(e.target)) {
            promoTypeContainer.classList.remove('open');
        }
    });

    function setupOptionListeners() {
        const options = promoTypeOptions.querySelectorAll('.custom-option');
        options.forEach(option => {
            option.addEventListener('click', () => {
                const val = option.getAttribute('data-value');
                const text = option.innerText;

                // Update Trigger & Hidden Input
                promoTypeTrigger.innerText = text;
                promoTypeHidden.value = val;

                // Update Selected Class
                options.forEach(opt => opt.classList.remove('selected'));
                option.classList.add('selected');

                // Close Menu
                promoTypeContainer.classList.remove('open');
            });
        });
    }

    // Trigger initial tab UI state
    document.addEventListener('DOMContentLoaded', () => {
        setupOptionListeners();
        const activeTab = document.querySelector('.promo-tab-item.active');
        if (activeTab && activeTab.getAttribute('data-tab') === 'shipping') {
            activeTab.click(); // Trigger the click logic to update icons/labels
        }
    });


    // Tab Switching Logic
    const tabs = document.querySelectorAll('.promo-tab-item');
    const configIcon = document.getElementById('configCardIcon');
    const configTitle = document.getElementById('configCardTitle');
    const suggestCard = document.getElementById('suggestCard');
    const suggestTitle = document.getElementById('suggestTitle');
    const suggestBody = document.getElementById('suggestBody');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            const tabType = tab.getAttribute('data-tab');
            if (tabType === 'shipping') {
                configIcon.innerHTML = '<i class="icofont-fast-delivery"></i>';
                configTitle.innerText = 'Cấu hình miễn phí vận chuyển';
                suggestCard.classList.replace('purple', 'green');
                suggestTitle.innerText = 'Tăng tỷ lệ chốt';
                suggestBody.innerText = 'Khách hàng thường sẵn sàng mua thêm 1-2 món phụ kiện nhỏ để đủ điều kiện nhận miễn phí vận chuyển.';

                // Adjust field labels for shipping
                document.getElementById('valueLabel').innerText = 'Giá trị giảm phí ship tối đa';
                
                // Update Custom Dropdown for Shipping
                promoTypeOptions.innerHTML = '<div class="custom-option selected" data-value="shipping_fixed">VNĐ</div>';
                promoTypeTrigger.innerText = 'VNĐ';
                promoTypeHidden.value = 'shipping_fixed';
                setupOptionListeners();
            } else {
                configIcon.innerHTML = '<i class="icofont-ticket"></i>';
                configTitle.innerText = 'Cấu hình mã giảm giá';
                suggestCard.classList.replace('green', 'purple');
                suggestTitle.innerText = 'Gợi ý tối ưu';
                suggestBody.innerText = 'Hãy tạo mã giảm giá 10% cho đơn hàng đầu tiên để thu hút khách hàng mới đăng ký tài khoản.';

                // Restore field labels
                document.getElementById('valueLabel').innerText = 'Hình thức giảm giá';
                
                // Update Custom Dropdown for Discount
                promoTypeOptions.innerHTML = `
                    <div class="custom-option selected" data-value="percentage">%</div>
                    <div class="custom-option" data-value="fixed">VNĐ</div>
                `;
                promoTypeTrigger.innerText = '%';
                promoTypeHidden.value = 'percentage';
                setupOptionListeners();
            }
        });
    });

    // Code Generation
    function generateCode() {
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        let code = '';
        for (let i = 0; i < 8; i++) {
            code += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('couponCode').value = code;

        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'Đã tạo mã ngẫu nhiên: ' + code,
            showConfirmButton: false,
            timer: 2000
        });
    }

    // Badge Preview
    function previewBanner(input) {
        const content = document.getElementById('dropzoneContent');
        const container = document.getElementById('bannerPreviewContainer');
        const img = document.getElementById('bannerPreview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                img.src = e.target.result;
                if (content) content.style.display = 'none';
                container.style.display = 'block';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Scope Selection Toggle
    function toggleScopeUI(scope) {
        const area = document.getElementById('categorySelectionArea');
        const cards = document.querySelectorAll('.promo-radio-cards.row-cols .radio-card-premium');

        cards.forEach(card => card.classList.remove('active'));
        document.querySelector(`.radio-card-premium[data-scope="${scope}"]`).classList.add('active');

        if (scope === 'specific') {
            area.style.display = 'block';
            area.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        } else {
            area.style.display = 'none';
        }
    }

    // Status Card Selection
    function updateStatusCardUI(radio) {
        const cards = document.querySelectorAll('[data-status]');
        cards.forEach(card => card.classList.remove('active'));
        radio.closest('.radio-card-premium').classList.add('active');
    }

    // Tag Chip Toggle
    function toggleTagActive(checkbox) {
        const label = checkbox.closest('.tag-chip');
        if (checkbox.checked) {
            label.classList.add('selected');
        } else {
            label.classList.remove('selected');
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/vn.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dateConfig = {
            enableTime: true,
            dateFormat: "Y-m-d H:i",
            altInput: true,
            altFormat: "d/m/Y H:i",
            locale: "vn",
            time_24hr: true
        };

        flatpickr("#create_at", dateConfig);
        flatpickr("#expired", dateConfig);
    });
</script>
