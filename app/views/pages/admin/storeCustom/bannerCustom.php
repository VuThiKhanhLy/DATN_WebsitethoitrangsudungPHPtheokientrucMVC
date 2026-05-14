<!-- Style for Premium UI -->
<style>
    .banner-premium-card {
        background: #fff;
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.02);
        position: relative;
        overflow: hidden;
        padding: 0 !important;
        margin-bottom: 24px;
        border-left: 4px solid #7c3aed;
    }

    .banner-card-header {
        padding: 1.5rem 2rem;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .banner-number-icon {
        width: 32px;
        height: 32px;
        background: #f5f3ff;
        color: #7c3aed;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.9rem;
    }

    .banner-card-body {
        padding: 2rem;
    }

    .delete-banner-link {
        color: #ef4444;
        font-weight: 600;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        transition: all 0.2s ease;
        background: none;
        border: none;
        padding: 0;
    }

    .delete-banner-link:hover {
        color: #b91c1c;
        transform: scale(1.02);
    }

    /* Premium Input Group */
    .premium-input-group {
        margin-bottom: 20px;
    }

    .premium-input-group label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 8px;
    }

    .input-with-icon {
        position: relative;
    }

    .input-with-icon .icon-left {
        position: absolute !important;
        left: 18px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        color: #94a3b8 !important;
        font-size: 1.1rem !important;
        pointer-events: none !important;
    }

    .input-with-icon .input-premium {
        width: 100% !important;
        padding: 12px 16px 12px 48px !important;
        background: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        font-size: 0.95rem !important;
        color: #1a2332 !important;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }

    .input-with-icon .input-premium:focus {
        background: #fff !important;
        border-color: #7c3aed !important;
        box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.08) !important;
        outline: none !important;
    }

    /* Banner Preview */
    .banner-preview-box {
        width: 100%;
        aspect-ratio: 21 / 9;
        background: #f8fafc;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .banner-preview-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Add Banner Box */
    .add-banner-dashed {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 3rem;
        background: #fff;
        border: 2px dashed #e2e8f0;
        border-radius: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none !important;
        margin-top: 1rem;
    }

    .add-banner-dashed:hover {
        border-color: #7c3aed;
        background: #fcfaff;
        transform: translateY(-2px);
    }

    .add-banner-dashed i {
        font-size: 2rem;
        color: #7c3aed;
        margin-bottom: 12px;
    }

    .add-banner-dashed span {
        font-weight: 700;
        color: #7c3aed;
        font-size: 1.1rem;
    }

    .btn-premium-save {
        background: #5D3FD3;
        color: white !important;
        border: none;
        padding: 10px 24px;
        border-radius: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        text-transform: none !important;
    }

    .btn-premium-save:hover {
        background: #4b2cb5;
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(93, 63, 211, 0.2);
        color: white;
    }

    .btn-premium-cancel {
        background: #fff;
        color: #1a2332;
        border: 1px solid #e2e8f0;
        padding: 10px 24px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .btn-premium-cancel:hover {
        background: #f8fafc;
        color: #1a2332;
        border-color: #cbd5e1;
    }
</style>

<!-- Body: Body -->
<div class="body d-flex py-3 dashboard-container">
    <div class="container-xxl">
        <form action="admin/store/banner" method="post" enctype="multipart/form-data" class="dirty-check-form">
            
            <!-- Premium Header -->
            <div class="dash-page-header d-flex justify-content-end align-items-center mb-3">
                <div class="d-flex gap-2 dirty-check-actions">
                    <a href="admin" class="btn-premium-cancel">Hủy bỏ</a>
                    <button type="submit" class="btn-premium-save">
                        <i class="icofont-save me-2"></i> Cập nhật
                    </button>
                </div>
            </div>

            <div class="row g-3">
                     <?php
            // Group banners by position for better organization
            $groupedBanners = [
                'slider' => ['title' => 'Banner Slider (Trang chủ)', 'ratio' => '21 / 9', 'icon' => 'icofont-layout', 'desc' => 'Hiển thị ở đầu trang chủ, tỷ lệ khuyến nghị 21:9'],
                'middle' => ['title' => 'Banner Giữa trang (Bộ đôi)', 'ratio' => '16 / 9', 'icon' => 'icofont-ui-v-all', 'desc' => 'Hiển thị 2 banner song song, tỷ lệ khuyến nghị 16:9 hoặc 4:3'],
                'bottom' => ['title' => 'Banner Cuối trang (Khuyến mãi)', 'ratio' => '21 / 9', 'icon' => 'icofont-scroll-double-down', 'desc' => 'Hiển thị ở phần cuối trang chủ, tỷ lệ khuyến nghị 21:9']
            ];

            foreach ($groupedBanners as $posKey => $posData):
                $filteredBanners = array_filter($dataBanner, function($b) use ($posKey) {
                    return $b['position'] == $posKey;
                });
                
                if (empty($filteredBanners)) continue;
            ?>
                <!-- Section Header -->
                <div class="section-divider mb-4 mt-5">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="<?= $posData['icon'] ?> text-primary" style="font-size: 1.2rem;"></i>
                        <h4 class="mb-0" style="font-weight: 700; color: #1e293b;"><?= $posData['title'] ?></h4>
                    </div>
                    <p class="text-muted small mb-0"><?= $posData['desc'] ?></p>
                </div>

                <div class="row g-3">
                    <?php 
                    $i = 0;
                    foreach ($filteredBanners as $item): 
                        $i++;
                    ?>
                        <div class="col-12">
                            <div class="banner-premium-card">
                                <div class="banner-card-header">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="banner-number-icon"><?= $i ?></div>
                                        <h5 class="mb-0 text-dark" style="font-size: 1.1rem; font-weight: 600;">Vị trí #<?= $i ?></h5>
                                        <span style="background: #7c3aed15; color: #7c3aed; padding: 2px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">
                                            <?= $posKey ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="banner-card-body">
                                    <div class="row g-4">
                                        <!-- Inputs Column -->
                                        <div class="col-lg-6">
                                            <input type="hidden" name="id[]" value="<?= $item['id'] ?? '' ?>">
                                            <input type="hidden" name="position[]" value="<?= $item['position'] ?? $posKey ?>">
                                            
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="premium-input-group">
                                                        <label>Tiêu đề chính</label>
                                                        <div class="input-with-icon">
                                                            <i class="icofont-text-width icon-left"></i>
                                                            <input type="text" name="title[]" value="<?= $item['title'] ?? '' ?>" class="input-premium" placeholder="Tiêu đề lớn">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="premium-input-group">
                                                        <label>Nhãn phụ / Chương trình</label>
                                                        <div class="input-with-icon">
                                                            <i class="icofont-badge icon-left"></i>
                                                            <input type="text" name="name[]" value="<?= $item['name'] ?? '' ?>" class="input-premium" placeholder="Vd: New Arrival">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="premium-input-group">
                                                <label>Đường dẫn liên kết (URL)</label>
                                                <div class="input-with-icon">
                                                    <i class="icofont-link icon-left"></i>
                                                    <input type="text" name="link[]" value="<?= $item['link'] ?? 'product-category' ?>" class="input-premium" placeholder="Dán link sản phẩm hoặc danh mục">
                                                </div>
                                            </div>

                                            <div class="premium-input-group mb-0">
                                                <label>Mô tả ngắn</label>
                                                <div class="input-with-icon">
                                                    <i class="icofont-align-left icon-left" style="top: 26px !important;"></i>
                                                    <textarea name="description[]" class="input-premium" style="min-height: 80px; padding-top: 15px; padding-left: 48px;" placeholder="Mô tả ngắn hiển thị trên banner..."><?= $item['description'] ?? '' ?></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Preview Column -->
                                        <div class="col-lg-6">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label class="mb-0 fw-bold small text-muted">Hình ảnh hiển thị (Tỷ lệ <?= $posData['ratio'] ?>)</label>
                                                <label for="banner_file_<?= $item['id'] ?>" class="text-primary fw-bold small mb-0" style="cursor: pointer;">
                                                    <i class="icofont-edit-alt"></i> Thay đổi ảnh
                                                </label>
                                                <input type="file" id="banner_file_<?= $item['id'] ?>" name="thumb_update[]" hidden onchange="previewBannerImage(this, 'banner_img_<?= $item['id'] ?>')">
                                            </div>
                                            <div class="banner-preview-box" style="aspect-ratio: <?= $posData['ratio'] ?>; height: auto; min-height: unset; background: #f1f5f9;">
                                                <?php if (!empty($item['thumb'])): ?>
                                                    <img src="<?= $item['thumb'] ?>" id="banner_img_<?= $item['id'] ?>" alt="Banner Preview" style="width: 100%; height: 100%; object-fit: cover;">
                                                <?php else: ?>
                                                    <div class="text-center p-4" id="banner_placeholder_<?= $item['id'] ?>">
                                                        <i class="icofont-image text-muted opacity-25" style="font-size: 2.5rem;"></i>
                                                        <p class="text-muted small mb-0 mt-2">Chưa có ảnh</p>
                                                    </div>
                                                    <img src="" id="banner_img_<?= $item['id'] ?>" alt="Banner Preview" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>

                    <!-- Add Banner Area removed by request -->
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function previewBannerImage(input, targetId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById(targetId);
                const placeholderId = targetId.replace('img', 'placeholder');
                const placeholder = document.getElementById(placeholderId);
                
                if(img) {
                    img.src = e.target.result;
                    img.style.display = 'block';
                }
                if(placeholder) placeholder.style.display = 'none';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
