<?php
function mapVietnameseColor($name) {
    if (strpos($name, '#') === 0) return $name;
    
    $name = mb_strtolower($name, 'UTF-8');
    $name = str_replace(['màu ', 'màu sắc '], '', $name);
    $name = trim($name);
    
    $colorMap = [
        'đỏ' => '#FF0000',
        'xanh lá' => '#00FF00',
        'xanh dương' => '#0000FF',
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
<!-- Custom CSS for Premium Attribute Management -->
<style>
    .attr-premium-header {
        margin-bottom: 2rem;
    }

    .attr-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #edf2f7;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
        transition: all 0.3s ease;
        margin-bottom: 1.5rem;
        overflow: hidden;
    }

    .attr-card:hover {
        box-shadow: 0 10px 15px rgba(0, 0, 0, 0.05);
        transform: translateY(-2px);
    }

    .attr-card-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .attr-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .attr-icon-box {
        width: 42px;
        height: 42px;
        background: #f0f7ff;
        color: #5D3FD3;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 1.2rem;
    }

    .attr-name-box h5 {
        margin: 0;
        font-weight: 600;
        color: #1e293b;
        font-size: 1.1rem;
    }

    .attr-meta {
        font-size: 0.8rem;
        color: #64748b;
        margin-top: 2px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .attr-slug {
        background: #f1f5f9;
        padding: 1px 6px;
        border-radius: 4px;
        font-family: monospace;
        font-weight: 500;
        color: #475569;
    }

    .attr-actions {
        display: flex;
        gap: 0.5rem;
    }

    .attr-action-btn {
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        color: #94a3b8;
        background: #fff;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .attr-action-btn:hover {
        background: #f8fafc;
        color: #5D3FD3;
        border-color: #5D3FD3;
    }

    .attr-action-btn.delete:hover {
        color: #ef4444;
        border-color: #ef4444;
        background: #fef2f2;
    }

    .attr-card-body {
        padding: 1.25rem 1.5rem;
        background: #fff;
    }

    .attr-section-label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #94a3b8;
        margin-bottom: 1rem;
    }

    .attr-values-wrapper {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        align-items: center;
    }

    .attr-value-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 600;
        color: #334155;
        transition: all 0.2s ease;
    }

    .attr-value-tag:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }

    .attr-value-remove {
        color: #94a3b8;
        font-size: 1.1rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        transition: all 0.2s ease;
    }

    .attr-value-remove:hover {
        color: #ef4444;
        transform: scale(1.25);
    }

    .btn-add-value {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 16px;
        background: transparent;
        border: 2px dashed #e2e8f0;
        border-radius: 50px;
        font-size: 0.875rem;
        font-weight: 600;
        color: #5D3FD3;
        transition: all 0.2s ease;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-add-value:hover {
        background: #f5f3ff;
        border-color: #5D3FD3;
        color: #5D3FD3;
    }

    /* Inline Add Value Form */
    .inline-add-value-form {
        display: none;
        align-items: center;
        gap: 8px;
        padding: 4px 12px;
        background: #f8fafc;
        border: 1px solid #5D3FD3;
        border-radius: 50px;
        animation: fadeInScale 0.2s ease-out;
    }

    @keyframes fadeInScale {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }

    .inline-add-input {
        border: none;
        background: transparent;
        font-size: 0.875rem;
        font-weight: 600;
        color: #334155;
        width: 100px;
        outline: none;
    }

    .inline-add-btn {
        color: #5D3FD3;
        font-size: 1rem;
        cursor: pointer;
        display: flex;
        align-items: center;
    }

    .inline-add-btn:hover {
        color: #4b2cb5;
    }

    .inline-cancel-btn {
        color: #94a3b8;
        font-size: 1rem;
        cursor: pointer;
        display: flex;
        align-items: center;
    }

    .inline-cancel-btn:hover {
        color: #ef4444;
    }

    .inline-color-picker {
        border: none;
        width: 24px;
        height: 24px;
        padding: 0;
        background: none;
        cursor: pointer;
        border-radius: 50%;
    }

    .inline-color-picker::-webkit-color-swatch-wrapper {
        padding: 0;
    }

    .inline-color-picker::-webkit-color-swatch {
        border: 2px solid #fff;
        border-radius: 50%;
        box-shadow: 0 0 0 1px #e2e8f0;
    }

    /* Color dots for color attributes */
    .color-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        display: inline-block;
        border: 1px solid rgba(0,0,0,0.1);
    }


</style>

<!-- Body: Body -->
<div class="body d-flex py-3">
    <div class="container-xxl">
        <!-- Premium Header -->
        <div class="attr-premium-header d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title-premium d-flex align-items-center gap-2">
                    <i class="icofont-settings text-primary"></i> 
                    Quản lý thuộc tính
                </h1>
                <p class="page-subtitle-premium">Thiết lập các thuộc tính bổ sung cho sản phẩm (Kích thước, Màu sắc, Chất liệu...)</p>
            </div>
            <a href="admin/add-attribute" class="btn-premium-add">
                <i class="icofont-plus"></i>
                Thêm thuộc tính mới
            </a>
        </div>

        <div class="dataTables_wrapper">
            <!-- Filter Bar -->
            <div class="card mb-4 border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="dataTables_length">
                            <label class="d-flex align-items-center gap-2 mb-0">
                                Hiển thị 
                                <select class="form-select form-select-sm" style="width: auto;">
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                </select> 
                                bản ghi
                            </label>
                        </div>
                        <div class="dataTables_filter">
                            <label class="mb-0">
                                <input type="search" class="form-control" placeholder="Tìm kiếm thuộc tính...">
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attribute Cards List -->
            <div class="row">
                <div class="col-md-12">
                    <?php if (empty($dataAttribute)): ?>
                        <div class="text-center py-5">
                            <img src="public/admin/images/no-data.svg" alt="No data" style="width: 200px; opacity: 0.5;">
                            <p class="text-muted mt-3">Chưa có thuộc tính nào được tạo.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($dataAttribute as $attr): ?>
                            <div class="attr-card">
                                <div class="attr-card-header">
                                    <div class="attr-info">
                                        <div class="attr-icon-box">
                                            <i class="icofont-tag"></i>
                                        </div>
                                        <div class="attr-name-box">
                                            <h5><?= $attr['display_name'] ?></h5>
                                            <div class="attr-meta">
                                                <span class="attr-slug"><?= $attr['name'] ?></span>
                                                <span>•</span>
                                                <span><?= count($attr['values'] ?? []) ?> giá trị</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="btn-group-premium">
                                        <a href="admin/update-attribute/<?= $attr['id'] ?>" class="btn-action-premium edit" title="Chỉnh sửa">
                                            <i class="icofont-edit"></i>
                                        </a>
                                        <button onclick="handleConfirm('admin/attributes/deleteAttribute/<?= $attr['id'] ?>')" type="button" class="btn-action-premium delete" title="Xóa">
                                            <i class="icofont-ui-delete"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="attr-card-body">
                                    <div class="attr-section-label">CÁC GIÁ TRI (TÙY CHỌN)</div>
                                    <div class="attr-values-wrapper" id="attr-wrapper-<?= $attr['id'] ?>">
                                        <?php if (!empty($attr['values'])): ?>
                                            <?php foreach ($attr['values'] as $val): ?>
                                                <div class="attr-value-tag" id="val-tag-<?= $val['id'] ?>">
                                                    <?php 
                                                        // Simple heuristic to detect color values if attribute name is 'color'
                                                        if (strtolower($attr['name']) == 'color' || strtolower($attr['name']) == 'mau-sac' || strtolower($attr['display_name']) == 'màu sắc'): 
                                                    ?>
                                                        <span class="color-dot" style="background-color: <?= mapVietnameseColor($val['value_name']) ?>;"></span>
                                                    <?php endif; ?>
                                                    <?= $val['value_name'] ?>
                                                    <span class="attr-value-remove" onclick="deleteValueAjax(<?= $val['id'] ?>, <?= $attr['id'] ?>)">
                                                        <i class="icofont-close-line"></i>
                                                    </span>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <span class="text-muted small no-val-text">Chưa có giá trị nào.</span>
                                        <?php endif; ?>
                                        
                                        <!-- Inline Add Form -->
                                        <div class="inline-add-value-form" id="add-form-<?= $attr['id'] ?>">
                                            <?php if (strtolower($attr['name']) == 'color' || strtolower($attr['name']) == 'mau-sac' || strtolower($attr['display_name']) == 'màu sắc'): ?>
                                                <input type="color" class="inline-color-picker" id="picker-<?= $attr['id'] ?>" oninput="updateInputValue(<?= $attr['id'] ?>)" value="#5D3FD3">
                                            <?php endif; ?>
                                            <input type="text" class="inline-add-input" id="input-<?= $attr['id'] ?>" placeholder="Nhập giá trị..." onkeyup="handleKeyup(event, <?= $attr['id'] ?>)">
                                            <span class="inline-add-btn" onclick="saveValue(<?= $attr['id'] ?>, '<?= strtolower($attr['name']) ?>')" title="Lưu">
                                                <i class="icofont-check-circled"></i>
                                            </span>
                                            <span class="inline-cancel-btn" onclick="toggleAddForm(<?= $attr['id'] ?>)" title="Hủy">
                                                <i class="icofont-close-circled"></i>
                                            </span>
                                        </div>

                                        <button class="btn-add-value" id="btn-add-<?= $attr['id'] ?>" onclick="toggleAddForm(<?= $attr['id'] ?>)">
                                            <i class="icofont-plus"></i>
                                            Thêm giá trị
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Pagination Area -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="dataTables_info">
                    Hiển thị 1 đến <?= count($dataAttribute) ?> trong tổng số <?= count($dataAttribute) ?> bản ghi
                </div>
                <div class="dataTables_paginate paging_simple_numbers">
                    <ul class="pagination">
                        <li class="paginate_button page-item previous disabled">
                            <a href="#" class="page-link">Trước</a>
                        </li>
                        <li class="paginate_button page-item active">
                            <a href="#" class="page-link">1</a>
                        </li>
                        <li class="paginate_button page-item next disabled">
                            <a href="#" class="page-link">Tiếp</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleAddForm(attrId) {
        const form = document.getElementById(`add-form-${attrId}`);
        const btn = document.getElementById(`btn-add-${attrId}`);
        const isVisible = form.style.display === 'flex';
        
        if (isVisible) {
            form.style.display = 'none';
            btn.style.display = 'inline-flex';
        } else {
            form.style.display = 'flex';
            btn.style.display = 'none';
            const input = document.getElementById(`input-${attrId}`);
            input.focus();
        }
    }

    function updateInputValue(attrId) {
        const picker = document.getElementById(`picker-${attrId}`);
        const input = document.getElementById(`input-${attrId}`);
        input.value = picker.value.toUpperCase();
    }

    function getColorCode(name) {
        if (name.startsWith('#')) return name;
        
        let normalized = name.toLowerCase().replace(/màu |màu sắc /g, '').trim();
        const map = {
            'đỏ': '#FF0000',
            'xanh lá': '#00FF00',
            'xanh dương': '#0000FF',
            'xanh lam': '#0000FF',
            'vàng': '#FFFF00',
            'trắng': '#FFFFFF',
            'đen': '#000000',
            'hồng': '#FFC0CB',
            'tím': '#800080',
            'cam': '#FFA500',
            'xám': '#808080',
            'nâu': '#A52A2A',
            'bạc': '#C0C0C0',
            'ghi': '#808080',
            'trắng ngà': '#FFFDD0',
            'titan xanh': '#4682B4',
            'titan đen': '#2F4F4F',
            'titan tự nhiên': '#BEBEBE',
            'titan trắng': '#F5F5F5'
        };
        return map[normalized] || name;
    }

    function handleKeyup(event, attrId) {
        if (event.key === 'Enter') {
            const attrName = document.querySelector(`#add-form-${attrId}`).closest('.attr-card').querySelector('h5').textContent.toLowerCase();
            // Simplify finding the name or just pass it in
            saveValue(attrId, attrName);
        } else if (event.key === 'Escape') {
            toggleAddForm(attrId);
        }
    }

    async function saveValue(attrId, attrName) {
        const input = document.getElementById(`input-${attrId}`);
        const value = input.value.trim();
        
        if (!value) {
            // Optional: alert empty
            return;
        }

        const formData = new FormData();
        formData.append('attribute_id', attrId);
        formData.append('value_name', value);

        try {
            const response = await fetch('admin/attributes/addAttributeValueAjax', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();
            
            if (result.code == '200') {
                // Success - append tag
                const wrapper = document.getElementById(`attr-wrapper-${attrId}`);
                const noValText = wrapper.querySelector('.no-val-text');
                if (noValText) noValText.remove();

                const isColor = attrName.includes('color') || attrName.includes('màu') || attrName.includes('mau');
                const colorCode = isColor ? getColorCode(value) : '';
                const colorDot = isColor ? `<span class="color-dot" style="background-color: ${colorCode};"></span>` : '';

                const newTag = document.createElement('div');
                newTag.className = 'attr-value-tag';
                newTag.id = `val-tag-${result.data.id}`;
                newTag.innerHTML = `
                    ${colorDot}
                    ${value}
                    <span class="attr-value-remove" onclick="deleteValueAjax(${result.data.id}, ${attrId})">
                        <i class="icofont-close-line"></i>
                    </span>
                `;
                
                // Insert before the form
                const form = document.getElementById(`add-form-${attrId}`);
                wrapper.insertBefore(newTag, form);

                // Reset and close form
                input.value = '';
                toggleAddForm(attrId);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi',
                    text: result.message
                });
            }
        } catch (error) {
            console.error('Error adding attribute value:', error);
            Swal.fire({
                icon: 'error',
                title: 'Lỗi',
                text: 'Không thể kết nối tới máy chủ.'
            });
        }
    }
    async function deleteValueAjax(valId, attrId) {
        Swal.fire({
            title: 'Xác nhận xóa?',
            text: "Giá trị này sẽ bị xóa khỏi thuộc tính.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Xóa ngay',
            cancelButtonText: 'Hủy'
        }).then(async (result) => {
            if (result.isConfirmed) {
                try {
                    const response = await fetch(`admin/attributes/deleteAttributeValueAjax/${valId}`);
                    const data = await response.json();
                    
                    if (data.code == '200') {
                        const tag = document.getElementById(`val-tag-${valId}`);
                        if (tag) {
                            tag.style.transition = 'all 0.3s ease';
                            tag.style.opacity = '0';
                            tag.style.transform = 'scale(0.8)';
                            setTimeout(() => tag.remove(), 300);
                        }
                    } else {
                        Swal.fire('Lỗi!', data.message, 'error');
                    }
                } catch (error) {
                    console.error('Error deleting value:', error);
                    Swal.fire('Lỗi!', 'Không thể thực hiện thao tác.', 'error');
                }
            }
        });
    }
</script>
