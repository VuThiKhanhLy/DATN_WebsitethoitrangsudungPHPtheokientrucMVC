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
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
        }

        .variants-container {
            font-family: 'Outfit', sans-serif;
            color: var(--slate-800);
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header Style */
        .page-header {
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .page-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--slate-800);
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
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-transform: none !important;
            border: none;
        }
        .btn-indigo {
            background: var(--primary-indigo);
            color: white !important;
            box-shadow: 0 4px 10px rgba(79, 70, 229, 0.2);
        }
        .btn-indigo:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(79, 70, 229, 0.3);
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
        .btn-white {
            background: white;
            color: var(--slate-800) !important;
            border: 1px solid var(--slate-200);
        }
        .btn-white:hover {
            background: var(--slate-50);
            border-color: var(--slate-600);
        }
        .btn-success-premium {
            background: #10b981;
            color: white !important;
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2);
        }
        .btn-success-premium:hover {
            background: #059669;
            transform: translateY(-1px);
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
            color: var(--slate-800);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .card-body-custom {
            padding: 1.5rem;
        }

        /* Info Grid */
        .info-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--slate-600);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }
        .info-value {
            font-size: 1rem;
            font-weight: 500;
            color: var(--slate-800);
            background: var(--slate-50);
            padding: 0.75rem 1rem;
            border-radius: 8px;
            border: 1px solid var(--slate-200);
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
            letter-spacing: 0.05em;
            padding: 1rem 1.5rem;
            border-bottom: 2px solid var(--slate-200);
        }
        .table-premium tbody td {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--slate-100);
            vertical-align: middle;
        }
        .table-premium tr:last-child td {
            border-bottom: none;
        }

        .attr-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 0.75rem;
            background: var(--indigo-light);
            color: var(--primary-indigo);
            border-radius: 8px;
            font-weight: 400;
            font-size: 0.9rem;
            border: 1px solid rgba(79, 70, 229, 0.1);
            margin: 2px;
        }

        .color-circle {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 1px solid rgba(0,0,0,0.1);
        }

        /* Inputs in Table */
        .table-input {
            border-radius: 8px;
            border: 1px solid var(--slate-200);
            padding: 0.5rem 0.75rem;
            font-size: 0.9rem;
            font-weight: 400;
            transition: all 0.2s;
            flex: 1; /* Thay đổi width: 100% thành flex: 1 */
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
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            outline: none;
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

        .btn-delete-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            color: #ef4444;
            border: 1px solid #fee2e2;
            transition: all 0.2s;
        }
        .btn-delete-circle:hover {
            background: #ef4444;
            color: #fff;
            transform: scale(1.1);
        }

        .empty-state {
            padding: 3rem;
            text-align: center;
            color: var(--slate-600);
        }
    </style>

    <div class="body d-flex py-3 variants-container">
        <div class="container-xxl">
            <form method="post" enctype="multipart/form-data">
                
                <!-- HEADER SECTION -->
                <div class="page-header d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <a href="admin/product" class="btn-back-premium" title="Quay lại danh sách sản phẩm">
                            <i class="icofont-arrow-left"></i>
                        </a>
                        <div>
                            <h3 class="page-title">Biến thể Sản phẩm</h3>
                            <p class="page-subtitle">Quản lý các thuộc tính, giá và số lượng biến thể cho sản phẩm của bạn.</p>
                        </div>
                    </div>
                    <div class="header-actions d-flex gap-2">
                        <a href="admin/product" class="btn-premium btn-white px-4">Hủy bỏ</a>
                        <button type="submit" class="btn-premium btn-indigo px-4">
                            <i class="icofont-save"></i> Cập nhật biến thể
                        </button>
                    </div>
                </div>

                <!-- PRODUCT INFO CARD -->
                <div class="premium-card">
                    <div class="card-header-clean">
                        <h6 class="card-header-title">
                            <i class="icofont-info-circle text-primary"></i> Thông tin sản phẩm gốc
                        </h6>
                        <a href="admin/add-product-variants/<?= $dataProd['id'] ?>" class="btn-premium btn-success-premium">
                            <i class="icofont-plus"></i> Thêm biến thể mới
                        </a>
                    </div>
                    <div class="card-body-custom">
                        <div class="row g-4">
                            <div class="col-md-8">
                                <label class="info-label">Tên sản phẩm</label>
                                <div class="info-value"><?= $dataProd['title'] ?? 'N/A' ?></div>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <label class="info-label">Ngày tạo</label>
                                <div class="info-value"><?= date('d/m/Y', strtotime($dataProd['create_at'] ?? '')) ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- VARIANTS TABLE CARD -->
                <div class="premium-card">
                    <div class="card-header-clean">
                        <h6 class="card-header-title">
                            <i class="icofont-layers text-primary"></i> Các biến thể hiện tại
                        </h6>
                        <span class="badge bg-light text-dark"><?= count($dataProdVariants ?? []) ?> biến thể</span>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-premium align-middle">
                            <thead>
                                <tr>
                                    <th width="35%">Kết hợp thuộc tính</th>
                                    <th width="25%">Giá niêm yết</th>
                                    <th width="25%">Giá khuyến mãi</th>
                                    <th width="15%">Giảm giá</th>
                                    <th width="10%" class="text-center">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($dataProdVariants)) : ?>
                                    <tr>
                                        <td colspan="5">
                                            <div class="empty-state">
                                                <i class="icofont-layers-alt fs-2 mb-2 d-inline-block"></i>
                                                <p>Sản phẩm này chưa có biến thể nào.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else : ?>
                                    <?php foreach ($dataProdVariants as $item) : ?>
                                        <tr id="row-<?= $item['id'] ?>">
                                            <td>
                                                <input type="hidden" name="product_variants_id[]" value="<?= $item['id'] ?>">
                                                <div class="d-flex flex-wrap gap-1">
                                                    <?php 
                                                        $attrs = explode(',', $item['attribute_values']);
                                                        // Sắp xếp: Ưu tiên Màu sắc lên trước
                                                        usort($attrs, function($a, $b) {
                                                            $aIsColor = (strpos(mb_strtolower($a), 'màu') !== false || strpos(mb_strtolower($a), 'color') !== false);
                                                            $bIsColor = (strpos(mb_strtolower($b), 'màu') !== false || strpos(mb_strtolower($b), 'color') !== false);
                                                            if ($aIsColor && !$bIsColor) return -1;
                                                            if (!$aIsColor && $bIsColor) return 1;
                                                            return 0;
                                                        });

                                                        foreach($attrs as $attr): 
                                                            $attr = trim($attr);
                                                            $isColor = (strpos(mb_strtolower($attr), 'màu') !== false || strpos(mb_strtolower($attr), 'color') !== false);
                                                            $colorHex = $isColor ? mapVietnameseColor($attr) : '';
                                                    ?>
                                                        <span class="attr-tag">
                                                            <?php if($isColor && $colorHex !== $attr): ?>
                                                                <span class="color-circle" style="background-color: <?= $colorHex ?>"></span>
                                                            <?php endif; ?>
                                                            <?= $attr ?>
                                                        </span>
                                                    <?php endforeach; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="input-group flex-nowrap">
                                                    <input type="number" class="table-input price-input" oninput="calculateRowDiscount(this)" name="price_variant[]" value="<?= $item['price'] ?>" placeholder="Nhập giá">
                                                    <span class="input-group-text">đ</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="input-group flex-nowrap">
                                                    <?php 
                                                        $currentSalePrice = "";
                                                        if(isset($item['sale_price']) && $item['sale_price'] > 0) {
                                                            $currentSalePrice = $item['sale_price'];
                                                        } elseif(isset($item['discount']) && $item['discount'] > 0) {
                                                            $currentSalePrice = round($item['price'] - ($item['price'] * ($item['discount'] / 100)));
                                                        }
                                                    ?>
                                                    <input type="number" class="table-input sale-input" oninput="calculateRowDiscount(this)" name="sale_price_variant[]" value="<?= $currentSalePrice ?>" placeholder="Giá sale (nếu có)">
                                                    <span class="input-group-text">đ</span>
                                                </div>
                                                <input type="hidden" name="quantity_variant[]" value="<?= $item['quantity'] ?>">
                                                <input type="hidden" name="discount[]" value="<?= $item['discount'] ?>">
                                            </td>
                                            <td>
                                                <?php 
                                                    $discountClass = 'no-discount';
                                                    $discountText = '0%';
                                                    if ($item['discount'] > 0) {
                                                        if ($item['discount'] >= 50) {
                                                            $discountClass = 'super-discount';
                                                            $discountText = '-' . $item['discount'] . '%';
                                                        } else {
                                                            $discountClass = 'has-discount';
                                                            $discountText = '-' . $item['discount'] . '%';
                                                        }
                                                    }
                                                ?>
                                                <span class="badge-discount <?= $discountClass ?>">
                                                    <?php if($discountClass != 'no-discount'): ?><i class="icofont-sale-discount"></i><?php endif; ?>
                                                    <?= $discountText ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center">
                                                    <button type="button" 
                                                            onclick="handleConfirm('admin/delete-product-variant/<?= $dataProd['id'] ?>/<?= $item['id'] ?>')" 
                                                            class="btn-delete-circle"
                                                            title="Xóa biến thể">
                                                        <i class="icofont-ui-delete"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <script>
        function calculateRowDiscount(input) {
            const row = input.closest('tr');
            const price = parseFloat(row.querySelector('.price-input').value) || 0;
            const salePrice = parseFloat(row.querySelector('.sale-input').value) || 0;
            const badge = row.querySelector('.badge-discount');
            const saleInput = row.querySelector('.sale-input');
            
            saleInput.classList.remove('is-invalid');
            badge.classList.remove('warning-discount', 'has-discount', 'super-discount', 'no-discount');

            if (price > 0 && salePrice > 0) {
                if (salePrice > price) {
                    badge.innerHTML = `<i class="icofont-warning-alt"></i> Lỗi giá`;
                    badge.classList.add('warning-discount');
                    saleInput.classList.add('is-invalid');
                } else if (salePrice < price) {
                    const discount = Math.round(((price - salePrice) / price) * 100);
                    badge.innerHTML = `<i class="icofont-sale-discount"></i> -${discount}%`;
                    
                    if (discount >= 50) {
                        badge.classList.add('super-discount');
                    } else {
                        badge.classList.add('has-discount');
                    }
                } else {
                    badge.innerHTML = '0%';
                    badge.classList.add('no-discount');
                }
            } else {
                badge.innerHTML = '0%';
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
