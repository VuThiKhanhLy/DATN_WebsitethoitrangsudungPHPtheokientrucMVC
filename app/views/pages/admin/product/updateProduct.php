<style>
    /* ============================================================
       UPDATE PRODUCT - Premium Modern Styling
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
        --radius: 16px;
    }

    .update-product-wrapper { padding: 2rem 0; }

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

    .input-premium:focus, .select-premium:focus, .textarea-premium:focus {
        background-color: var(--bg-white);
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 4px rgba(93, 63, 211, 0.1);
    }

    .input-premium[readonly] {
        background-color: #f1f5f9;
        color: var(--text-muted);
        cursor: not-allowed;
    }

    .label-premium {
        display: block;
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--text-muted);
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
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

    .btn-cancel-premium:hover { background: var(--bg-light); color: var(--text-main); }

    .thumb-preview-box {
        width: 100%;
        aspect-ratio: 1;
        border-radius: 12px;
        overflow: hidden;
        border: 2px dashed var(--border-color);
        background: var(--bg-light);
        padding: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 1rem;
    }

    .thumb-preview-box img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 8px;
    }

    /* Modern Upload Zone */
    .upload-zone-premium {
        width: 100%;
        border: 2px dashed var(--border-color);
        border-radius: 12px;
        background: var(--bg-light);
        padding: 2rem;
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

    .upload-zone-premium.has-image, .upload-zone-premium.has-video {
        padding: 0.5rem;
        aspect-ratio: 16/9;
        border-style: solid;
        border-color: var(--border-color);
        cursor: default;
    }

    .upload-zone-premium.has-image {
        aspect-ratio: 1;
    }

    .btn-remove-thumb {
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

    .btn-remove-thumb:hover {
        background: #dc2626;
        transform: scale(1.1);
    }

    .upload-icon-box {
        color: var(--text-muted);
    }

    .upload-icon-box i {
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
        display: block;
    }

    .upload-icon-box span {
        display: block;
        font-weight: 600;
        font-size: 0.875rem;
        color: var(--text-main);
    }

    .upload-icon-box small {
        color: var(--text-muted);
    }

    .preview-img-full {
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 8px;
    }

    .gallery-grid-premium {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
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
        transition: transform 0.2s;
    }

    .gallery-item:hover {
        transform: scale(1.05);
        border-color: var(--primary-color);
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

    .btn-remove-image {
        position: absolute;
        top: 4px;
        right: 4px;
        background: #ef4444;
        color: white;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-size: 14px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        transition: all 0.2s;
        z-index: 10;
    }

    .btn-remove-image:hover {
        background: #dc2626;
        transform: scale(1.1);
        color: white;
    }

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
        color: var(--text-main);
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

    .btn-manage-variants {
        background: linear-gradient(135deg, var(--primary-color) 0%, #4338ca 100%);
        border: none;
        color: white !important;
        font-weight: 700;
        padding: 1.15rem;
        border-radius: var(--radius);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        text-decoration: none;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 10px 15px -3px rgba(93, 63, 211, 0.3), 0 4px 6px -2px rgba(93, 63, 211, 0.1);
        position: relative;
        overflow: hidden;
    }

    .btn-manage-variants:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(93, 63, 211, 0.4), 0 10px 10px -5px rgba(93, 63, 211, 0.2);
        filter: brightness(1.1);
    }

    .btn-manage-variants i {
        font-size: 1.4rem;
    }

    .btn-manage-variants::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: 0.6s;
    }

    .btn-manage-variants:hover::after {
        left: 100%;
    }

    .discount-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #ecfdf5;
        color: #059669;
        font-weight: 700;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        border: 1px solid #d1fae5;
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
</style>

<div class="update-product-wrapper">
    <div class="container-xxl">
        <form method="post" enctype="multipart/form-data" class="dirty-check-form">
            <!-- Header -->
            <header class="page-header">
                <div class="header-info">
                    <a href="admin/product" class="btn-back-premium">
                        <i class="icofont-arrow-left"></i>
                    </a>
                    <div class="page-title-group">
                        <h1>Cập nhật sản phẩm</h1>
                        <p class="text-muted small mt-1">Chỉnh sửa thông tin chi tiết cho <strong><?= $dataProd['title'] ?></strong></p>
                    </div>
                </div>
                <div class="header-actions d-flex gap-2 dirty-check-actions">
                    <a href="admin/product" class="btn-cancel-premium">Hủy bỏ</a>
                    <button type="submit" class="btn-save-premium">
                        <i class="icofont-save"></i> Lưu thay đổi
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
                                <input type="text" name="title" value="<?= htmlspecialchars($dataProd['title'] ?? '') ?>" class="input-premium" placeholder="Nhập tên sản phẩm..." required>
                            </div>
                            <div class="mb-4">
                                <label class="label-premium">Mô tả ngắn</label>
                                <textarea name="short_description" id="short_description" class="textarea-premium" rows="3" placeholder="Tóm tắt về sản phẩm..." style="resize: none; overflow: hidden; min-height: 100px;"><?= htmlspecialchars($dataProd['short_description'] ?? '') ?></textarea>
                            </div>
                            <div class="mb-0">
                                <label class="label-premium">Mô tả chi tiết</label>
                                <textarea id="editor" name="description" class="form-control">
                                    <?= $dataProd['description'] ?? '' ?>
                                </textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Images -->
                    <div class="premium-card">
                        <div class="card-header-premium">
                            <h2 class="card-title-premium">Hình ảnh bổ sung (Gallery)</h2>
                        </div>
                        <div class="card-body-premium">
                            <label class="label-premium">Hình ảnh sản phẩm (Gallery)</label>
                            <input type="file" id="galleryInput" name="images[]" multiple hidden onchange="previewGallery(this)">
                            
                            <div class="gallery-grid-premium p-3" style="background: var(--bg-light); border-radius: 12px; min-height: 120px;">
                                <!-- Existing Images -->
                                <?php foreach ($prodImages as $img): ?>
                                    <div class="gallery-item">
                                        <img src="<?= $img['image'] ?>" alt="Gallery Image">
                                        <a href="admin/delete-product-image/<?= $img['id'] . '/' . $dataProd['id'] ?>" class="btn-remove-image pt-1" title="Xóa ảnh">
                                            <i class="icofont-close"></i>
                                        </a>
                                    </div>
                                <?php endforeach; ?>

                                <!-- New Selection Previews -->
                                <div id="new-previews-container" style="display: contents;"></div>
                                
                                <!-- Add Button -->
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
                            <h2 class="card-title-premium">Phân loại & Trạng thái</h2>
                        </div>
                        <div class="card-body-premium">
                            <!-- Visibility -->
                            <div class="mb-4">
                                <label class="label-premium">Trạng thái hiển thị</label>
                                <div class="status-cards mt-2">
                                    <label class="status-card" id="labelPublic">
                                        <input type="radio" name="status" value="1" <?= $dataProd['status'] == 1 ? 'checked' : '' ?> onchange="updateStatusUI()">
                                        <div class="radio-indicator"></div>
                                        <div class="status-info">
                                            <h5>Công khai</h5>
                                            <p>Khách hàng có thể thấy và tìm kiếm sản phẩm này trên website.</p>
                                        </div>
                                    </label>
                                    <label class="status-card" id="labelHidden">
                                        <input type="radio" name="status" value="0" <?= $dataProd['status'] == 0 ? 'checked' : '' ?> onchange="updateStatusUI()">
                                        <div class="radio-indicator"></div>
                                        <div class="status-info">
                                            <h5>Bản nháp</h5>
                                            <p>Tạm thời ẩn sản phẩm khỏi cửa hàng, chỉ quản trị viên mới thấy.</p>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Category -->
                            <div class="mb-4">
                                <label class="label-premium">Danh mục sản phẩm <span class="text-danger">*</span></label>
                                <select class="select-premium" name="cate_id" required>
                                    <?php foreach ($cateData as $cate): ?>
                                        <option value="<?= $cate['id'] ?>" <?= $dataProd['cate_id'] == $cate['id'] ? 'selected' : '' ?>>
                                            <?= $cate['name'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Brand -->
                            <div class="mb-0">
                                <label class="label-premium">Thương hiệu <span class="text-danger">*</span></label>
                                <select class="select-premium" name="brand_id" required>
                                    <?php foreach ($brandData as $brand): ?>
                                        <option value="<?= $brand['id'] ?>" <?= $dataProd['brand_id'] == $brand['id'] ? 'selected' : '' ?>>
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
                            <h2 class="card-title-premium">Ảnh đại diện (Thumbnail)</h2>
                        </div>
                        <div class="card-body-premium">
                            <div class="upload-zone-premium <?= !empty($dataProd['thumb']) ? 'has-image' : '' ?>" id="thumbZone" onclick="!this.classList.contains('has-image') && document.getElementById('thumbInput').click()">
                                <input type="file" id="thumbInput" name="thumb" hidden onchange="previewThumbnail(this)">
                                
                                <button type="button" class="btn-remove-thumb <?= empty($dataProd['thumb']) ? 'd-none' : '' ?>" id="btnRemoveThumb" onclick="removeThumbnail(event)">
                                    <i class="icofont-close"></i>
                                </button>

                                <div class="upload-icon-box <?= !empty($dataProd['thumb']) ? 'd-none' : '' ?>" id="thumbUploadBox">
                                    <i class="icofont-plus-circle" style="font-size: 2rem; color: var(--primary-color);"></i>
                                    <span style="margin-top: 8px; display: block; font-weight: 700; color: var(--text-main);">THÊM ẢNH</span>
                                    <small style="display: block; color: var(--text-muted); font-size: 0.75rem;">JPG, PNG, WebP (Max 5MB)</small>
                                </div>
                                <img src="<?= !empty($dataProd['thumb']) ? $dataProd['thumb'] : '' ?>" id="thumbPreview" class="preview-img-full <?= empty($dataProd['thumb']) ? 'd-none' : '' ?>" alt="Thumbnail">
                            </div>
                        </div>
                    </div>

                    <!-- Video Sản phẩm -->
                    <div class="premium-card">
                        <div class="card-header-premium">
                            <h2 class="card-title-premium">Video sản phẩm</h2>
                        </div>
                        <div class="card-body-premium">
                            <div class="upload-zone-premium <?= !empty($dataProd['video']) ? 'has-video' : '' ?>" id="videoZone" onclick="!this.classList.contains('has-video') && document.getElementById('videoInput').click()">
                                <input type="file" id="videoInput" name="video" hidden accept="video/*" onchange="previewVideo(this)">
                                <input type="hidden" name="delete_video" id="deleteVideoInput" value="0">
                                <input type="hidden" name="delete_thumb" id="deleteThumbInput" value="0">
                                
                                <button type="button" class="btn-remove-thumb <?= empty($dataProd['video']) ? 'd-none' : '' ?>" id="btnRemoveVideo" onclick="removeVideo(event)">
                                    <i class="icofont-close"></i>
                                </button>

                                <div class="upload-icon-box <?= !empty($dataProd['video']) ? 'd-none' : '' ?>" id="videoUploadBox">
                                    <i class="icofont-plus-circle" style="font-size: 2rem; color: var(--primary-color);"></i>
                                    <span style="margin-top: 8px; display: block; font-weight: 700; color: var(--text-main);">THÊM VIDEO</span>
                                    <small style="display: block; color: var(--text-muted); font-size: 0.75rem;">MP4, WebM (Max 50MB)</small>
                                </div>
                                <video id="videoPreview" class="preview-img-full <?= empty($dataProd['video']) ? 'd-none' : '' ?>" src="<?= !empty($dataProd['video']) ? $dataProd['video'] : '' ?>" controls style="width: 100%; height: 100%; border-radius: 8px;"></video>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <a href="admin/product-variants/<?= $dataProd['id'] ?>" class="btn-manage-variants">
                        <i class="icofont-layers fs-5"></i> Quản lý Biến thể (Variants)
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Auto-resize script -->
<script>
    const tx = document.getElementById('short_description');
    if (tx) {
        tx.setAttribute('style', 'height:' + (tx.scrollHeight) + 'px; overflow-y:hidden; resize: none; min-height: 100px;');
        tx.addEventListener("input", OnInput, false);
    }

    function OnInput() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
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

    // Image Previews
    function previewThumbnail(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const zone = document.getElementById('thumbZone');
                const preview = document.getElementById('thumbPreview');
                const uploadBox = document.getElementById('thumbUploadBox');
                
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                if(uploadBox) uploadBox.classList.add('d-none');
                zone.classList.add('has-image');
                document.getElementById('btnRemoveThumb').classList.remove('d-none');
                document.getElementById('deleteThumbInput').value = '0';
                
                // Trigger dirty check
                const actions = document.querySelector('.dirty-check-actions');
                if (actions) actions.classList.add('show-actions');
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

        input.value = ''; // Clear file input
        preview.src = '';
        preview.classList.add('d-none');
        if(uploadBox) uploadBox.classList.remove('d-none');
        zone.classList.remove('has-image');
        btnRemove.classList.add('d-none');
        document.getElementById('deleteThumbInput').value = '1';
        
        // Trigger dirty check
        const actions = document.querySelector('.dirty-check-actions');
        if (actions) actions.classList.add('show-actions');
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
            if(uploadBox) uploadBox.classList.add('d-none');
            zone.classList.add('has-video');
            document.getElementById('btnRemoveVideo').classList.remove('d-none');
            document.getElementById('deleteVideoInput').value = '0';

            // Trigger dirty check
            const actions = document.querySelector('.dirty-check-actions');
            if (actions) actions.classList.add('show-actions');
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
        document.getElementById('deleteVideoInput').value = '1';

        // Trigger dirty check
        const actions = document.querySelector('.dirty-check-actions');
        if (actions) actions.classList.add('show-actions');
    }

    let galleryFiles = [];

    function previewGallery(input) {
        const previewContainer = document.getElementById('new-previews-container');
        
        if (input.files && input.files.length > 0) {
            Array.from(input.files).forEach(file => {
                galleryFiles.push(file);
            });
            
            updateGalleryInput();
            renderGalleryPreview();
        }
    }

    function renderGalleryPreview() {
        const previewContainer = document.getElementById('new-previews-container');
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

    // Initialize UI
    document.addEventListener('DOMContentLoaded', updateStatusUI);
</script>
