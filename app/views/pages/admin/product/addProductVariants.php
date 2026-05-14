<?php
function mapVietnameseColor($name) {
    if (strpos($name, '#') === 0) return $name;
    
    $name = mb_strtolower($name, 'UTF-8');
    $name = str_replace(['màu ', 'màu sắc '], '', $name);
    $name = trim($name);
    
    $colorMap = [
        'đỏ' => '#FF0000',
        'xanh lá' => '#00FF00',
        'xanh dương' => '#4169E1',
        'xanh lam' => '#0000FF',
        'vàng' => '#FFFF00',
        'trắng' => '#FFFFFF',
        'đen' => '#000000',
        'hồng' => '#FFC0CB',
        'tím' => '#800080',
        'cam' => '#FFA500',
        'xám' => '#808080',
        'nâu' => '#A52A2A',
        'bạc' => '#C0C0C0',
        'ghi' => '#808080',
        'trắng ngà' => '#FFFDD0',
        'titan xanh' => '#4682B4',
        'titan đen' => '#2F4F4F',
        'titan tự nhiên' => '#BEBEBE',
        'titan trắng' => '#F5F5F5'
    ];
    
    return $colorMap[$name] ?? $name;
}
?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap');

        :root {
            --primary-indigo: #4f46e5;
            --primary-hover: #4338ca;
            --indigo-light: #eef2ff;
            --slate-50: #f8fafc;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-600: #475569;
            --slate-800: #1e293b;
            --radius-xl: 16px;
            --radius-lg: 12px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.1);
        }

        .add-variants-container {
            font-family: 'Outfit', sans-serif;
            color: var(--slate-800);
            max-width: 1200px;
            margin: 0 auto;
        }

        .btn-back-premium {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: white;
            border: 1px solid var(--slate-200);
            border-radius: 10px;
            color: var(--slate-800);
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-back-premium:hover {
            background: var(--slate-50);
            color: var(--primary-indigo);
            border-color: #cbd5e1;
            transform: translateX(-3px);
        }
        
        .page-header {
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .page-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.025em;
        }
        .page-subtitle {
            color: var(--slate-600);
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        /* Buttons */
        .btn-premium {
            padding: 0.625rem 1.25rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-transform: none !important;
            border: none;
        }
        .btn-indigo {
            background: var(--primary-indigo);
            color: white !important;
        }
        .btn-indigo:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }
        .btn-white {
            background: white;
            color: var(--slate-800) !important;
            border: 1px solid var(--slate-200);
        }
        .btn-white:hover {
            background: var(--slate-50);
        }
        .btn-secondary-premium {
            background: var(--slate-600);
            color: white !important;
        }

        /* Cards */
        .premium-card {
            background: white;
            border-radius: var(--radius-xl);
            border: 1px solid var(--slate-200);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            margin-bottom: 1.5rem;
        }
        .card-header-clean {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--slate-100);
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-header-title {
            font-weight: 600;
            font-size: 1.1rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .card-body-custom {
            padding: 1.5rem;
        }

        /* Attribute Selection */
        .attribute-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }
        .attribute-card {
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            border-radius: var(--radius-lg);
            padding: 1.25rem;
        }
        .attribute-name {
            font-weight: 700;
            font-size: 0.95rem;
            margin-bottom: 1rem;
            color: var(--slate-800);
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--slate-200);
        }
        .value-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
        }
        .modern-radio {
            position: relative;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            padding: 0.5rem 1rem;
            background: white;
            border: 1px solid var(--slate-200);
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        .modern-radio:hover {
            border-color: var(--primary-indigo);
            background: var(--indigo-light);
        }
        .modern-radio input {
            position: absolute;
            opacity: 0;
            cursor: pointer;
        }
        .modern-radio.selected {
            background: var(--primary-indigo);
            color: white;
            border-color: var(--primary-indigo);
            box-shadow: 0 4px 6px rgba(79, 70, 229, 0.2);
        }

        .color-dot {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            border: 1px solid rgba(0,0,0,0.1);
            display: inline-block;
        }

        /* Table Style */
        .table-premium {
            margin-bottom: 0;
        }
        .table-premium thead th {
            background: var(--slate-50);
            color: var(--slate-600);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            padding: 1rem 1.5rem;
            border-bottom: 2px solid var(--slate-200);
        }
        .table-premium tbody td {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--slate-100);
            vertical-align: middle;
        }

        .table-input {
            border-radius: 8px;
            border: 1px solid var(--slate-200);
            padding: 0.5rem 0.75rem;
            width: 100%;
            flex: 1;
        }
        .badge-discount {
            padding: 0.35rem 0.65rem;
            border-radius: 6px;
            font-weight: 700;
            font-size: 0.75rem;
            display: inline-block;
            transition: all 0.3s;
        }
        .badge-discount.has-discount {
            background: #fee2e2;
            color: #ef4444;
        }
        .badge-discount.super-discount {
            background: #dcfce7;
            color: #16a34a;
        }
        .badge-discount.no-discount {
            background: #f1f5f9;
            color: #94a3b8;
        }
        .badge-discount.warning-discount {
            background: #fff7ed;
            color: #f97316;
            border: 1px solid #ffedd5;
        }
        .badge-discount i {
            font-size: 0.7rem;
            margin-right: 2px;
        }
        .table-input.is-invalid {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
        }
        .input-group > .table-input {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }
        .input-group > .input-group-text {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
            border-left: none;
            background: white;
            border: 1px solid var(--slate-200);
            font-size: 0.9rem;
            color: var(--slate-600);
        }
        .table-input:focus {
            border-color: var(--primary-indigo);
            outline: none;
        }

        .empty-state {
            padding: 2.5rem;
            text-align: center;
            color: var(--slate-600);
            font-style: italic;
        }
    </style>

    <div class="body d-flex py-3 add-variants-container">
        <div class="container-xxl">
            <form method="post" enctype="multipart/form-data">
                
                <!-- HEADER -->
                <div class="page-header">
                    <div class="d-flex align-items-center gap-3">
                        <a href="admin/product-variants/<?= $dataProd['id'] ?>" class="btn-back-premium" title="Quay lại">
                            <i class="icofont-arrow-left"></i>
                        </a>
                        <div>
                            <h3 class="page-title">Thêm Biến thể mới</h3>
                            <p class="page-subtitle">Chọn các thuộc tính cần thiết để tự động tạo ra các phiên bản sản phẩm khác nhau.</p>
                        </div>
                    </div>
                    <div class="header-actions d-flex gap-2">
                        <a href="admin/product-variants/<?= $dataProd['id'] ?>" class="btn-premium btn-white px-4">Hủy bỏ</a>
                        <button type="submit" class="btn-premium btn-indigo px-4">
                            <i class="icofont-save"></i> Lưu biến thể
                        </button>
                    </div>
                </div>

                <!-- INFO CARD -->
                <div class="premium-card">
                    <div class="card-header-clean">
                        <h6 class="card-header-title">Thông tin sản phẩm</h6>
                    </div>
                    <div class="card-body-custom">
                        <div class="row g-4">
                            <div class="col-md-9">
                                <label class="form-label text-muted small fw-bold text-uppercase">Tên sản phẩm</label>
                                <div class="fw-bold fs-6"><?= $dataProd['title'] ?? 'N/A' ?></div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label text-muted small fw-bold text-uppercase">Ngày đăng</label>
                                <div class="fw-bold fs-6"><?= date('d/m/Y', strtotime($dataProd['create_at'] ?? '')) ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ATTRIBUTE CARD -->
                <div class="premium-card">
                    <div class="card-header-clean">
                        <h6 class="card-header-title">Chọn thuộc tính để tạo kết hợp</h6>
                    </div>
                    <div class="card-body-custom">
                        <div class="attribute-grid">
                            <?php foreach ($attributeData as $attributeItem) : ?>
                                <div class="attribute-card">
                                    <div class="attribute-name"><?= $attributeItem['display_name'] ?></div>
                                    <div class="value-list">
                                        <?php foreach ($attributeValueData as $attributeValueItem) : ?>
                                            <?php if ($attributeItem['id'] == $attributeValueItem['attribute_id']) : ?>
                                                <?php 
                                                    $isColor = (strpos(mb_strtolower($attributeItem['display_name']), 'màu') !== false);
                                                    $colorHex = $isColor ? mapVietnameseColor($attributeValueItem['value_name']) : '';
                                                ?>
                                                <label class="modern-radio">
                                                    <input type="checkbox" 
                                                           class="attr-checkbox"
                                                           data-group-id="<?= $attributeItem['id'] ?>"
                                                           data-group-name="<?= $attributeItem['display_name'] ?>"
                                                           data-color="<?= $colorHex ?>"
                                                           value="<?= $attributeItem['id'] . '-' . $attributeValueItem['id'] . ' (' . $attributeValueItem['value_name'] . ') ' ?>">
                                                    
                                                    <?php if($isColor && $colorHex !== $attributeValueItem['value_name']): ?>
                                                        <span class="color-dot me-2" style="background-color: <?= $colorHex ?>"></span>
                                                    <?php endif; ?>
                                                    
                                                    <?= $attributeValueItem['value_name'] ?>
                                                </label>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                            <button id="add-variant" class="btn-premium btn-secondary-premium" type="button">
                                <i class="icofont-magic"></i> Tạo ra bộ biến thể này
                            </button>
                        </div>
                    </div>
                </div>

                <!-- VARIANTS GENERATED CARD -->
                <div class="premium-card">
                    <div class="card-header-clean d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h6 class="card-header-title mb-0">Các biến thể đã tạo</h6>

                        <!-- Bulk Setup -->
                        <div class="bulk-setup-group d-flex align-items-center gap-2 p-1 bg-light rounded-2 border">
                            <span class="small fw-bold text-muted"><i class="icofont-lightning-ray text-warning"></i> Set nhanh:</span>
                            <div class="input-group input-group-sm" style="max-width: 130px;">
                                <input type="number" id="bulk-price" class="form-control" placeholder="Giá gốc">
                            </div>
                            <div class="input-group input-group-sm" style="max-width: 130px;">
                                <input type="number" id="bulk-sale-price" class="form-control" placeholder="Giá sale">
                            </div>
                            <button type="button" class="btn btn-sm btn-primary px-2" onclick="applyBulkPrice()">Áp dụng</button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-premium align-middle">
                            <thead>
                                <tr>
                                    <th width="35%">Kết hợp thuộc tính</th>
                                    <th width="20%">Giá bán</th>
                                    <th width="20%">Giá khuyến mãi</th>
                                    <th width="15%">Giảm giá</th>
                                    <th width="10%" class="text-center">Xóa</th>
                                </tr>
                            </thead>
                            <tbody id="form-variant">
                                <tr id="no-variant-row">
                                    <td colspan="5">
                                        <div class="empty-state">Chưa có tổ hợp biến thể nào được tạo..</div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <script>
        // Cố định đối tượng Toast để dùng chung
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });

        // Danh sách các biến thể đã tồn tại trong hệ thống
        const existingVariants = <?= json_encode($existingCombos ?? []) ?>;

        // Xử lý thay đổi trạng thái checkbox để cập nhật UI
        $(document).on('change', '.attr-checkbox', function() {
            const $label = $(this).closest('.modern-radio');
            if (this.checked) {
                $label.addClass('selected');
            } else {
                $label.removeClass('selected');
            }
        });

        let itemCounter = 1;
        $('#add-variant').click(() => {
            const noVariantRow = document.getElementById('no-variant-row');
            let selectedInputs = $('.attr-checkbox:checked');
            
            if (selectedInputs.length === 0) {
                Swal.fire('Lỗi', 'Vui lòng chọn ít nhất một thuộc tính.', 'error');
                return;
            }

            let groups = {};
            selectedInputs.each(function() {
                let groupId = $(this).data('group-id');
                if (!groups[groupId]) groups[groupId] = [];
                groups[groupId].push({
                    val: $(this).val(),
                    color: $(this).data('color')
                });
            });

            let groupKeys = Object.keys(groups);
            let combinations = [[]];

            for (let key of groupKeys) {
                let nextCombinations = [];
                for (let combo of combinations) {
                    for (let item of groups[key]) {
                        nextCombinations.push(combo.concat(item));
                    }
                }
                combinations = nextCombinations;
            }

            if (combinations.length > 0 && noVariantRow) {
                noVariantRow.style.display = 'none';
            }

            let addedCount = 0;
            let skippedCount = 0;

            combinations.forEach(combo => {
                // Sắp xếp các thành phần của combo theo ID thuộc tính để đảm bảo nhất quán khi so sánh
                combo.sort((a, b) => {
                    let aId = parseInt(a.val.split('-')[0]);
                    let bId = parseInt(b.val.split('-')[0]);
                    return aId - bId;
                });

                let attributeValues = combo.map(item => item.val.match(/\d+-\d+/g)[0]).join(', ');
                
                // Kiểm tra xem tổ hợp này đã tồn tại trong DB chưa
                if (existingVariants.includes(attributeValues)) {
                    skippedCount++;
                    return; // Bỏ qua nếu đã tồn tại
                }

                // Kiểm tra xem tổ hợp này đã có trong bảng tạm chưa (tránh tạo 2 lần trong cùng 1 phiên)
                let isAlreadyInTable = false;
                $('input[name="attribute[]"]').each(function() {
                    if ($(this).val() === attributeValues) isAlreadyInTable = true;
                });
                
                if(isAlreadyInTable) {
                    skippedCount++;
                    return;
                }

                // Sắp xếp lại để hiển thị (Màu lên trước)
                let displayCombo = [...combo].sort((a, b) => {
                    let aIsColor = a.val.toLowerCase().includes('màu');
                    let bIsColor = b.val.toLowerCase().includes('màu');
                    if (aIsColor && !bIsColor) return -1;
                    if (!aIsColor && bIsColor) return 1;
                    return 0;
                });

                // Hiển thị tên kèm chấm màu nếu có
                let displayHtml = displayCombo.map(item => {
                    let name = item.val.match(/\(\s*([^)]+?)\s*\)/g)[0].replace(/[()]/g, '');
                    if(item.color && item.color !== name) {
                        return `<span class="color-dot me-2" style="background-color: ${item.color}"></span>${name}`;
                    }
                    return name;
                }).join(', ');

                const newVariantHtml = `
                    <tr id="variant-row-${itemCounter}" class="animate__animated animate__fadeIn">
                        <td>
                            <input type="hidden" name="attribute[]" value="${attributeValues}">
                            <div style="background: var(--indigo-light); color: var(--primary-indigo); padding: 0.5rem 1rem; border-radius: 8px; font-weight: 600; display: flex; align-items: center;">
                                ${displayHtml}
                            </div>
                        </td>
                        <td>
                            <div class="input-group flex-nowrap">
                                <input type="number" class="table-input price-input" oninput="calculateRowDiscount(this)" name="price_variant[]" placeholder="0">
                                <span class="input-group-text">đ</span>
                            </div>
                        </td>
                        <td>
                            <div class="input-group flex-nowrap">
                                <input type="number" class="table-input sale-input" oninput="calculateRowDiscount(this)" name="sale_price_variant[]" placeholder="Giá sale (nếu có)">
                                <span class="input-group-text">đ</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge-discount no-discount">0%</span>
                        </td>
                        <td class="text-center">
                            <button type="button" onclick="delItemVariant('variant-row-${itemCounter}')" class="btn btn-outline-danger border-0">
                                <i class="icofont-ui-delete"></i>
                            </button>
                        </td>
                    </tr>
                `;
                
                $('#form-variant').append(newVariantHtml);
                itemCounter++;
                addedCount++;
            });
            
            if (addedCount === 0 && skippedCount > 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Biến thể đã tồn tại',
                    text: 'Tất cả các tổ hợp bạn chọn đều đã có trong danh sách biến thể của sản phẩm này.',
                    confirmButtonColor: '#4f46e5'
                });
            }
        });


        function applyBulkPrice() {
            const price = $('#bulk-price').val();
            const salePrice = $('#bulk-sale-price').val();
            
            if (!price && !salePrice) {
                Swal.fire('Thông báo', 'Vui lòng nhập ít nhất một loại giá để áp dụng!', 'warning');
                return;
            }

            const variants = $('#form-variant tr:not(#no-variant-row)');
            if (variants.length === 0) {
                Swal.fire('Thông báo', 'Vui lòng tạo tổ hợp trước khi áp dụng giá!', 'info');
                return;
            }

            if (price) {
                $('.price-input').val(price);
            }
            if (salePrice) {
                $('.sale-input').val(salePrice);
            }

            // Cập nhật lại phần trăm giảm giá cho tất cả các dòng
            $('.price-input').each(function() {
                calculateRowDiscount(this);
            });

            Toast.fire({
                icon: 'success',
                title: `Đã áp dụng giá cho ${variants.length} biến thể.`
            });
        }

        const delItemVariant = (id) => {
            $(`#${id}`).remove();
            if ($('#form-variant tr:not(#no-variant-row)').length === 0) {
                $('#no-variant-row').show();
            }
        }

        function calculateRowDiscount(input) {
            const row = input.closest('tr');
            const price = parseFloat(row.querySelector('.price-input').value) || 0;
            const salePrice = parseFloat(row.querySelector('.sale-input').value) || 0;
            const badge = row.querySelector('.badge-discount');
            
            if (price > 0 && salePrice > 0) {
                if (salePrice > price) {
                    badge.innerHTML = `<i class="icofont-warning-alt"></i> Lỗi giá`;
                    badge.classList.add('warning-discount');
                } else if (salePrice < price) {
                    const discount = Math.round(((price - salePrice) / price) * 100);
                    badge.innerHTML = `<i class="icofont-sale-discount"></i> -${discount}%`;
                    
                    if (discount >= 50) {
                        badge.classList.remove('has-discount', 'no-discount');
                        badge.classList.add('super-discount');
                    } else {
                        badge.classList.remove('super-discount', 'no-discount');
                        badge.classList.add('has-discount');
                    }
                } else {
                    badge.innerHTML = '0%';
                    badge.classList.remove('super-discount', 'has-discount');
                    badge.classList.add('no-discount');
                }
            } else {
                badge.innerHTML = '0%';
                badge.classList.remove('super-discount', 'has-discount', 'warning-discount');
                badge.classList.add('no-discount');
            }
        }

        document.querySelector('form').addEventListener('submit', function(e) {
            const invalidInputs = document.querySelectorAll('.table-input.is-invalid');
            if (invalidInputs.length > 0) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi nhập liệu',
                    text: 'Có biến thể đang có giá khuyến mãi lớn hơn giá niêm yết. Vui lòng kiểm tra lại!',
                    confirmButtonColor: '#4f46e5'
                });
            }
        });
    </script>
