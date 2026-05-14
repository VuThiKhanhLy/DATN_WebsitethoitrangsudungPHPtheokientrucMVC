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
        'titan trắng' => '#F5F5F5',
        'màu vàng nhạt' => '#FFFACD'
    ];
    
    return $colorMap[$name] ?? $name;
}
?>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap');

    /* ============================================================
       ADD PRODUCT - Premium Modern Styling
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
        --radius: 16px;
    }

    .add-product-wrapper { padding: 2rem 0; }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2.5rem;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .header-info { display: flex; align-items: center; gap: 1.25rem; }

    .page-title-group h1 {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-main);
        margin: 0;
        letter-spacing: -0.02em;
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

    .card-body-premium { padding: 1.5rem 1.75rem 1.75rem; }

    .input-premium, .select-premium, .textarea-premium {
        width: 100%;
        padding: 0.75rem 1.25rem;
        font-size: 0.9375rem;
        background-color: var(--bg-light);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        color: var(--text-main);
        transition: all 0.3s;
    }

    .input-premium:focus {
        background-color: var(--bg-white);
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 4px rgba(93, 63, 211, 0.1);
    }

    .label-premium {
        display: block;
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--text-muted);
        margin-bottom: 0.5rem;
    }

    .btn-save-premium {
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
    }

    .btn-save-premium:hover {
        background: var(--primary-hover);
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(93, 63, 211, 0.3);
    }

    .btn-cancel-premium {
        background: white;
        color: var(--text-main);
        border: 1px solid var(--border-color);
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s;
    }

    .btn-cancel-premium:hover { background: var(--bg-light); }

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
    }

    /* Attribute styling */
    .attribute-group {
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 1rem;
        background: var(--bg-light);
    }

    /* Custom Radio Cards for Status */
    .status-cards {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
    }

    .status-card {
        position: relative;
        border: 2px solid var(--border-color);
        border-radius: var(--radius);
        padding: 1rem;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        background: var(--bg-white);
    }

    .status-card:hover {
        border-color: var(--primary-color);
        background-color: rgba(93, 63, 211, 0.02);
    }

    .status-card input[type="radio"] {
        position: absolute;
        opacity: 0;
    }

    .status-card .radio-indicator {
        width: 18px;
        height: 18px;
        border: 2px solid var(--border-color);
        border-radius: 50%;
        margin-top: 3px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.2s;
    }

    .status-card input[type="radio"]:checked + .radio-indicator {
        border-color: var(--primary-color);
    }

    .status-card input[type="radio"]:checked + .radio-indicator::after {
        content: '';
        width: 10px;
        height: 10px;
        background: var(--primary-color);
        border-radius: 50%;
    }

    .status-card.selected {
        border-color: var(--primary-color);
        background-color: rgba(93, 63, 211, 0.05);
    }

    .status-info h5 {
        font-size: 0.9375rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
        color: var(--text-main);
    }

    .status-info p {
        font-size: 0.8rem;
        color: var(--text-muted);
        margin: 0;
        line-height: 1.4;
    }

    .premium-icon-box {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f1f5f9;
        border-radius: 10px;
        color: var(--text-muted);
        margin-bottom: 0.5rem;
        font-size: 1.1rem;
    }

    /* Modern Upload Zone */
    .upload-zone-premium {
        width: 100%;
        border: 2px dashed var(--border-color);
        border-radius: 12px;
        background: var(--bg-light);
        padding: 2.5rem 2rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }

    .upload-zone-premium:hover {
        border-color: var(--primary-color);
        background: rgba(93, 63, 211, 0.02);
    }

    .upload-zone-premium.has-image {
        padding: 0.5rem;
        aspect-ratio: 1;
        border-style: solid;
        border-color: var(--border-color);
        cursor: default;
    }

    .btn-remove-thumb, .btn-remove-image {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 28px;
        height: 28px;
        background: #ef4444;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 20;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        transition: all 0.2s;
        border: none;
    }

    .btn-remove-thumb:hover, .btn-remove-image:hover {
        background: #dc2626;
        transform: scale(1.1);
        color: white;
    }
    
    .gallery-item .btn-remove-image {
        top: 4px;
        right: 4px;
        width: 20px;
        height: 20px;
        font-size: 10px;
    }

    .upload-icon-box {
        color: var(--text-muted);
    }

    .upload-icon-box i {
        font-size: 2.5rem;
        margin-bottom: 0.75rem;
        display: block;
    }

    .upload-icon-box span {
        display: block;
        font-weight: 600;
        font-size: 0.875rem;
        color: var(--text-main);
        margin-bottom: 0.25rem;
    }

    .upload-icon-box small {
        color: var(--text-muted);
        font-size: 0.75rem;
    }

    .preview-img-full {
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 8px;
    }

    .gallery-grid-premium {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }

    .gallery-item {
        width: 110px;
        height: 110px;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        position: relative;
        overflow: hidden;
        background: var(--bg-white);
        padding: 0.25rem;
        box-shadow: var(--shadow-sm);
    }

    .gallery-item img {
        width: 100%;
        height: 100%;
        border-radius: 8px;
        object-fit: contain;
    }

    .add-gallery-item-premium {
        width: 110px;
        height: 110px;
        border: 2px dashed var(--border-color);
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        background: var(--bg-white);
        color: var(--text-muted);
    }

    .add-gallery-item-premium:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
        background: rgba(93, 63, 211, 0.02);
    }

    .add-gallery-item-premium i {
        font-size: 1.5rem;
        margin-bottom: 4px;
    }

    .add-gallery-item-premium span {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }

    /* Table Premium Styles synced with product-variants */
    .table-premium { 
        margin-bottom: 0; 
        font-family: 'Outfit', sans-serif;
    }
    .table-premium thead th {
        background: #f8fafc;
        color: #475569;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        border-top: none;
    }
    .table-premium tbody td {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        color: #1e293b;
    }
    .table-premium tr:last-child td { border-bottom: none; }
    
    .attr-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.4rem 0.75rem;
        background: #eef2ff;
        color: #4f46e5;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.875rem;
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
        border: 1px solid #e2e8f0;
        padding: 0.625rem 0.875rem;
        font-size: 0.9375rem;
        font-weight: 500;
        transition: all 0.2s;
        flex: 1;
        width: 100%;
        min-width: 0;
        background: #fff;
    }
    .input-group > .table-input {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }
    .input-group > .input-group-text {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
        border-left: none;
        background: #fff;
        border: 1px solid #e2e8f0;
        font-size: 0.9rem;
        color: #64748b;
        padding: 0 0.875rem;
    }
    .table-input:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        outline: none;
    }
    .table-input.is-invalid {
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
    }

    .badge-discount {
        padding: 0.35rem 0.65rem;
        border-radius: 6px;
        font-weight: 700;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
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
    }

    .btn-delete-circle {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        color: #ef4444;
        border: 1px solid #fee2e2;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }
    .btn-delete-circle:hover {
        background: #ef4444;
        color: #fff;
        border-color: #ef4444;
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
    }

    /* Color Dot for Selection */
    .color-dot {
        display: inline-block;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        margin-right: 6px;
        border: 1px solid rgba(0,0,0,0.15);
        vertical-align: middle;
        margin-top: -2px;
    }
    .form-check-label {
        display: flex;
        align-items: center;
        cursor: pointer;
    }
    .form-check-input {
        cursor: pointer;
    }
    .form-check {
        padding-left: 1.75rem;
        margin-bottom: 0.5rem;
    }

    /* Custom button for variant creation */
    .btn-create-variant {
        background-color: #e0f2fe;
        color: #0369a1 !important;
        border: 1px solid #bae6fd;
        padding: 0.5rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .btn-create-variant:hover {
        background-color: #0369a1;
        color: #ffffff !important;
        border-color: #0369a1;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(3, 105, 161, 0.2);
    }
</style>

<div class="add-product-wrapper">
    <div class="container-xxl">
        <form method="post" enctype="multipart/form-data">
            <!-- Header -->
            <header class="page-header">
                <div class="header-info">
                    <a href="admin/product" class="btn-back-premium">
                        <i class="icofont-arrow-left"></i>
                    </a>
                    <div class="page-title-group">
                        <h1>Thêm sản phẩm mới</h1>
                        <p class="text-muted small mt-1">Điền đầy đủ các thông tin để tạo sản phẩm mới trong hệ thống.</p>
                    </div>
                </div>
                <div class="header-actions d-flex gap-2">
                    <a href="admin/product" class="btn-cancel-premium">Hủy bỏ</a>
                    <button type="submit" class="btn-save-premium">
                        <i class="icofont-save"></i> Lưu sản phẩm
                    </button>
                </div>
            </header>

            <div class="row g-4">
                <!-- Left Column -->
                <div class="col-lg-8">
                    <!-- General Info -->
                    <div class="premium-card">
                        <div class="card-header-premium">
                            <h2 class="card-title-premium">Thông tin cơ bản</h2>
                        </div>
                        <div class="card-body-premium">
                            <div class="mb-4">
                                <label class="label-premium">Tên sản phẩm <span class="text-danger">*</span></label>
                                <input type="text" name="title" value="<?= $dataValueOld['title'] ?? '' ?>" class="input-premium" placeholder="Nhập tên sản phẩm..." required>
                            </div>
                            <div class="mb-4">
                                <label class="label-premium">Mô tả ngắn</label>
                                <textarea name="short_description" id="short_description" class="textarea-premium" rows="3" placeholder="Tóm tắt về sản phẩm..." style="resize: none; overflow: hidden; min-height: 100px;"><?= $dataValueOld['short_description'] ?? '' ?></textarea>
                            </div>
                            <div class="mb-0">
                                <label class="label-premium">Mô tả chi tiết</label>
                                <textarea id="editor" name="description" class="form-control">
                                    <?php if (empty($dataValueOld['description'])): ?>
                                        <h1>Viết mô tả ở đây..</h1>
                                    <?php endif; ?>
                                    <?= $dataValueOld['description'] ?? '' ?>
                                </textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Attributes & Variants Selection -->
                    <div class="premium-card">
                        <div class="card-header-premium">
                            <h2 class="card-title-premium">Thuộc tính & Biến thể</h2>
                        </div>
                        <div class="card-body-premium">
                            <div class="row g-3">
                                <?php foreach ($attributeData as $attributeItem): ?>
                                    <div class="col-md-6 mb-3 product-variant">
                                        <div class="attribute-group h-100">
                                            <label class="label-premium text-primary mb-2">
                                                <?= $attributeItem['name'] . ' (' . $attributeItem['display_name'] . ')' ?>
                                            </label>
                                            <div class="d-flex flex-wrap gap-x-4 gap-y-2">
                                                <?php foreach ($attributeValueData as $attributeValueItem): ?>
                                                    <?php if ($attributeItem['id'] == $attributeValueItem['attribute_id']): ?>
                                                        <div class="form-check" style="min-width: 140px;">
                                                            <input class="form-check-input attr-checkbox" 
                                                                   name="attribute_id_<?= $attributeItem['name'] ?>[]" 
                                                                   type="checkbox" 
                                                                   data-group="<?= $attributeItem['name'] ?>"
                                                                   data-id-pair="<?= $attributeItem['id'] . '-' . $attributeValueItem['id'] ?>"
                                                                   data-full-name="<?= $attributeValueItem['value_name'] ?>"
                                                                   value="<?= $attributeItem['id'] . '-' . $attributeValueItem['id'] . ' (' . $attributeValueItem['value_name'] . ') ' ?>" 
                                                                   id="attr_<?= $attributeValueItem['id'] ?>">
                                                            <label class="form-check-label small" for="attr_<?= $attributeValueItem['id'] ?>">
                                                                <?php 
                                                                    $attrNameLower = mb_strtolower($attributeItem['name'], 'UTF-8');
                                                                    if (strpos($attrNameLower, 'màu') !== false || strpos($attrNameLower, 'color') !== false): 
                                                                        $hex = mapVietnameseColor($attributeValueItem['value_name']);
                                                                ?>
                                                                    <span class="color-dot" style="background-color: <?= $hex ?>"></span>
                                                                <?php endif; ?>
                                                                <?= $attributeValueItem['value_name'] ?>
                                                            </label>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                             <div class="mt-3 d-flex justify-content-end">
                                 <button id="add-variant" class="btn-create-variant" type="button">
                                     <i class="icofont-plus"></i> Tạo ra biến thể
                                 </button>
                             </div>
                        </div>
                    </div>

                    <!-- Variants Table -->
                    <div class="premium-card">
                        <div class="card-header-premium d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <h2 class="card-title-premium mb-0">Danh sách biến thể đã tạo</h2>
                            
                            <!-- Bulk Setup -->
                            <div class="bulk-setup-group d-flex align-items-center gap-2 p-2 bg-light rounded-3 border">
                                <span class="small fw-bold text-muted me-1"><i class="icofont-lightning-ray text-warning"></i> Set nhanh:</span>
                                <div class="input-group input-group-sm" style="max-width: 150px;">
                                    <input type="number" id="bulk-price" class="form-control" placeholder="Giá gốc">
                                    <span class="input-group-text">đ</span>
                                </div>
                                <div class="input-group input-group-sm" style="max-width: 150px;">
                                    <input type="number" id="bulk-sale-price" class="form-control" placeholder="Giá sale">
                                    <span class="input-group-text">đ</span>
                                </div>
                                <button type="button" class="btn btn-sm btn-primary px-3" onclick="applyBulkPrice()">Áp dụng</button>
                            </div>
                        </div>
                        <div class="card-body-premium p-0">
                            <div class="table-responsive">
                                <table class="table table-premium align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th width="30%">KẾT HỢP THUỘC TÍNH</th>
                                            <th width="30%">GIÁ GỐC</th>
                                            <th width="30%">GIÁ KHUYẾN MÃI</th>
                                            <th width="10%" class="text-center">THAO TÁC</th>
                                        </tr>
                                    </thead>
                                    <tbody id="form-variant">
                                        <tr>
                                            <td id="no-variant" colspan="4" class="text-center py-4 text-muted small">Chưa có biến thể..</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Product Gallery -->
                    <div class="premium-card">
                        <div class="card-header-premium">
                            <h2 class="card-title-premium">Hình ảnh bổ sung (Gallery)</h2>
                        </div>
                        <div class="card-body-premium">
                            <label class="label-premium">Hình ảnh sản phẩm (Gallery)</label>
                            <input type="file" id="galleryInput" name="images[]" multiple hidden onchange="previewGallery(this)">
                            
                            <div class="gallery-grid-premium p-3" style="background: var(--bg-light); border-radius: 12px; min-height: 120px;">
                                <div id="gallery-preview-container" style="display: contents;">
                                    <!-- Previews will be injected here -->
                                </div>

                                <div class="add-gallery-item-premium" onclick="document.getElementById('galleryInput').click()">
                                    <i class="icofont-plus"></i>
                                    <span>Thêm ảnh</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-4">
                    <!-- Status & Categorization -->
                    <div class="premium-card">
                        <div class="card-header-premium">
                            <h2 class="card-title-premium">Trạng thái & Phân loại</h2>
                        </div>
                        <div class="card-body-premium">
                            <div class="mb-4">
                                <label class="label-premium">Trạng thái hiển thị</label>
                                <div class="status-cards mt-2">
                                    <label class="status-card" id="labelPublic">
                                        <input type="radio" name="status" value="1" id="public" checked onchange="updateStatusUI()">
                                        <div class="radio-indicator"></div>
                                        <div class="status-info">
                                            <h5>Công khai</h5>
                                            <p>Khách hàng có thể thấy và tìm kiếm sản phẩm này trên website.</p>
                                        </div>
                                    </label>
                                    <label class="status-card" id="labelHidden">
                                        <input type="radio" name="status" value="0" id="hidden" onchange="updateStatusUI()">
                                        <div class="radio-indicator"></div>
                                        <div class="status-info">
                                            <h5>Bản nháp</h5>
                                            <p>Tạm thời ẩn sản phẩm khỏi cửa hàng, chỉ quản trị viên mới thấy.</p>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="label-premium">Danh mục <span class="text-danger">*</span></label>
                                <select class="select-premium" name="cate_id" required>
                                    <?php foreach ($cateData as $cate): ?>
                                        <option value="<?= $cate['id'] ?>" <?= ($dataValueOld['cate_id'] ?? '') == $cate['id'] ? 'selected' : '' ?>>
                                            <?= $cate['name'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-0">
                                <label class="label-premium">Thương hiệu <span class="text-danger">*</span></label>
                                <select class="select-premium" name="brand_id" required>
                                    <?php foreach ($brandData as $brand): ?>
                                        <option value="<?= $brand['id'] ?>" <?= ($dataValueOld['brand_id'] ?? '') == $brand['id'] ? 'selected' : '' ?>>
                                            <?= $brand['name'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>



                    <!-- Thumbnail -->
                    <div class="premium-card">
                        <div class="card-header-premium">
                            <h2 class="card-title-premium">Ảnh đại diện</h2>
                        </div>
                        <div class="card-body-premium">
                            <div class="upload-zone-premium" id="thumbZone" onclick="!this.classList.contains('has-image') && document.getElementById('thumbInput').click()">
                                <input type="file" id="thumbInput" name="thumb" hidden onchange="previewThumbnail(this)">
                                
                                <button type="button" class="btn-remove-thumb d-none" id="btnRemoveThumb" onclick="removeThumbnail(event)">
                                    <i class="icofont-close"></i>
                                </button>

                                <div class="upload-icon-box" id="thumbUploadBox">
                                    <i class="icofont-cloud-upload"></i>
                                    <span>Tải lên ảnh đại diện</span>
                                    <small>Kích thước khuyên dùng: 1:1</small>
                                </div>
                                <img src="" id="thumbPreview" class="preview-img-full d-none" alt="Thumbnail">
                            </div>
                        </div>
                    </div>

                    <!-- Video Sản phẩm -->
                    <div class="premium-card">
                        <div class="card-header-premium">
                            <h2 class="card-title-premium">Video sản phẩm</h2>
                        </div>
                        <div class="card-body-premium">
                            <div class="upload-zone-premium" id="videoZone" onclick="!this.classList.contains('has-video') && document.getElementById('videoInput').click()">
                                <input type="file" id="videoInput" name="video" hidden accept="video/*" onchange="previewVideo(this)">
                                
                                <button type="button" class="btn-remove-thumb d-none" id="btnRemoveVideo" onclick="removeVideo(event)">
                                    <i class="icofont-close"></i>
                                </button>

                                <div class="upload-icon-box" id="videoUploadBox">
                                    <i class="icofont-video-cam"></i>
                                    <span>Tải lên video sản phẩm</span>
                                    <small>Định dạng hỗ trợ: MP4, WebM</small>
                                </div>
                                <video id="videoPreview" class="preview-img-full d-none" controls></video>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Variant Handler JS -->
<script>
    function mapVietnameseColorJS(name) {
        if (!name) return name;
        if (name.startsWith('#')) return name;
        
        let n = name.toLowerCase().replace('màu ', '').replace('màu sắc ', '').trim();
        const colorMap = {
            'đỏ': '#FF0000', 'xanh lá': '#00FF00', 'xanh dương': '#4169E1', 'xanh lam': '#0000FF',
            'vàng': '#FFFF00', 'trắng': '#FFFFFF', 'đen': '#000000', 'hồng': '#FFC0CB',
            'tím': '#800080', 'cam': '#FFA500', 'xám': '#808080', 'nâu': '#A52A2A',
            'bạc': '#C0C0C0', 'ghi': '#808080', 'trắng ngà': '#FFFDD0', 'titan xanh': '#4682B4',
            'titan đen': '#2F4F4F', 'titan tự nhiên': '#BEBEBE', 'titan trắng': '#F5F5F5',
            'màu vàng nhạt': '#FFFACD'
        };
        return colorMap[n] || name;
    }

    let itemCounter = 1;

    function cartesianProduct(arrays) {
        return arrays.reduce((acc, curr) => {
            return acc.flatMap(d => curr.map(item => [...d, item]));
        }, [[]]);
    }

    $('#add-variant').click(function(e) {
        e.preventDefault();
        $('#no-variant').remove();
        
        const groups = {};
        $('.product-variant input.attr-checkbox:checked').each(function() {
            const groupName = $(this).data('group');
            if (!groups[groupName]) groups[groupName] = [];
            groups[groupName].push({
                idPair: $(this).data('id-pair'),
                fullName: $(this).data('full-name')
            });
        });

        const groupKeys = Object.keys(groups);
        if (groupKeys.length === 0) {
            alert('Vui lòng chọn ít nhất một thuộc tính!');
            return;
        }

        const arrays = groupKeys.map(key => groups[key]);
        const combinations = cartesianProduct(arrays);

        let addedCount = 0;
        let skippedCount = 0;

        combinations.forEach(combo => {
            // Sắp xếp các thành phần của combo theo ID thuộc tính để đảm bảo nhất quán khi so sánh
            combo.sort((a, b) => {
                let aId = parseInt(a.idPair.split('-')[0]);
                let bId = parseInt(b.idPair.split('-')[0]);
                return aId - bId;
            });

            const attributeValue = combo.map(item => item.idPair).join(', ');

            // Kiểm tra xem tổ hợp này đã có trong bảng chưa
            let isAlreadyInTable = false;
            $('input[name="attribute[]"]').each(function() {
                if ($(this).val() === attributeValue) isAlreadyInTable = true;
            });

            if (isAlreadyInTable) {
                skippedCount++;
                return;
            }

            const extractedNames = combo.map(item => item.fullName);

            let displayNames = [...extractedNames].sort((a, b) => {
                const aIsColor = a.toLowerCase().includes('màu') || a.toLowerCase().includes('color');
                const bIsColor = b.toLowerCase().includes('màu') || b.toLowerCase().includes('color');
                if (aIsColor && !bIsColor) return -1;
                if (!aIsColor && bIsColor) return 1;
                return 0;
            });

            let tagsHtml = displayNames.map(attr => {
                const isColor = attr.toLowerCase().includes('màu') || attr.toLowerCase().includes('color');
                const colorHex = isColor ? mapVietnameseColorJS(attr) : '';
                let dot = (isColor && colorHex !== attr) ? `<span class="color-circle" style="background-color: ${colorHex}"></span>` : '';
                return `<span class="attr-tag">${dot}${attr}</span>`;
            }).join('');

            const newVariant = `
                <tr id="form-input-item-${itemCounter}" class="animate__animated animate__fadeIn">
                    <td>
                        <input type="hidden" name="attribute[]" value="${attributeValue}">
                        <div class="d-flex flex-wrap gap-1">
                            ${tagsHtml}
                        </div>
                    </td>
                    <td>
                        <div class="input-group flex-nowrap">
                            <input type="number" class="table-input" name="price_variant[]" placeholder="0">
                            <span class="input-group-text">đ</span>
                        </div>
                    </td>
                    <td>
                        <div class="input-group flex-nowrap">
                            <input type="number" class="table-input" name="sale_price_variant[]" placeholder="0">
                            <span class="input-group-text">đ</span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex justify-content-center">
                            <button type="button" onclick="delItemVariant('form-input-item-${itemCounter}')" class="btn-delete-circle" title="Xóa">
                                <i class="icofont-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
            
            $('#form-variant').append(newVariant);
            itemCounter++;
            addedCount++;
        });

        if (addedCount === 0 && skippedCount > 0) {
            Swal.fire({
                icon: 'info',
                title: 'Thông báo',
                text: 'Tất cả các tổ hợp được chọn đã tồn tại trong danh sách.',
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

        const variants = $('#form-variant tr:not(:has(#no-variant))');
        if (variants.length === 0) {
            Swal.fire('Thông báo', 'Vui lòng tạo biến thể trước khi áp dụng giá!', 'info');
            return;
        }

        if (price) {
            $('input[name="price_variant[]"]').val(price);
        }
        if (salePrice) {
            $('input[name="sale_price_variant[]"]').val(salePrice);
        }

        Toast.fire({
            icon: 'success',
            title: `Đã áp dụng giá cho ${variants.length} biến thể.`
        });
    }

    const delItemVariant = (idName) => {
        $(`#${idName}`).remove();
        if ($('#form-variant tr').length === 0) {
            $('#form-variant').append('<tr><td id="no-variant" colspan="4" class="text-center py-4 text-muted small">Chưa có biến thể..</td></tr>');
        }
    }

    // Auto-resize for short description
    const tx = document.getElementById('short_description');
    if (tx) {
        tx.setAttribute('style', 'height:' + (tx.scrollHeight) + 'px; overflow-y:hidden; resize: none; min-height: 100px;');
        tx.addEventListener("input", function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        }, false);
    }

    function updateStatusUI() {
        const publicRadio = document.querySelector('input[name="status"][value="1"]');
        const labelPublic = document.getElementById('labelPublic');
        const labelHidden = document.getElementById('labelHidden');

        if (publicRadio && publicRadio.checked) {
            labelPublic.classList.add('selected');
            labelHidden.classList.remove('selected');
        } else if(labelHidden) {
            labelHidden.classList.add('selected');
            if(labelPublic) labelPublic.classList.remove('selected');
        }
    }

    function previewThumbnail(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const zone = document.getElementById('thumbZone');
                const preview = document.getElementById('thumbPreview');
                const uploadBox = document.getElementById('thumbUploadBox');
                
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                uploadBox.classList.add('d-none');
                zone.classList.add('has-image');
                document.getElementById('btnRemoveThumb').classList.remove('d-none');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeThumbnail(event) {
        event.stopPropagation();
        const zone = document.getElementById('thumbZone');
        const preview = document.getElementById('thumbPreview');
        const uploadBox = document.getElementById('thumbUploadBox');
        const input = document.getElementById('thumbInput');
        const btnRemove = document.getElementById('btnRemoveThumb');

        input.value = '';
        preview.src = '';
        preview.classList.add('d-none');
        if(uploadBox) uploadBox.classList.remove('d-none');
        zone.classList.remove('has-image');
        btnRemove.classList.add('d-none');
    }

    function previewVideo(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const url = URL.createObjectURL(file);
            const zone = document.getElementById('videoZone');
            const preview = document.getElementById('videoPreview');
            const uploadBox = document.getElementById('videoUploadBox');
            
            preview.src = url;
            preview.classList.remove('d-none');
            uploadBox.classList.add('d-none');
            zone.classList.add('has-video');
            document.getElementById('btnRemoveVideo').classList.remove('d-none');
        }
    }

    function removeVideo(event) {
        event.stopPropagation();
        const zone = document.getElementById('videoZone');
        const preview = document.getElementById('videoPreview');
        const uploadBox = document.getElementById('videoUploadBox');
        const input = document.getElementById('videoInput');
        const btnRemove = document.getElementById('btnRemoveVideo');

        input.value = '';
        preview.src = '';
        preview.classList.add('d-none');
        if(uploadBox) uploadBox.classList.remove('d-none');
        zone.classList.remove('has-video');
        btnRemove.classList.add('d-none');
    }

    let galleryFiles = [];

    function previewGallery(input) {
        const previewContainer = document.getElementById('gallery-preview-container');
        
        if (input.files && input.files.length > 0) {
            // Thêm các file mới vào mảng lưu trữ hiện tại
            Array.from(input.files).forEach(file => {
                galleryFiles.push(file);
            });
            
            // Cập nhật lại file input để đồng bộ với mảng galleryFiles
            updateGalleryInput();
            
            // Render lại toàn bộ preview
            renderGalleryPreview();
        }
    }

    function renderGalleryPreview() {
        const previewContainer = document.getElementById('gallery-preview-container');
        previewContainer.innerHTML = '';
        
        galleryFiles.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const item = document.createElement('div');
                item.className = 'gallery-item';
                item.innerHTML = `
                    <img src="${e.target.result}" alt="Preview">
                    <button type="button" class="btn-remove-image" onclick="removeGalleryImage(${index})">
                        <i class="icofont-close"></i>
                    </button>
                `;
                previewContainer.appendChild(item);
            }
            reader.readAsDataURL(file);
        });
    }

    function removeGalleryImage(index) {
        galleryFiles.splice(index, 1);
        updateGalleryInput();
        renderGalleryPreview();
    }

    function updateGalleryInput() {
        const input = document.getElementById('galleryInput');
        const dataTransfer = new DataTransfer();
        
        galleryFiles.forEach(file => {
            dataTransfer.items.add(file);
        });
        
        input.files = dataTransfer.files;
    }

    document.addEventListener('DOMContentLoaded', updateStatusUI);
</script>
