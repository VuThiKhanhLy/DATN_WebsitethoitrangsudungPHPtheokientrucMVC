<?php
// echo '<pre>';
// print_r($dataBrand);
// echo '</pre>';

?>



<!-- Ec Shop page -->
<section class="ec-page-content section-space-p">
    <form id="form-prod-category" method="post">
        <div class="container">
            <div class="row">
                <div class="ec-shop-rightside col-lg-9 col-md-12 order-lg-last order-md-first margin-b-30">
                    <!-- Shop Top Start -->
                    <div class="ec-pro-list-top d-flex">
                        <div class="col-md-6 ec-grid-list">
                            <div class="ec-gl-btn">
                                <button class="btn btn-grid active"><i class="fi-rr-apps"></i></button>
                                <button class="btn btn-list"><i class="fi-rr-list"></i></button>
                            </div>
                        </div>
                        <div class="col-md-6 ec-sort-select">
                            <span class="sort-by">Sắp xếp theo</span>
                            <div class="ec-select-inner">
                                <select name="sort" id="ec-select" class="product-filter-select">
                                    <option <?= !isset($_GET['sort']) ? 'selected' : '' ?> disabled>Sắp xếp</option>
                                    <option <?= (isset($_GET['sort']) && $_GET['sort'] == '-create_at') ? 'selected' : '' ?> value="-create_at">Mới nhất</option>
                                    <option <?= (isset($_GET['sort']) && $_GET['sort'] == '-sold') ? 'selected' : '' ?> value="-sold">Bán chạy nhất</option>
                                    <option <?= (isset($_GET['sort']) && $_GET['sort'] == 'price') ? 'selected' : '' ?> value="price">Giá: Thấp đến cao</option>
                                    <option <?= (isset($_GET['sort']) && $_GET['sort'] == '-price') ? 'selected' : '' ?> value="-price">Giá: Cao đến thấp</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <!-- Shop Top End -->

                    <!-- Shop content Start -->
                    <div class="shop-pro-content">
                        <div class="shop-pro-inner">
                            <input type="hidden" name="search" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                            <div id="main-product-filter" class="row">
                                 <?php if (!empty($_GET['search'])): ?>
                                    <div class="col-12 mb-4">
                                        <div class="ec-search-result-info d-flex align-items-center p-3 bg-light rounded" style="gap: 8px;">
                                            <i class="fi-rr-search" style="color:#3474d4; font-size:16px;"></i>
                                            <p class="mb-0">Kết quả tìm kiếm cho: <strong>"<?= htmlspecialchars($_GET['search']) ?>"</strong></p>
                                            <span class="badge" style="background:#3474d4; color:#fff; border-radius:20px; padding:3px 10px; font-size:12px; margin-left:4px;"><?= $totalProducts ?> sản phẩm</span>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php
                                foreach ($dataProd as $dataProdItem) {
                                    $linkProduct =  'product/' . $dataProdItem['slug'] . '-' . $dataProdItem['id'];
                                ?>
                                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6 mb-6 pro-gl-content">
                                        <div class="ec-product-inner">
                                            <div class="ec-pro-image-outer">
                                                <div class="ec-pro-image">
                                                    <a href="<?= $linkProduct ?>" class="image">
                                                        <img class="main-image" src="<?= $dataProdItem['thumb'] ?>" title="<?= $dataProdItem['title'] ?>" alt="<?= $dataProdItem['title'] ?>" />

                                                    </a>
                                                    <span class="flags">
                                                        <?php if ($dataProdItem['quantity'] <= 0): ?>
                                                            <span class="sold-out">SOLD OUT</span>
                                                        <?php elseif (isset($dataProdItem['has_sale']) && $dataProdItem['has_sale'] > 0): ?>
                                                            <span class="sale">Sale</span>
                                                        <?php endif; ?>
                                                    </span>
                                                    <a href="<?= $linkProduct ?>" class="quickview">
                                                        <i class="fi-rr-eye"></i>
                                                    </a>
                                                    <div class="ec-pro-actions">
                                                        <a href="coming-soon" class="ec-btn-group compare" title="Compare"><i class="fi fi-rr-arrows-repeat"></i></a>
                                                        <a href="<?= (isset($userData) && !empty($userData)) ? $linkProduct : 'javascript:void(0)' ?>" title="Add To Cart" class="add-to-cart <?= (!isset($userData) || empty($userData)) ? 'cart-guest-handler' : '' ?>"><i class="fi-rr-shopping-basket"></i></a>
                                                         <?php $isInWishlistCate = in_array($dataProdItem['id'], $wishlistProductIds); ?>
                                                         <a href="javascript:void(0)" onclick="<?= (isset($userData) && !empty($userData)) ? "addWishListByProd({$dataProdItem['id']}, this)" : '' ?>" class="ec-btn-group wishlist <?= $isInWishlistCate ? 'active' : '' ?> <?= (!isset($userData) || empty($userData)) ? 'wishlist-guest-handler' : '' ?>" title="Yêu thích">
                                                             <i class="<?= $isInWishlistCate ? 'ecicon eci-heart' : 'fi-rr-heart' ?>"></i>
                                                         </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="ec-pro-content">
                                                <h5 class="ec-pro-title">
                                                    <a href="<?= $linkProduct ?>"><?= $dataProdItem['title'] ?>
                                                    </a>
                                                </h5>
                                                <div class="ec-pro-rating">
                                                    <?= Format::renderStars($dataProdItem['totalRatings']) ?>

                                                </div>
                                                <div class="ec-pro-list-desc"><?= $dataProdItem['short_description'] ?></div>
                                                <span class="ec-price">
                                                    <?php
                                                    if (isset($dataProdItem['has_sale']) && $dataProdItem['has_sale'] > 0) :
                                                    ?>
                                                        <span class="old-price"><?= Format::formatCurrency($dataProdItem['price']) ?></span>
                                                        <span class="new-price"><?= Format::formatCurrency($dataProdItem['sale_price']) ?></span>
                                                    <?php else: ?>
                                                        <span class="new-price"><?= Format::formatCurrency($dataProdItem['price']) ?></span>
                                                    <?php endif; ?>
                                                </span>

                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>

                            </div>
                        </div>

                        <!-- Load More Button Start -->
                        <?php if (isset($totalPages) && $page < $totalPages): ?>
                            <div class="ec-pro-pagination justify-content-center mt-4 mb-4 text-center" id="load-more-container">
                                <button type="button" class="btn btn-primary" id="btn-load-more" onclick="loadMoreProducts(<?= $page + 1 ?>)">Xem thêm</button>
                            </div>
                        <?php endif; ?>
                        
                        <script>
                        function loadMoreProducts(nextPage) {
                            const btn = document.getElementById('btn-load-more');
                            btn.innerHTML = 'Đang tải...';
                            btn.disabled = true;

                            const formData = new FormData(document.getElementById('form-prod-category'));
                            formData.set('page', nextPage);

                            const queryString = new URLSearchParams(formData).toString();
                            
                            fetch('product-category?' + queryString, {
                                method: 'GET',
                            })
                            .then(response => response.text())
                            .then(html => {
                                const parser = new DOMParser();
                                const doc = parser.parseFromString(html, 'text/html');
                                
                                // Lấy danh sách sản phẩm mới
                                const newProducts = doc.querySelector('#main-product-filter').innerHTML;
                                document.querySelector('#main-product-filter').insertAdjacentHTML('beforeend', newProducts);
                                
                                // Khôi phục chế độ xem danh sách (nếu đang bật) cho các sản phẩm mới
                                if (document.querySelector('.shop-pro-inner').classList.contains('list-view')) {
                                    document.querySelectorAll('.pro-gl-content').forEach(el => el.classList.add('width-100'));
                                }
                                if (document.querySelector('.shop-pro-inner').classList.contains('list-view-50')) {
                                    document.querySelectorAll('.pro-gl-content').forEach(el => el.classList.add('width-50'));
                                }
                                
                                // Cập nhật hoặc xóa nút Load More
                                const newLoadMore = doc.querySelector('#load-more-container');
                                const currentLoadMore = document.querySelector('#load-more-container');
                                
                                if (newLoadMore) {
                                    currentLoadMore.innerHTML = newLoadMore.innerHTML;
                                } else {
                                    currentLoadMore.remove();
                                }
                                
                                // Cập nhật URL (tùy chọn, để giữ filter)
                                history.replaceState({}, '', `product-category?${queryString}`);
                            })
                            .catch(error => {
                                console.error('Error loading more products:', error);
                                btn.innerHTML = 'Xem thêm';
                                btn.disabled = false;
                            });
                        }
                        </script>
                        <!-- Load More Button End -->
                    </div>
                    <!--Shop content End -->
                </div>
                <!-- Sidebar Area Start -->
                <div class="ec-shop-leftside col-lg-3 col-md-12 order-lg-first order-md-last">
                    <div id="shop_sidebar">
                        <div class="ec-sidebar-heading">
                            <h1>Lọc sản phẩm theo</h1>
                        </div>
                        <div class="ec-sidebar-wrap">
                            <!-- Sidebar Category Block -->
                            <div class="ec-sidebar-block">
                                <div class="ec-sb-title">
                                    <h3 class="ec-sidebar-title">Danh mục</h3>
                                </div>
                                <div class="ec-sb-block-content">

                                    <div class="ec-select-inner w-100 ">
                                        <select name="category" id="ec-select" class="w-100 product-filter-select">
                                            <option <?= !isset($_GET['category']) ? 'selected' : '' ?> disabled>Chọn danh mục</option>
                                            <?php foreach ($dataCateList as $cateItem) : ?>
                                                <option <?= (isset($_GET['category']) && $_GET['category'] == $cateItem['id']) ? 'selected' : '' ?> value="<?= $cateItem['id'] ?>"><?= $cateItem['name'] ?></option>
                                            <?php endforeach ?>

                                        </select>
                                    </div>


                                </div>
                            </div>
                            <!-- Sidebar Size Block -->
                            <div class="ec-sidebar-block">
                                <div class="ec-sb-title">
                                    <h3 class="ec-sidebar-title">Thương hiệu</h3>
                                </div>
                                <div class="ec-sb-block-content">
                                    <div class="ec-select-inner w-100 ">
                                        <select name="brand" id="ec-select " class="w-100 product-filter-select">
                                            <option <?= !isset($_GET['brand']) ? 'selected' : '' ?> disabled>Chọn thương hiệu</option>
                                            <?php foreach ($dataBrand as $brandItem) : ?>
                                                <option <?= (isset($_GET['brand']) && $_GET['brand'] == $brandItem['id']) ? 'selected' : '' ?> value="<?= $brandItem['id'] ?>"><?= $brandItem['name'] ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <?php

                            $priceSelect = array(
                                ['title' => 'Dưới 2 triệu', 'value' => '0 - 2000000'],
                                ['title' => 'Từ 2 - 4 triệu', 'value' => '2000000 - 4000000'],
                                ['title' => 'Từ 4 - 7 triệu', 'value' => '4000000 - 7000000'],
                                ['title' => 'Từ 7 - 13 triệu', 'value' => '7000000 - 13000000'],
                                ['title' => 'Từ 13 - 20 triệu', 'value' => '13000000 - 20000000'],
                                ['title' => 'Từ 20 - 32 triệu', 'value' => '20000000 - 32000000'],
                                ['title' => 'Trên 32 triệu', 'value' => '32000000 - 8000000000'],
                            )
                            ?>
                            <!-- Sidebar Price Block -->
                            <div class="ec-sidebar-block">
                                <div class="ec-sb-title">
                                    <h3 class="ec-sidebar-title">Giá cả</h3>
                                </div>
                                <div class="ec-sb-block-content ">
                                    <div class="ec-select-inner w-100 ">
                                        <select name="price" id="ec-select " class="w-100 product-filter-select">
                                            <option <?= !isset($_GET['price']) ? 'selected' : '' ?> disabled>Chọn khoảng giá</option>
                                            <?php foreach ($priceSelect as $priceSelectItem) : ?>
                                                <option <?= (isset($_GET['price']) && $_GET['price'] == $priceSelectItem['value']) ? 'selected' : '' ?> value="<?= $priceSelectItem['value'] ?>"><?= $priceSelectItem['title'] ?></option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <!-- <div id="clear-filter-wrapper" class="ec-sidebar-block mt-3 text-center" style="<?= (isset($_GET['category']) || isset($_GET['brand']) || isset($_GET['price']) || isset($_GET['sort'])) ? '' : 'display: none;' ?>">
                                <a href="product-category" class="btn btn-outline-danger w-100">Xóa lọc</a>
                            </div> -->
                            <div id="clear-filter-wrapper" class="ec-sidebar-block mt-3 text-center" style="<?= (isset($_GET['category']) || isset($_GET['brand']) || isset($_GET['price']) || isset($_GET['sort'])) ? '' : 'display: none;' ?>">
                                <button type="button" id="btn-clear-filter" class="btn btn-outline-danger w-100">Xóa lọc</button>
                            </div>
                            <input id="limit-product-filter" type="hidden" name="limit" value="12">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</section>
<!-- End Shop page -->
