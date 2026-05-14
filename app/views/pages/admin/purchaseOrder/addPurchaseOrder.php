<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* ============================================================ 
       PURCHASE ORDER REDESIGN - Premium Modern Styling
       ============================================================ */
    :root {
        --po-primary: #5D3FD3;
        --po-primary-hover: #4b2cb5;
        --po-bg-light: #f8fafc;
        --po-border: #e2e8f0;
        --po-text-main: #1e293b;
        --po-text-muted: #64748b;
        --po-radius: 16px;
        --po-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    .po-wrapper {
        padding: 2rem 0;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* --- Page Header --- */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2.5rem;
    }

    .header-info {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }

    .header-icon-box {
        width: 48px;
        height: 48px;
        background: #f0edff;
        color: var(--po-primary);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .page-title-group h1 {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--po-text-main);
        margin: 0;
        letter-spacing: -0.02em;
    }

    .page-subtitle {
        font-size: 0.875rem;
        color: var(--po-text-muted);
        margin-top: 0.25rem;
    }

    /* --- Cards --- */
    .premium-card {
        background: #fff;
        border-radius: var(--po-radius);
        border: 1px solid var(--po-border);
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        margin-bottom: 2rem;
        overflow: hidden;
    }

    .card-header-premium {
        padding: 1.5rem 2rem;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .card-title-premium {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--po-text-main);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-title-premium i {
        color: var(--po-primary);
        font-size: 1.25rem;
    }

    .card-body-premium {
        padding: 2rem;
    }

    /* --- Form Elements --- */
    .label-premium {
        display: block;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--po-text-main);
        margin-bottom: 0.75rem;
    }

    .required {
        color: #ef4444;
        margin-left: 2px;
    }

    .input-premium {
        width: 100%;
        padding: 0.875rem 1.25rem;
        background-color: #fff;
        border: 1px solid var(--po-border);
        border-radius: 12px;
        color: var(--po-text-main);
        transition: all 0.2s;
        font-size: 0.95rem;
    }

    .input-premium:focus {
        border-color: var(--po-primary);
        outline: none;
        box-shadow: 0 0 0 4px rgba(93, 63, 211, 0.1);
    }

    .select-premium {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1.25rem center;
        background-size: 1.25rem;
        padding-right: 3rem;
    }

    /* --- Select2 Premium Overrides --- */
    .select2-container--default .select2-selection--single {
        height: auto !important;
        padding: 0.75rem 1.25rem;
        background-color: #fff;
        border: 1px solid var(--po-border);
        border-radius: 12px;
        transition: all 0.2s;
    }

    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: var(--po-primary);
        outline: none;
        box-shadow: 0 0 0 4px rgba(93, 63, 211, 0.1);
        border-bottom-left-radius: 0;
        border-bottom-right-radius: 0;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: var(--po-text-main);
        line-height: inherit;
        padding-left: 0;
        font-size: 0.95rem;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100%;
        right: 1.25rem;
    }

    .select2-dropdown {
        border-color: var(--po-primary);
        border-radius: 0 0 12px 12px !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        padding: 0.5rem;
        z-index: 9999;
    }

    .select2-search--dropdown {
        padding: 0.5rem;
    }

    .select2-container--default .select2-search--dropdown .select2-search__field {
        border-radius: 8px;
        border: 1px solid var(--po-border);
        padding: 0.6rem 1rem;
        font-size: 0.9rem;
    }

    .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        border-color: var(--po-primary);
        outline: none;
        box-shadow: 0 0 0 3px rgba(93, 63, 211, 0.1);
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected],
    .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
        background-color: #f0edff;
        color: var(--po-primary);
        font-weight: 600;
        border-radius: 6px;
    }

    .select2-results__option {
        padding: 0.6rem 1rem;
        margin-bottom: 2px;
        border-radius: 6px;
        font-size: 0.9rem;
        color: var(--po-text-main);
    }
    
    .select2-container--default .select2-results__option[aria-selected="true"] {
        background-color: #f8fafc;
        color: var(--po-text-muted);
    }

    /* Row Layout */
    .item-row {
        background: #f8fafc;
        border-radius: 14px;
        padding: 1.5rem;
        margin-top: 1.5rem;
        border: 1px solid #f1f5f9;
    }

    .grid-row {
        display: grid;
        grid-template-columns: 1fr 1fr 1.5fr;
        gap: 1.5rem;
    }

    .field-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .field-label-small {
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--po-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .field-readonly {
        background-color: #eff6ff;
        border: 1px solid #dbeafe;
        color: #1e40af;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.875rem 1.25rem;
        border-radius: 12px;
    }

    /* Add Button Dashed */
    .btn-add-dashed {
        width: 100%;
        padding: 1.25rem;
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        background: transparent;
        color: var(--po-primary);
        font-weight: 700;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin: 1.5rem 0;
        transition: all 0.2s;
        cursor: pointer;
    }

    .btn-add-dashed:hover {
        background: #f5f3ff;
        border-color: var(--po-primary);
        color: var(--po-primary-hover);
    }

    /* Summary Box */
    .summary-box {
        background: #f5f3ff;
        padding: 1.75rem 2rem;
        border-radius: 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid #e9e5ff;
        margin-bottom: 2rem;
    }

    .summary-label {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--po-text-main);
    }

    .border-bottom-dashed {
        border-bottom: 2px dashed #f1f5f9;
    }
</style>

<div class="po-wrapper">
    <div class="container-xxl">
        <form id="purchaseOrderForm" method="post" enctype="multipart/form-data">
            
            <!-- Header Section -->
            <header class="page-header">
                <div class="header-info">
                    <a href="admin/purchaseOrder" class="btn-back-premium" title="Quay lại">
                        <i class="icofont-arrow-left"></i>
                    </a>
                    <div class="header-icon-box">
                        <i class="icofont-package"></i>
                    </div>
                    <div class="page-title-group">
                        <h1>Tạo phiếu nhập hàng</h1>
                        <p class="page-subtitle">Điền chi tiết nhà cung cấp và hàng hóa cần nhập vào kho.</p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="admin/purchaseOrder" class="btn-premium-cancel">Hủy bỏ</a>
                    <button type="submit" class="btn-premium-save"><i class="icofont-save me-2"></i>Lưu phiếu nhập</button>
                </div>
            </header>

            <!-- Card 1: Partner Information -->
            <div class="premium-card">
                <div class="card-header-premium">
                    <h2 class="card-title-premium"><i class="icofont-building"></i> Thông tin đối tác</h2>
                </div>
                <div class="card-body-premium">
                    <div class="form-group">
                        <label class="label-premium">Lựa chọn nhà cung cấp <span class="required">*</span></label>
                        <div class="position-relative">
                            <select class="input-premium select2-premium" name="supplier_id" required data-placeholder="Chọn nhà cung cấp...">
                                <option value="" disabled selected>Chọn nhà cung cấp...</option>
                                <?php
                                foreach ($dataSuppliers as $dataSuppliersItem) {
                                    $selectedSuppliers = ($dataValueOld['supplier_id'] ?? '') == $dataSuppliersItem['id'] ? 'selected' : '';
                                ?>
                                    <option <?= $selectedSuppliers ?> value="<?= $dataSuppliersItem['id'] ?>"><?= $dataSuppliersItem['name'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Goods Detail -->
            <div class="premium-card">
                <div class="card-header-premium">
                    <h2 class="card-title-premium"><i class="icofont-box"></i> Chi tiết hàng hóa</h2>
                </div>
                <div class="card-body-premium">
                    
                    <div id="productEntriesContainer">
                        <!-- Product Entry Item -->
                        <div class="product-entry mb-5 pb-4 border-bottom-dashed">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <label class="label-premium mb-0">Sản phẩm nhập <span class="required">*</span></label>
                                <button type="button" class="btn btn-link text-danger p-0 remove-entry-btn" style="display: none;">
                                    <i class="icofont-ui-delete"></i> Xóa dòng này
                                </button>
                            </div>
                            
                            <div class="form-group mb-4">
                                <div class="position-relative">
                                    <select class="input-premium select2-premium" name="name_and_id_product_variant[]" required data-placeholder="Tìm kiếm sản phẩm biến thể...">
                                        <option value="" disabled selected>Tìm kiếm sản phẩm biến thể...</option>
                                        <?php
                                        foreach ($dataProdVariants as $dataProdVariantsItem) {
                                            $prod_name_value = $dataProdVariantsItem['id'] . '+' . $dataProdVariantsItem['title'] . ' ( ' . $dataProdVariantsItem['attribute_values'] . ' )';
                                        ?>
                                            <option value="<?= $prod_name_value ?>"><?= $dataProdVariantsItem['title'] . ' - ' . ' ( ' . $dataProdVariantsItem['attribute_values'] . ' )' ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="item-row">
                                <div class="grid-row">
                                    <div class="field-group">
                                        <label class="field-label-small">Số lượng</label>
                                        <input type="number" name="quantity[]" class="input-premium input-qty" placeholder="VD: 100" min="1" required>
                                    </div>
                                    <div class="field-group">
                                        <label class="field-label-small">Đơn giá (VNĐ)</label>
                                        <input type="number" name="price[]" class="input-premium input-price" placeholder="VD: 150,000" min="0" required>
                                    </div>
                                    <div class="field-group">
                                        <label class="field-label-small">Thành tiền</label>
                                        <div class="field-readonly">
                                            <span class="label-row-total">0</span>
                                            <span class="text-muted small">VNĐ</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Add product link dashed -->
                    <button type="button" class="btn-add-dashed" id="addMoreProduct">
                        <i class="icofont-plus-circle"></i> THÊM SẢN PHẨM KHÁC
                    </button>

                    <!-- Summary box -->
                    <div class="summary-box">
                        <div class="summary-label">Tổng tiền cần thanh toán:</div>
                        <div class="summary-value"><span id="labelGrandTotal">0</span> VNĐ</div>
                    </div>

                    <!-- Notes field -->
                    <div class="form-group">
                        <label class="label-premium">Ghi chú phiếu nhập</label>
                        <textarea name="notes" class="input-premium" style="min-height: 100px; resize: vertical;" placeholder="Ghi chú về tình trạng hàng hóa, lô hàng..."></textarea>
                    </div>

                </div>
            </div>
        </form>
    </div>
</div>

<template id="productEntryTemplate">
    <div class="product-entry mb-5 pb-4 border-bottom-dashed">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <label class="label-premium mb-0">Sản phẩm nhập <span class="required">*</span></label>
            <button type="button" class="btn btn-link text-danger p-0 remove-entry-btn">
                <i class="icofont-ui-delete"></i> Xóa dòng này
            </button>
        </div>
        
        <div class="form-group mb-4">
            <div class="position-relative">
                <select class="input-premium select2-dynamic" name="name_and_id_product_variant[]" required data-placeholder="Tìm kiếm sản phẩm biến thể...">
                    <option value="" disabled selected>Tìm kiếm sản phẩm biến thể...</option>
                    <?php
                    foreach ($dataProdVariants as $dataProdVariantsItem) {
                        $prod_name_value = $dataProdVariantsItem['id'] . '+' . $dataProdVariantsItem['title'] . ' ( ' . $dataProdVariantsItem['attribute_values'] . ' )';
                    ?>
                        <option value="<?= $prod_name_value ?>"><?= $dataProdVariantsItem['title'] . ' - ' . ' ( ' . $dataProdVariantsItem['attribute_values'] . ' )' ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <div class="item-row">
            <div class="grid-row">
                <div class="field-group">
                    <label class="field-label-small">Số lượng</label>
                    <input type="number" name="quantity[]" class="input-premium input-qty" placeholder="VD: 100" min="1" required>
                </div>
                <div class="field-group">
                    <label class="field-label-small">Đơn giá (VNĐ)</label>
                    <input type="number" name="price[]" class="input-premium input-price" placeholder="VD: 150,000" min="0" required>
                </div>
                <div class="field-group">
                    <label class="field-label-small">Thành tiền</label>
                    <div class="field-readonly">
                        <span class="label-row-total">0</span>
                        <span class="text-muted small">VNĐ</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    /**
     * DYNAMIC LOADER FOR SELECT2
     * This fixes the "Select2 is not a function" error caused by jQuery re-initialization 
     * in the footer bundles (libscripts.bundle.js).
     */
    function initializePurchaseOrderModule() {
        // Global helper for initializing Select2 on dynamic elements
        function initSelect2(element) {
            $(element).select2({
                width: '100%',
                language: {
                    noResults: function() {
                        return "Không tìm thấy dữ liệu";
                    }
                }
            }).on('select2:open', function() {
                // Set placeholder for the search input box inside the dropdown
                const isSupplier = $(this).attr('name') === 'supplier_id';
                $('.select2-search__field').attr('placeholder', isSupplier ? 'Nhập tên nhà cung cấp' : 'Nhập tên sản phẩm');
            }).on('change', function() {
                updateAvailableProducts();
            });
        }

        /**
         * PREVENT DUPLICATE PRODUCTS
         * Disables options that are already selected in other rows.
         */
        function updateAvailableProducts() {
            const allSelected = [];
            // Collect all currently selected values
            $('.product-entry select').each(function() {
                const val = $(this).val();
                if (val) allSelected.push(val);
            });

            // Loop through each product dropdown
            $('.product-entry select').each(function() {
                const currentSelect = $(this);
                const currentVal = currentSelect.val();

                currentSelect.find('option').each(function() {
                    const optionVal = $(this).val();
                    if (!optionVal) return; // Skip placeholder

                    // Disable if selected in another row, but not if it's the current row's selection
                    const isSelectedElsewhere = allSelected.includes(optionVal) && optionVal !== currentVal;
                    $(this).prop('disabled', isSelectedElsewhere);
                });
            });
        }

        // Initialize existing elements
        initSelect2('.select2-premium');

        const container = $('#productEntriesContainer');
        const templateNode = document.getElementById('productEntryTemplate');
        const labelGrandTotal = $('#labelGrandTotal');

        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }

        function calculateGrandTotal() {
            let total = 0;
            $('.product-entry').each(function() {
                const qty = parseFloat($(this).find('.input-qty').val()) || 0;
                const price = parseFloat($(this).find('.input-price').val()) || 0;
                const rowTotal = qty * price;
                $(this).find('.label-row-total').text(formatNumber(rowTotal));
                total += rowTotal;
            });
            labelGrandTotal.text(formatNumber(total));
        }

        // Add more product - Using delegated event for robustness
        $(document).on('click', '#addMoreProduct', function(e) {
            e.preventDefault();
            const content = templateNode.content ? templateNode.content.cloneNode(true) : $(templateNode.innerHTML);
            const newEntry = $(content).find('.product-entry').length ? $(content) : $('<div class="product-entry">').append(content);
            
            container.append(newEntry);
            const lastAdded = container.find('.product-entry').last();
            initSelect2(lastAdded.find('.select2-dynamic'));
            
            toggleRemoveButtons();
            calculateGrandTotal();
            updateAvailableProducts(); // Update states for the new row
        });

        // Remove product entry
        $(document).on('click', '.remove-entry-btn', function(e) {
            e.preventDefault();
            if ($('.product-entry').length > 1) {
                $(this).closest('.product-entry').remove();
                calculateGrandTotal();
                toggleRemoveButtons();
                updateAvailableProducts(); // Recalculate allowed products after removal
            }
        });

        function toggleRemoveButtons() {
            const entries = $('.product-entry');
            if (entries.length > 1) {
                $('.remove-entry-btn').show();
            } else {
                $('.remove-entry-btn').hide();
            }
        }

        // Listen for changes
        $(document).on('input', '.input-qty, .input-price', calculateGrandTotal);

        // Initial setup
        calculateGrandTotal();
        updateAvailableProducts();
    }

    // Dynamic library loader
    window.addEventListener('load', function() {
        // Verify jQuery exists (loaded from bundle)
        if (typeof jQuery !== 'undefined') {
            // Load Select2 JS dynamically after dependencies
            var select2Script = document.createElement('script');
            select2Script.src = "https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js";
            select2Script.onload = function() {
                // Now that Select2 is attached to the current jQuery, run our code
                initializePurchaseOrderModule();
            };
            document.head.appendChild(select2Script);
        } else {
            console.error("jQuery not found. Layout bundles might have failed to load.");
        }
    });
</script>


