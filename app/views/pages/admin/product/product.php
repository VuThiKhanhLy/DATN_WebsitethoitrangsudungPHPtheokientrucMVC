<!-- Body: Body -->
<div class="body d-flex py-3">
    <div class="container-xxl">
        <div class="page-header-premium">
            <div>
                <h1 class="page-title-premium">Danh sách sản phẩm</h1>
                <p class="page-subtitle-premium">Quản lý chi tiết danh sách sản phẩm, giá cả và tồn kho.</p>
            </div>
            <a href="admin/add-product" class="btn-premium-add">
                <i class="icofont-plus-circle"></i>
                Thêm sản phẩm mới
            </a>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="myDataTable" class="table table-hover align-middle mb-0" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>SẢN PHẨM</th>
                                        <th class="text-nowrap">NGÀY NHẬP</th>
                                        <th>DANH MỤC <br> & THƯƠNG HIỆU</th>

                                        <th>ĐƠN GIÁ</th>
                                        <th>TRẠNG THÁI</th>
                                        <th class="text-center">THAO TÁC</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($prodData as $prodDataItem) {
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center ">
                                                    <img style="width: 50px;" class="rounded-2 me-3  object-fit-contain  "
                                                        src="<?= $prodDataItem['thumb'] ?>" alt="<?= $prodDataItem['title'] ?>">
                                                    <p class="mb-0 text-dark" style="max-width: 300px;">
                                                        <?= $prodDataItem['title'] ?></p>
                                                </div>
                                            </td>
                                            <td data-order="<?= strtotime($prodDataItem['create_at']) ?>"><?= Format::formatDate($prodDataItem['create_at']) ?></td>
                                            <td>
                                                <div class="d-flex flex-column gap-1">
                                                    <?php
                                                    foreach ($cateData as $cateDataItem) {
                                                        if ($cateDataItem['id'] == $prodDataItem['cate_id']) {
                                                            ?>
                                                            <span class="badge bg-soft-primary text-primary border border-primary-subtle px-2 py-1" style="font-size: 0.75rem; width: fit-content;">
                                                                <i class="icofont-tag me-1"></i><?= $cateDataItem['name'] ?? '' ?>
                                                            </span>
                                                        <?php }
                                                    }
                                                    foreach ($brandData as $brandDataItem) {
                                                        if ($brandDataItem['id'] == $prodDataItem['brand_id']) {
                                                            ?>
                                                            <span class="badge bg-soft-info text-info border border-info-subtle px-2 py-1" style="font-size: 0.75rem; width: fit-content;">
                                                                <i class="icofont-brand-alt-1 me-1"></i><?= $brandDataItem['name'] ?? '' ?>
                                                            </span>
                                                        <?php }
                                                    } ?>
                                                </div>
                                            </td>
                                            <?php
                                            // Find the corresponding variant data or use defaults to maintain column count
                                            $currentVariant = null;
                                            foreach ($productVariant as $item) {
                                                if ($item['prod_id'] == $prodDataItem['id']) {
                                                    $currentVariant = $item;
                                                    break;
                                                }
                                            }

                                            if ($currentVariant): ?>

                                                <td class="text-nowrap">
                                                     <?php 
                                                     if ($currentVariant['has_sale']) {
                                                         // Hiển thị giá khuyến mãi
                                                         if ($currentVariant['min_price'] == $currentVariant['max_price']) {
                                                             echo '<span class="text-danger fw-bold">' . Format::formatCurrency($currentVariant['min_price']) . '</span>';
                                                         } else {
                                                             echo '<span class="text-danger fw-bold">' . Format::formatCurrency($currentVariant['min_price']) . ' - ' . Format::formatCurrency($currentVariant['max_price']) . '</span>';
                                                         }
                                                         // Hiển thị giá gốc gạch ngang (cùng hàng)
                                                         echo '<span class="text-muted text-decoration-line-through ms-2" style="font-size: 0.8rem;">' . Format::formatCurrency($currentVariant['min_orig_price']) . '</span>';
                                                     } else {
                                                         // Hiển thị giá bình thường
                                                         if ($currentVariant['min_price'] == $currentVariant['max_price']) {
                                                             echo Format::formatCurrency($currentVariant['min_price']);
                                                         } else {
                                                             echo Format::formatCurrency($currentVariant['min_price']) . ' - ' . Format::formatCurrency($currentVariant['max_price']);
                                                         }
                                                     }
                                                     ?>
                                                 </td>
                                                <td>
                                                    <?php 
                                                        $isDraft = ($prodDataItem['status'] == 0);
                                                        $isOutOfStock = ($currentVariant['quantity'] == 0);
                                                    ?>
                                                    <span class="status-badge-premium <?= $isDraft ? 'inactive' : 'active' ?>">
                                                        <?= $isDraft ? 'Bản nháp' : 'Công khai' ?>
                                                    </span>
                                                    <?php if (!$isDraft && $isOutOfStock): ?>
                                                        <span class="badge bg-soft-danger text-danger border border-danger-subtle ms-1" style="font-size: 0.65rem; padding: 0.25rem 0.5rem;">
                                                            Hết hàng
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                            <?php else: ?>

                                                <td>-</td>
                                                <td>
                                                    <span class="status-badge-premium inactive">Không có hàng</span>
                                                </td>
                                            <?php endif; ?>

                                            <td class="text-center">
                                                <div class="btn-group-premium">
                                                    <a href="admin/update-product/<?= $prodDataItem['id'] ?>" 
                                                       class="btn-action-premium edit" title="Chỉnh sửa sản phẩm">
                                                        <i class="icofont-edit"></i>
                                                    </a>
                                                    <a href="admin/product-variants/<?= $prodDataItem['id'] ?>" 
                                                       class="btn-action-premium info" title="Xem biến thể">
                                                        <i class="icofont-listing-box"></i>
                                                    </a>
                                                    <a href="admin/rating-product/<?= $prodDataItem['id'] ?>" 
                                                       class="btn-action-premium warning" title="Xem đánh giá">
                                                        <i class="icofont-star"></i>
                                                    </a>
                                                    <button onclick="handleConfirm('admin/delete-product/<?= $prodDataItem['id'] ?>')"
                                                            type="button" class="btn-action-premium delete" title="Xóa sản phẩm">
                                                        <i class="icofont-ui-delete"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
