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
<style>
    /* ============================================================
       UPDATE ATTRIBUTE - Premium Modern Styling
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
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --radius: 12px;
    }

    /* --- Page Layout --- */
    .update-attribute-wrapper {
        padding: 2rem 0;
        background-color: transparent;
    }

    /* --- Header Section --- */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 2.5rem;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }

    .page-title {
        font-size: 1.875rem;
        font-weight: 700;
        color: var(--text-main);
        margin: 0;
        letter-spacing: -0.025em;
    }

    .page-subtitle {
        font-size: 0.875rem;
        color: var(--text-muted);
        margin-top: 0.25rem;
    }

    .header-actions {
        display: flex;
        gap: 1rem;
    }

    /* --- Buttons --- */
    .btn-premium-cancel {
        padding: 0.625rem 1.5rem;
        font-size: 0.875rem;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background-color: var(--bg-white);
        border: 1px solid var(--border-color);
        color: var(--text-main);
        text-decoration: none;
    }

    .btn-premium-cancel:hover {
        background-color: var(--bg-light);
        border-color: #cbd5e1;
        color: var(--text-main);
    }

    .btn-premium-save {
        padding: 0.625rem 1.5rem;
        font-size: 0.875rem;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background-color: var(--primary-color);
        border: 1px solid var(--primary-color);
        color: #fff !important;
        box-shadow: 0 4px 6px -1px rgba(93, 63, 211, 0.2);
        cursor: pointer;
    }

    .btn-premium-save:hover {
        background-color: var(--primary-hover);
        border-color: var(--primary-hover);
        transform: translateY(-1px);
        box-shadow: 0 10px 15px -3px rgba(93, 63, 211, 0.3);
    }
    
    .btn-back-premium {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background: var(--bg-white);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        color: var(--text-main);
        transition: all 0.2s;
        text-decoration: none;
    }

    .btn-back-premium:hover {
        background: var(--bg-light);
        color: var(--primary-color);
        border-color: #cbd5e1;
    }

    /* --- Cards --- */
    .premium-card {
        background: var(--bg-white);
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }

    .card-header-premium {
        padding: 1.5rem 1.5rem 0.75rem;
        border-bottom: none;
        background: transparent;
    }

    .card-title-premium {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--text-main);
        margin: 0;
    }

    .card-body-premium {
        padding: 1.5rem;
    }

    /* --- Form Elements --- */
    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group:last-child {
        margin-bottom: 0;
    }

    .label-premium {
        display: block;
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
    }

    .label-premium .required {
        color: #ef4444;
        margin-left: 2px;
    }

    .input-premium {
        width: 100%;
        padding: 0.75rem 1rem;
        font-size: 0.9375rem;
        background-color: var(--bg-light);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        color: var(--text-main);
        transition: all 0.3s;
    }

    .input-premium:focus {
        background-color: var(--bg-white);
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 4px rgba(93, 63, 211, 0.1);
    }
    
    .input-premium::placeholder {
        color: #94a3b8;
    }

    /* --- Info Box --- */
    .info-box-premium {
        background-color: #f0f9ff;
        border: 1px solid #e0f2fe;
        border-radius: 12px;
        padding: 1.25rem;
        display: flex;
        gap: 0.875rem;
        align-items: flex-start;
    }

    .info-box-premium i {
        font-size: 1.25rem;
        color: #0ea5e9;
    }

    .info-box-premium p {
        margin: 0;
        font-size: 0.8125rem;
        color: #0c4a6e;
        line-height: 1.5;
    }

    .info-box-premium p strong {
        color: #075985;
    }

    /* --- Synced Tag System (Matching attribute.php) --- */
    .tag-container-premium {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        padding: 1rem;
        background-color: #f8fafc;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        min-height: 56px;
        transition: all 0.3s;
        align-items: center;
    }

    .tag-container-premium:focus-within {
        background-color: var(--bg-white);
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(93, 63, 211, 0.1);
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

    .color-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        display: inline-block;
        border: 1px solid rgba(0,0,0,0.1);
    }

    .tag-input-premium {
        flex: 1;
        min-width: 150px;
        border: none;
        background: transparent;
        outline: none;
        padding: 4px;
        font-size: 0.9375rem;
        color: var(--text-main);
    }

    .tag-input-premium::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }
</style>

<div class="update-attribute-wrapper">
    <div class="container-xxl">
        <form action="" method="post" enctype="multipart/form-data" class="dirty-check-form">
            
            <!-- Page Header -->
            <header class="page-header">
                <div class="header-left d-flex align-items-center gap-3">
                    <a href="admin/attributes" class="btn-back-premium">
                        <i class="icofont-arrow-left"></i>
                    </a>
                    <div>
                        <h1 class="page-title">Cập nhật thuộc tính</h1>
                        <p class="page-subtitle">Sửa đổi thông tin thuộc tính sản phẩm</p>
                    </div>
                </div>
                <div class="header-actions dirty-check-actions">
                    <a href="admin/attributes" class="btn-premium-cancel">Hủy bỏ</a>
                    <button type="submit" class="btn-premium-save"><i class="icofont-save me-2"></i>Lưu thuộc tính</button>
                </div>
            </header>

            <div class="row g-4">
                <!-- Main Column (Left) -->
                <div class="col-lg-8">
                    <!-- Basic Information Card -->
                    <div class="premium-card">
                        <div class="card-header-premium">
                            <h2 class="card-title-premium">Thông tin cơ bản</h2>
                        </div>
                        <div class="card-body-premium">
                            <div class="form-group">
                                <label class="label-premium">TÊN THUỘC TÍNH (NỘI BỘ) <span class="required">*</span></label>
                                <input type="text" name="name" 
                                       value="<?= $dataAttribute['name'] ?? '' ?>" 
                                       class="input-premium" 
                                       placeholder="VD: color, size, material..." 
                                       required>
                            </div>
                            
                            <div class="form-group">
                                <label class="label-premium">TÊN HIỂN THỊ (PUBLIC) <span class="required">*</span></label>
                                <input type="text" name="display_name" 
                                       value="<?= $dataAttribute['display_name'] ?? '' ?>" 
                                       class="input-premium" 
                                       placeholder="VD: Màu sắc, Kích thước, Chất liệu..." 
                                       required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="premium-card">
                        <div class="card-header-premium">
                            <h2 class="card-title-premium">Giá trị biến thể</h2>
                        </div>
                        <div class="card-body-premium">
                            <div class="form-group">
                                <label class="label-premium">DANH SÁCH GIÁ TRỊ</label>
                                <div class="tag-container-premium" id="tag-container">
                                    <?php 
                                        $isColor = strtolower($dataAttribute['name']) == 'color' || strtolower($dataAttribute['name']) == 'mau-sac' || strtolower($dataAttribute['display_name']) == 'màu sắc';
                                        if (!empty($dataAttribute['values'])):
                                            foreach ($dataAttribute['values'] as $val):
                                    ?>
                                        <div class="attr-value-tag" id="val-tag-<?= $val['id'] ?>">
                                            <?php if ($isColor): ?>
                                                <span class="color-dot" style="background-color: <?= mapVietnameseColor($val['value_name']) ?>;"></span>
                                            <?php endif; ?>
                                            <?= $val['value_name'] ?>
                                            <span class="attr-value-remove" onclick="deleteValueAjax(<?= $val['id'] ?>, <?= $dataAttribute['id'] ?>)">
                                                <i class="icofont-close-line"></i>
                                            </span>
                                        </div>
                                    <?php 
                                            endforeach;
                                        endif; 
                                    ?>
                                    <input type="text" id="tag-input" 
                                           class="tag-input-premium" 
                                           placeholder="Thêm giá trị mới...">
                                </div>
                                <input type="hidden" name="value_name" id="hidden-value-name">
                                <p class="text-muted small mt-3">
                                    <i class="icofont-info-circle me-1"></i>
                                    Bạn có thể thêm giá trị mới bằng cách nhập và nhấn <b>Enter</b>. Các giá trị cũ có thể xóa trực tiếp bằng nút <b>(x)</b>.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Column (Right) -->
                <div class="col-lg-4">
                    <!-- Info Alert Box -->
                    <div class="info-box-premium mb-4">
                        <i class="icofont-info-circle"></i>
                        <div class="info-text">
                            <p><strong>Hướng dẫn:</strong> 
                                <br>- <b>Tên thuộc tính</b> dùng để quản lý hệ thống (thường viết liền không dấu, vd: <i>color</i>).
                                <br>- <b>Tên hiển thị</b> là tên khách hàng nhìn thấy trên website (vd: <i>Màu sắc</i>).
                                <br><i>Việc cập nhật tên thuộc tính không ảnh hưởng đến các giá trị bên trong thuộc tính đó.</i>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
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

    document.addEventListener('DOMContentLoaded', () => {
        const tagContainer = document.getElementById('tag-container');
        const tagInput = document.getElementById('tag-input');
        const hiddenInput = document.getElementById('hidden-value-name');
        const form = tagContainer.closest('form');
        
        const isColorAttribute = <?= json_encode($isColor) ?>;
        let newTags = [];

        function getColorCode(name) {
            if (name.startsWith('#')) return name;
            let normalized = name.toLowerCase().replace(/màu |màu sắc /g, '').trim();
            const map = {
                'đỏ': '#FF0000', 'xanh lá': '#00FF00', 'xanh dương': '#0000FF',
                'xanh lam': '#0000FF', 'vàng': '#FFFF00', 'trắng': '#FFFFFF',
                'đen': '#000000', 'hồng': '#FFC0CB', 'tím': '#800080',
                'cam': '#FFA500', 'xám': '#808080', 'nâu': '#A52A2A',
                'bạc': '#C0C0C0', 'ghi': '#808080', 'trắng ngà': '#FFFDD0',
                'titan xanh': '#4682B4', 'titan đen': '#2F4F4F',
                'titan tự nhiên': '#BEBEBE', 'titan trắng': '#F5F5F5'
            };
            return map[normalized] || name;
        }

        function addTag(text) {
            text = text.trim();
            if (!text || newTags.includes(text)) return;

            // Check if it already exists in the existing tags shown by PHP
            const existingLabels = Array.from(tagContainer.querySelectorAll('.attr-value-tag')).map(t => t.innerText.trim());
            if (existingLabels.includes(text)) {
                tagInput.value = '';
                return;
            }

            newTags.push(text);
            const tagEle = document.createElement('div');
            tagEle.className = 'attr-value-tag new-tag';
            
            let colorDot = '';
            if (isColorAttribute) {
                const color = getColorCode(text);
                colorDot = `<span class="color-dot" style="background-color: ${color};"></span>`;
            }

            tagEle.innerHTML = `
                ${colorDot}
                <span>${text}</span>
                <span class="attr-value-remove" data-tag="${text}">
                    <i class="icofont-close-line"></i>
                </span>
            `;
            tagContainer.insertBefore(tagEle, tagInput);
            tagInput.value = '';
            updateHiddenInput();
        }

        function removeNewTag(text) {
            newTags = newTags.filter(t => t !== text);
            const tagEles = tagContainer.querySelectorAll('.new-tag');
            tagEles.forEach(ele => {
                if (ele.querySelector('span').textContent === text) {
                    ele.remove();
                }
            });
            updateHiddenInput();
        }

        function updateHiddenInput() {
            hiddenInput.value = newTags.join(',');
        }

        tagInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ',') {
                e.preventDefault();
                addTag(tagInput.value);
            }
            if (e.key === 'Backspace' && tagInput.value === '' && newTags.length > 0) {
                removeNewTag(newTags[newTags.length - 1]);
            }
        });

        tagContainer.addEventListener('click', (e) => {
            const removeBtn = e.target.closest('.attr-value-remove');
            if (removeBtn && removeBtn.dataset.tag) {
                // This is a new tag (added via client side)
                removeNewTag(removeBtn.dataset.tag);
            } else if (!removeBtn) {
                tagInput.focus();
            }
            // Existing tags removal is handled by the inline onclick="deleteValueAjax"
        });

        form.addEventListener('submit', () => {
            updateHiddenInput();
        });
    });
</script>
