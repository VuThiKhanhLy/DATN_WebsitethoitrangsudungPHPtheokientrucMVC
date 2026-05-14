<!-- Category Sidebar start -->
<div class="ec-side-cat-overlay"></div>
<div class="category-sidebar premium-sidebar">
    <div class="cat-sidebar-inner">
        <!-- Header -->
        <div class="ps-sidebar-header">
            <h3 class="ps-title"><i class="fi-rr-apps ps-icon"></i> Danh Mục</h3>
            <button class="ec-close ec-cat-close ps-close-btn"><i class="fi-rr-cross"></i></button>
        </div>

        <!-- Scrollable Content -->
        <div class="ps-sidebar-content">
            <!-- Categories -->
            <div class="ps-category-list">
                <?php foreach ($dataCate as $cate) { ?>
                    <a href="product-category?category=<?= $cate['id'] ?>" class="ps-cat-item">
                        <div class="ps-cat-icon">
                            <img src="<?= $cate['image'] ?>" alt="<?= htmlspecialchars($cate['name']) ?>" />
                        </div>
                        <span class="ps-cat-name"><?= $cate['name'] ?></span>
                        <i class="fi-rr-angle-small-right ps-cat-arrow"></i>
                    </a>
                <?php } ?>
            </div>

            <!-- Best Sellers -->
            <div class="ps-bestsellers-section">
                <h4 class="ps-section-title">Sản phẩm bán chạy</h4>
                <div class="ps-bestseller-list">
                    <?php
                    foreach ($dataProdMostSold as $prodSold) {
                        $urlLink = "product/{$prodSold['slug']}-{$prodSold['id']}";
                        ?>
                        <div class="ps-bs-item">
                            <a href="<?= $urlLink ?>" class="ps-bs-img-wrap">
                                <img src="<?= $prodSold['thumb'] ?>" alt="<?= htmlspecialchars($prodSold['title']) ?>" />
                            </a>
                            <div class="ps-bs-info">
                                <h5 class="ps-bs-title"><a href="<?= $urlLink ?>"><?= $prodSold['title'] ?></a></h5>
                                <div class="ps-bs-rating">
                                    <?= Format::renderStars($prodSold['totalRatings']) ?>
                                </div>
                                <div class="ps-bs-price">
                                    <span class="ec-price">
                                        <?php
                                        if (isset($prodSold['has_sale']) && $prodSold['has_sale'] > 0 && isset($prodSold['sale_price']) && $prodSold['sale_price'] > 0) :
                                        ?>
                                            <span class="old-price"><?= Format::formatCurrency($prodSold['price']) ?></span>
                                            <span class="new-price"><?= Format::formatCurrency($prodSold['sale_price']) ?></span>
                                        <?php else: ?>
                                            <span class="new-price"><?= Format::formatCurrency($prodSold['price']) ?></span>
                                        <?php endif; ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Category Sidebar End -->

<!-- Main Slider Start -->
<div class="sticky-header-next-sec ec-main-slider section section-space-pb">
    <div class="ec-slider swiper-container main-slider-nav main-slider-dot">
        <!-- Main slider -->
        <div class="swiper-wrapper">
            <?php
            foreach ($dataBanner as $dataBannerItem) {
                ?>
                <div style="background-image: url('<?= $dataBannerItem['thumb'] ?>')"
                    class="ec-slide-item swiper-slide d-flex ec-slide">
                    <div class="container align-self-center">
                        <div class="row">
                            <div class="col-xl-6 col-lg-7 col-md-7 col-sm-7 align-self-center">
                                <div class="ec-slide-content slider-animation">
                                    <h1 class="ec-slide-title"><?= $dataBannerItem['title'] ?></h1>
                                    <h2 class="ec-slide-stitle"><?= $dataBannerItem['name'] ?></h2>
                                    <p><?= $dataBannerItem['description'] ?></p>
                                    <a href="<?= $dataBannerItem['link'] ?? 'http://localhost/ecommerce/product-category' ?>" class="btn btn-lg btn-secondary">Xem ngay</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>

        </div>
        <div class="swiper-pagination swiper-pagination-white"></div>
        <div class="swiper-buttons">
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</div>
<!-- Main Slider End -->

<!-- Product tab Area Start -->
<section class="section ec-product-tab section-space-p" id="collection">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="section-title">
                    <h2 class="ec-bg-title">Bộ sưu tập hàng đầu của chúng tôi</h2>
                    <h2 class="ec-title">Bộ sưu tập hàng đầu của chúng tôi</h2>
                    <p class="sub-title">Duyệt qua Bộ sưu tập các sản phẩm hàng đầu</p>
                </div>
            </div>

            <!-- Tab Start -->
            <div class="col-md-12 text-center">
                <ul class="ec-pro-tab-nav nav justify-content-center">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#tab-pro-for-all">Tất cả</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-pro-for-men">Quần áo</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-pro-for-women">Giày dép</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-pro-for-child">Túi xách</a>
                    </li>
                </ul>
            </div>
            <!-- Tab End -->
        </div>
        <div class="row">
            <div class="col">
                <div class="tab-content">
                    <!-- 1st Product tab start -->
                    <div class="tab-pane fade show active" id="tab-pro-for-all">
                        <div class="row">
                            <!-- New Product Content -->
                            <?php
                            $displayProductsAll = array_slice($dataProdMostView, 0, 4);
                            foreach ($displayProductsAll as $dataProdMostViewItem) {
                                $linkProduct = 'product/' . $dataProdMostViewItem['slug'] . '-' . $dataProdMostViewItem['id'];
                                ?>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6 mb-6  ec-product-content"
                                    data-animation="flipInY">
                                    <div class="ec-product-inner">
                                        <div class="ec-pro-image-outer">
                                            <div class="ec-pro-image">
                                                <a href="<?= $linkProduct ?>" class="image">
                                                    <img class="main-image" src="<?= $dataProdMostViewItem['thumb'] ?>"
                                                        title="<?= $dataProdMostViewItem['title'] ?>"
                                                        alt="<?= $dataProdMostViewItem['title'] ?>" />

                                                </a>
                                                <span class="flags">
                                                    <?php if ($dataProdMostViewItem['quantity'] <= 0): ?>
                                                        <span class="sold-out">SOLD OUT</span>
                                                    <?php elseif ($dataProdMostViewItem['has_sale'] > 0): ?>
                                                        <span class="sale">Sale</span>
                                                    <?php endif; ?>
                                                </span>
                                                <a href="<?= $linkProduct ?>" class="quickview" title="Xem chi tiết">
                                                    <i class="fi-rr-eye"></i>
                                                </a>
                                                <div class="ec-pro-actions">
                                                    <!-- <a href="coming-soon" class="ec-btn-group compare" title="Compare"><i class="fi fi-rr-arrows-repeat"></i></a> -->
                                                    <a href="<?= (isset($userData) && !empty($userData)) ? $linkProduct : 'javascript:void(0)' ?>"
                                                        title="Thêm vào giỏ hàng"
                                                        class="add-to-cart <?= (!isset($userData) || empty($userData)) ? 'cart-guest-handler' : '' ?>"><i
                                                            class="fi-rr-shopping-basket"></i></a>
                                                    <?php $isInWishlist = in_array($dataProdMostViewItem['id'], $wishlistProductIds); ?>
                                                    <a href="javascript:void(0)"
                                                        onclick="<?= (isset($userData) && !empty($userData)) ? "addWishListByProd({$dataProdMostViewItem['id']}, this)" : '' ?>"
                                                        class="ec-btn-group wishlist <?= $isInWishlist ? 'active' : '' ?> <?= (!isset($userData) || empty($userData)) ? 'wishlist-guest-handler' : '' ?>"
                                                        title="Yêu thích">
                                                        <i
                                                            class="<?= $isInWishlist ? 'ecicon eci-heart' : 'fi-rr-heart' ?>"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ec-pro-content">
                                            <h5 class="ec-pro-title">
                                                <a href="<?= $linkProduct ?>"><?= $dataProdMostViewItem['title'] ?>
                                                </a>
                                            </h5>
                                            <div class="ec-pro-rating">
                                                <?= Format::renderStars($dataProdMostViewItem['totalRatings']) ?>
                                            </div>
                                            <span class="ec-price">
                                                <?php
                                                if (isset($dataProdMostViewItem['has_sale']) && $dataProdMostViewItem['has_sale'] > 0 && isset($dataProdMostViewItem['sale_price']) && $dataProdMostViewItem['sale_price'] > 0) :
                                                ?>
                                                    <span class="old-price"><?= Format::formatCurrency($dataProdMostViewItem['price']) ?></span>
                                                    <span class="new-price"><?= Format::formatCurrency($dataProdMostViewItem['sale_price']) ?></span>
                                                <?php else: ?>
                                                    <span class="new-price"><?= Format::formatCurrency($dataProdMostViewItem['price']) ?></span>
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>

                            <div class="col-sm-12 shop-all-btn"><a href="product-category">Xem tất cả</a></div>
                        </div>
                    </div>
                    <!-- ec 1st Product tab end -->
                    <!-- ec 2nd Product tab start -->
                    <div class="tab-pane fade" id="tab-pro-for-men">
                        <div class="row justify-content-center">
                            <!-- New Product Content -->
                            <?php
                            $displayProductsClothes = array_slice($dataProdClothes, 0, 4);
                            foreach ($displayProductsClothes as $dataProdClothesItem) {
                                $linkProduct = 'product/' . $dataProdClothesItem['slug'] . '-' . $dataProdClothesItem['id'];
                                ?>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6 mb-6  ec-product-content"
                                    data-animation="flipInY">
                                    <div class="ec-product-inner">
                                        <div class="ec-pro-image-outer">
                                            <div class="ec-pro-image">
                                                <a href="<?= $linkProduct ?>" class="image">
                                                    <img class="main-image" src="<?= $dataProdClothesItem['thumb'] ?>"
                                                        title="<?= $dataProdClothesItem['title'] ?>"
                                                        alt="<?= $dataProdClothesItem['title'] ?>" />

                                                </a>
                                                <span class="flags">
                                                    <?php if ($dataProdClothesItem['quantity'] <= 0): ?>
                                                        <span class="sold-out">SOLD OUT</span>
                                                    <?php elseif ($dataProdClothesItem['discount'] != 0): ?>
                                                        <span class="sale">Sale</span>
                                                    <?php endif; ?>
                                                </span>
                                                <a href="<?= $linkProduct ?>" class="quickview">
                                                    <i class="fi-rr-eye"></i>
                                                </a>
                                                <div class="ec-pro-actions">
                                                    <a href="coming-soon" class="ec-btn-group compare" title="Compare"><i
                                                            class="fi fi-rr-arrows-repeat"></i></a>
                                                    <a href="<?= (isset($userData) && !empty($userData)) ? $linkProduct : 'javascript:void(0)' ?>"
                                                        title="Add To Cart"
                                                        class="add-to-cart <?= (!isset($userData) || empty($userData)) ? 'cart-guest-handler' : '' ?>"><i
                                                            class="fi-rr-shopping-basket"></i></a>
                                                    <?php $isInWishlistClothes = in_array($dataProdClothesItem['id'], $wishlistProductIds); ?>
                                                    <a href="javascript:void(0)"
                                                        onclick="<?= (isset($userData) && !empty($userData)) ? "addWishListByProd({$dataProdClothesItem['id']}, this)" : '' ?>"
                                                        class="ec-btn-group wishlist <?= $isInWishlistClothes ? 'active' : '' ?> <?= (!isset($userData) || empty($userData)) ? 'wishlist-guest-handler' : '' ?>"
                                                        title="Yêu thích">
                                                        <i
                                                            class="<?= $isInWishlistClothes ? 'ecicon eci-heart' : 'fi-rr-heart' ?>"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ec-pro-content">
                                            <h5 class="ec-pro-title">
                                                <a href="<?= $linkProduct ?>"><?= $dataProdClothesItem['title'] ?>
                                                </a>
                                            </h5>
                                            <div class="ec-pro-rating">
                                                <?= Format::renderStars($dataProdClothesItem['totalRatings']) ?>

                                            </div>
                                            <span class="ec-price">
                                                <?php
                                                if (isset($dataProdClothesItem['has_sale']) && $dataProdClothesItem['has_sale'] > 0 && isset($dataProdClothesItem['sale_price']) && $dataProdClothesItem['sale_price'] > 0) :
                                                ?>
                                                    <span class="old-price"><?= Format::formatCurrency($dataProdClothesItem['price']) ?></span>
                                                    <span class="new-price"><?= Format::formatCurrency($dataProdClothesItem['sale_price']) ?></span>
                                                <?php else: ?>
                                                    <span class="new-price"><?= Format::formatCurrency($dataProdClothesItem['price']) ?></span>
                                                <?php endif; ?>
                                            </span>

                                        </div>
                                    </div>
                                </div>
                            <?php } ?>

                        </div>
                    </div>
                    <!-- ec 2nd Product tab end -->
                    <!-- ec 3rd Product tab start -->
                    <div class="tab-pane fade" id="tab-pro-for-women">
                        <div class="row justify-content-center">
                            <!-- New Product Content -->
                            <?php
                            $displayProductsShoe = array_slice($dataProdShoe, 0, 4);
                            foreach ($displayProductsShoe as $dataProdShoeItem) {
                                $linkProduct = 'product/' . $dataProdShoeItem['slug'] . '-' . $dataProdShoeItem['id'];
                                ?>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6 mb-6  ec-product-content"
                                    data-animation="flipInY">
                                    <div class="ec-product-inner">
                                        <div class="ec-pro-image-outer">
                                            <div class="ec-pro-image">
                                                <a href="<?= $linkProduct ?>" class="image">
                                                    <img class="main-image" src="<?= $dataProdShoeItem['thumb'] ?>"
                                                        title="<?= $dataProdShoeItem['title'] ?>"
                                                        alt="<?= $dataProdShoeItem['title'] ?>" />

                                                </a>
                                                <span class="flags">
                                                    <?php if ($dataProdShoeItem['quantity'] <= 0): ?>
                                                        <span class="sold-out">SOLD OUT</span>
                                                    <?php elseif ($dataProdShoeItem['discount'] != 0): ?>
                                                        <span class="sale">Sale</span>
                                                    <?php endif; ?>
                                                </span>
                                                <a href="<?= $linkProduct ?>" class="quickview">
                                                    <i class="fi-rr-eye"></i>
                                                </a>
                                                <div class="ec-pro-actions">
                                                    <a href="coming-soon" class="ec-btn-group compare" title="Compare"><i
                                                            class="fi fi-rr-arrows-repeat"></i></a>
                                                    <a href="<?= (isset($userData) && !empty($userData)) ? $linkProduct : 'javascript:void(0)' ?>"
                                                        title="Add To Cart"
                                                        class="add-to-cart <?= (!isset($userData) || empty($userData)) ? 'cart-guest-handler' : '' ?>"><i
                                                            class="fi-rr-shopping-basket"></i></a>
                                                    <?php $isInWishlistShoe = in_array($dataProdShoeItem['id'], $wishlistProductIds); ?>
                                                    <a href="javascript:void(0)"
                                                        onclick="<?= (isset($userData) && !empty($userData)) ? "addWishListByProd({$dataProdShoeItem['id']}, this)" : '' ?>"
                                                        class="ec-btn-group wishlist <?= $isInWishlistShoe ? 'active' : '' ?> <?= (!isset($userData) || empty($userData)) ? 'wishlist-guest-handler' : '' ?>"
                                                        title="Yêu thích">
                                                        <i
                                                            class="<?= $isInWishlistShoe ? 'ecicon eci-heart' : 'fi-rr-heart' ?>"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ec-pro-content">
                                            <h5 class="ec-pro-title">
                                                <a href="<?= $linkProduct ?>"><?= $dataProdShoeItem['title'] ?>
                                                </a>
                                            </h5>
                                            <div class="ec-pro-rating">
                                                <?= Format::renderStars($dataProdShoeItem['totalRatings']) ?>

                                            </div>
                                            <span class="ec-price">
                                                <?php
                                                if (isset($dataProdShoeItem['has_sale']) && $dataProdShoeItem['has_sale'] > 0 && isset($dataProdShoeItem['sale_price']) && $dataProdShoeItem['sale_price'] > 0) :
                                                ?>
                                                    <span class="old-price"><?= Format::formatCurrency($dataProdShoeItem['price']) ?></span>
                                                    <span class="new-price"><?= Format::formatCurrency($dataProdShoeItem['sale_price']) ?></span>
                                                <?php else: ?>
                                                    <span class="new-price"><?= Format::formatCurrency($dataProdShoeItem['price']) ?></span>
                                                <?php endif; ?>
                                            </span>

                                        </div>
                                    </div>
                                </div>
                            <?php } ?>

                        </div>
                    </div>
                    <!-- ec 3rd Product tab end -->
                    <!-- ec 4th Product tab start -->
                    <div class="tab-pane fade" id="tab-pro-for-child">
                        <div class="row justify-content-center">
                            <!-- New Product Content -->
                            <?php
                            $displayProductsHat = array_slice($dataProdHat, 0, 4);
                            foreach ($displayProductsHat as $dataProdHatItem) {
                                $linkProduct = 'product/' . $dataProdHatItem['slug'] . '-' . $dataProdHatItem['id'];
                                ?>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6 mb-6  ec-product-content"
                                    data-animation="flipInY">
                                    <div class="ec-product-inner">
                                        <div class="ec-pro-image-outer">
                                            <div class="ec-pro-image">
                                                <a href="<?= $linkProduct ?>" class="image">
                                                    <img class="main-image" src="<?= $dataProdHatItem['thumb'] ?>"
                                                        title="<?= $dataProdHatItem['title'] ?>"
                                                        alt="<?= $dataProdHatItem['title'] ?>" />

                                                </a>
                                                <span class="flags">
                                                    <?php if ($dataProdHatItem['quantity'] <= 0): ?>
                                                        <span class="sold-out">SOLD OUT</span>
                                                    <?php elseif ($dataProdHatItem['discount'] != 0): ?>
                                                        <span class="sale">Sale</span>
                                                    <?php endif; ?>
                                                </span>
                                                <a href="<?= $linkProduct ?>" class="quickview">
                                                    <i class="fi-rr-eye"></i>
                                                </a>
                                                <div class="ec-pro-actions">
                                                    <a href="coming-soon" class="ec-btn-group compare" title="Compare"><i
                                                            class="fi fi-rr-arrows-repeat"></i></a>
                                                    <a href="<?= (isset($userData) && !empty($userData)) ? $linkProduct : 'javascript:void(0)' ?>"
                                                        title="Add To Cart"
                                                        class="add-to-cart <?= (!isset($userData) || empty($userData)) ? 'cart-guest-handler' : '' ?>"><i
                                                            class="fi-rr-shopping-basket"></i></a>
                                                    <?php $isInWishlistHat = in_array($dataProdHatItem['id'], $wishlistProductIds); ?>
                                                    <a href="javascript:void(0)"
                                                        onclick="<?= (isset($userData) && !empty($userData)) ? "addWishListByProd({$dataProdHatItem['id']}, this)" : '' ?>"
                                                        class="ec-btn-group wishlist <?= $isInWishlistHat ? 'active' : '' ?> <?= (!isset($userData) || empty($userData)) ? 'wishlist-guest-handler' : '' ?>"
                                                        title="Yêu thích">
                                                        <i
                                                            class="<?= $isInWishlistHat ? 'ecicon eci-heart' : 'fi-rr-heart' ?>"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ec-pro-content">
                                            <h5 class="ec-pro-title">
                                                <a href="<?= $linkProduct ?>"><?= $dataProdHatItem['title'] ?>
                                                </a>
                                            </h5>
                                            <div class="ec-pro-rating">
                                                <?= Format::renderStars($dataProdHatItem['totalRatings']) ?>

                                            </div>
                                            <span class="ec-price">
                                                <?php
                                                if ($dataProdHatItem['has_sale'] > 0) :
                                                ?>
                                                    <span class="old-price"><?= Format::formatCurrency($dataProdHatItem['price']) ?></span>
                                                    <span class="new-price"><?= Format::formatCurrency($dataProdHatItem['sale_price']) ?></span>
                                                <?php else: ?>
                                                    <span class="new-price"><?= Format::formatCurrency($dataProdHatItem['price']) ?></span>
                                                <?php endif; ?>
                                            </span>

                                        </div>
                                    </div>
                                </div>
                            <?php } ?>

                        </div>
                    </div>
                    <!-- ec 4th Product tab end -->
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ec Product tab Area End -->


<!-- ec Banner Section Start -->
<section class="ec-banner section section-space-p">
    <h2 class="d-none">Banner</h2>
    <div class="container">
        <!-- ec Banners Start -->
        <div class="ec-banner-inner">
            <!--ec Banner Start -->
            <div class="ec-banner-block ec-banner-block-2">
                <div class="row">
                    <?php 
                    // Loop through middle banners
                    foreach ($dataBannerMiddle as $key => $bannerMid): 
                        // Alternate animation: left banner from left, right banner from right
                        $animation = ($key % 2 == 0) ? 'slideInLeft' : 'slideInRight';
                    ?>
                    <div class="banner-block col-lg-6 col-md-12 margin-b-30" data-animation="<?= $animation ?>">
                        <div class="bnr-overlay">
                            <img src="<?= $bannerMid['thumb'] ?>" alt="<?= htmlspecialchars($bannerMid['name']) ?>" />
                            <div class="banner-text">
                                <span class="ec-banner-stitle"><?= $bannerMid['name'] ?></span>
                                <span class="ec-banner-title"><?= $bannerMid['title'] ?></span>
                                <span class="ec-banner-discount"><?= $bannerMid['description'] ?></span>
                            </div>
                            <div class="banner-content">
                                <span class="ec-banner-btn"><a href="<?= $bannerMid['link'] ?? 'http://localhost/ecommerce/product-category' ?>">Xem ngay</a></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <!-- ec Banner End -->
            </div>
            <!-- ec Banners End -->
        </div>
    </div>
</section>
<!-- ec Banner Section End -->

<!--  Category Section Start -->
<section class="section ec-category-section section-space-p" id="categories">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="section-title">
                    <h2 class="ec-bg-title">Bộ sưu tập hàng đầu của chúng tôi</h2>
                    <h2 class="ec-title">Danh mục hàng đầu</h2>
                    <p class="sub-title">Duyệt qua Bộ sưu tập các danh mục hàng đầu</p>
                </div>
            </div>
        </div>


        <div class="row justify-content-center">
            <?php
            foreach ($dataCateCount as $dataCateCountItem) {
                ?>
                <div class="col-lg-3 mb-3 ">
                    <div class="ec-cat-tab-nav nav">
                        <li class="cat-item">
                            <a class="cat-link" href="product-category?category=<?= $dataCateCountItem['id'] ?>">
                                <div class="cat-icons">
                                    <img class="cat-icon" style="width: 50px; object-fit: contain; mix-blend-mode: darken;"
                                        src="<?= $dataCateCountItem['image'] ?>" alt="<?= $dataCateCountItem['name'] ?>">
                                </div>
                                <div class="cat-desc">
                                    <span><?= $dataCateCountItem['name'] ?></span><span><?= $dataCateCountItem['product_count'] ?>
                                        Sản phẩm</span></div>
                            </a>
                        </li>
                    </div>
                </div>
            <?php } ?>


            <!-- <div class="col-lg-9">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="tab-cat-1">
                            <div class="row">
                                <img src="public/client/images/cat-banner/1.jpg" alt="" />
                            </div>
                            <span class="panel-overlay">
                                <a href="shop-left-sidebar-col-3.html" class="btn btn-primary">Xem tất cả</a>
                            </span>
                        </div>
                        <div class="tab-pane fade" id="tab-cat-2">
                            <div class="row">
                                <img src="public/client/images/cat-banner/2.jpg" alt="" />
                            </div>
                            <span class="panel-overlay">
                                <a href="shop-left-sidebar-col-3.html" class="btn btn-primary">Xem tất cả</a>
                            </span>
                        </div>

                        <div class="tab-pane fade" id="tab-cat-3">
                            <div class="row">
                                <img src="public/client/images/cat-banner/3.jpg" alt="" />
                            </div>
                            <span class="panel-overlay">
                                <a href="shop-left-sidebar-col-3.html" class="btn btn-primary">Xem tất cả</a>
                            </span>
                        </div>

                        <div class="tab-pane fade" id="tab-cat-4">
                            <div class="row">
                                <img src="public/client/images/cat-banner/4.jpg" alt="" />
                            </div>
                            <span class="panel-overlay">
                                <a href="shop-left-sidebar-col-3.html" class="btn btn-primary">Xem tất cả</a>
                            </span>
                        </div>
                    </div>
                </div> -->
        </div>
    </div>
</section>
<!-- Category Section End -->

<!--  services Section Start -->
<section class="section ec-services-section section-space-p" id="services">
    <h2 class="d-none">Dịch vụ</h2>
    <div class="container">
        <div class="row">
            <div class="ec_ser_content ec_ser_content_1 col-sm-12 col-md-6 col-lg-3" data-animation="zoomIn">
                <div class="ec_ser_inner">
                    <div class="ec-service-image">
                        <i class="fi fi-ts-truck-moving"></i>
                    </div>
                    <div class="ec-service-desc">
                        <h2>Giao hàng miễn phí</h2>
                        <p>Miễn phí vận chuyển cho tất cả đơn hàng tại Hoa Kỳ hoặc đơn hàng trên 200 USD</p>
                    </div>
                </div>
            </div>
            <div class="ec_ser_content ec_ser_content_2 col-sm-12 col-md-6 col-lg-3" data-animation="zoomIn">
                <div class="ec_ser_inner">
                    <div class="ec-service-image">
                        <i class="fi fi-ts-hand-holding-seeding"></i>
                    </div>
                    <div class="ec-service-desc">
                        <h2>Hỗ trợ 24X7</h2>
                        <p>Liên hệ với chúng tôi 24 giờ một ngày, 7 ngày một tuần</p>
                    </div>
                </div>
            </div>
            <div class="ec_ser_content ec_ser_content_3 col-sm-12 col-md-6 col-lg-3" data-animation="zoomIn">
                <div class="ec_ser_inner">
                    <div class="ec-service-image">
                        <i class="fi fi-ts-badge-percent"></i>
                    </div>
                    <div class="ec-service-desc">
                        <h2>Trả lại 30 ngày</h2>
                        <p>Chỉ cần trả lại trong vòng 30 ngày để đổi hàng</p>
                    </div>
                </div>
            </div>
            <div class="ec_ser_content ec_ser_content_4 col-sm-12 col-md-6 col-lg-3" data-animation="zoomIn">
                <div class="ec_ser_inner">
                    <div class="ec-service-image">
                        <i class="fi fi-ts-donate"></i>
                    </div>
                    <div class="ec-service-desc">
                        <h2>Thanh toán an toàn</h2>
                        <p>Liên hệ với chúng tôi 24 giờ một ngày, 7 ngày một tuần</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--services Section End -->

<!--  offer Section Start -->
<section class="section ec-offer-section section-space-p section-space-m">
    <h2 class="d-none">Ưu đãi</h2>
    <div class="container">
        <div class="row justify-content-end">
            <?php if (!empty($dataBannerBottom)): 
                $bannerBot = $dataBannerBottom[0]; // Take the first one for bottom
            ?>
            <div class="col-xl-6 col-lg-7 col-md-7 col-sm-7 align-self-center ec-offer-content">
                <h2 class="ec-offer-title"><?= $bannerBot['title'] ?></h2>
                <h3 class="ec-offer-stitle" data-animation="slideInDown"><?= $bannerBot['name'] ?></h3>
                <span class="ec-offer-img" data-animation="zoomIn"><img src="<?= $bannerBot['thumb'] ?>"
                        alt="offer image" /></span>
                <span class="ec-offer-desc"><?= $bannerBot['description'] ?></span>
                <a class="btn btn-primary" href="<?= $bannerBot['link'] ?? 'http://localhost/ecommerce/product-category' ?>" data-animation="zoomIn">Mua ngay</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- offer Section End -->

<!-- New Product Start -->
<section class="section ec-new-product section-space-p" id="arrivals">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="section-title">
                    <h2 class="ec-bg-title">Hàng mới đến</h2>
                    <h2 class="ec-title">Hàng mới đến</h2>
                    <p class="sub-title">Duyệt qua Bộ sưu tập các sản phẩm hàng đầu</p>
                </div>
            </div>
        </div>
        <div class="row">
            <!-- New Product Content -->
            <?php
            foreach ($dataProdNewDate as $dataProdNewDateItem) {
                $linkProduct = 'product/' . $dataProdNewDateItem['slug'] . '-' . $dataProdNewDateItem['id'];
                ?>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6 mb-6  ec-product-content" data-animation="flipInY">
                    <div class="ec-product-inner">
                        <div class="ec-pro-image-outer">
                            <div class="ec-pro-image">
                                <a href="<?= $linkProduct ?>" class="image">
                                    <img class="main-image" src="<?= $dataProdNewDateItem['thumb'] ?>"
                                        title="<?= $dataProdNewDateItem['title'] ?>"
                                        alt="<?= $dataProdNewDateItem['title'] ?>" />

                                </a>
                                <span class="flags">
                                    <?php if ($dataProdNewDateItem['quantity'] <= 0): ?>
                                        <span class="sold-out">SOLD OUT</span>
                                    <?php elseif ($dataProdNewDateItem['discount'] != 0): ?>
                                        <span class="sale">Sale</span>
                                    <?php endif; ?>
                                </span>
                                <a href="<?= $linkProduct ?>" class="quickview">
                                    <i class="fi-rr-eye"></i>
                                </a>
                                <div class="ec-pro-actions">
                                    <a href="coming-soon" class="ec-btn-group compare" title="Compare"><i
                                            class="fi fi-rr-arrows-repeat"></i></a>
                                    <a href="<?= (isset($userData) && !empty($userData)) ? $linkProduct : 'javascript:void(0)' ?>"
                                        title="Add To Cart"
                                        class="add-to-cart <?= (!isset($userData) || empty($userData)) ? 'cart-guest-handler' : '' ?>"><i
                                            class="fi-rr-shopping-basket"></i></a>
                                    <?php $isInWishlistNew = in_array($dataProdNewDateItem['id'], $wishlistProductIds); ?>
                                    <a href="javascript:void(0)"
                                        onclick="<?= (isset($userData) && !empty($userData)) ? "addWishListByProd({$dataProdNewDateItem['id']}, this)" : '' ?>"
                                        class="ec-btn-group wishlist <?= $isInWishlistNew ? 'active' : '' ?> <?= (!isset($userData) || empty($userData)) ? 'wishlist-guest-handler' : '' ?>"
                                        title="Yêu thích">
                                        <i class="<?= $isInWishlistNew ? 'ecicon eci-heart' : 'fi-rr-heart' ?>"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="ec-pro-content">
                            <h5 class="ec-pro-title">
                                <a href="<?= $linkProduct ?>"><?= $dataProdNewDateItem['title'] ?>
                                </a>
                            </h5>
                            <div class="ec-pro-rating">
                                <?= Format::renderStars($dataProdNewDateItem['totalRatings']) ?>

                            </div>
                            <span class="ec-price">
                                <?php
                                if (isset($dataProdNewDateItem['has_sale']) && $dataProdNewDateItem['has_sale'] > 0 && isset($dataProdNewDateItem['sale_price']) && $dataProdNewDateItem['sale_price'] > 0) :
                                ?>
                                    <span class="old-price"><?= Format::formatCurrency($dataProdNewDateItem['price']) ?></span>
                                    <span class="new-price"><?= Format::formatCurrency($dataProdNewDateItem['sale_price']) ?></span>
                                <?php else: ?>
                                    <span class="new-price"><?= Format::formatCurrency($dataProdNewDateItem['price']) ?></span>
                                <?php endif; ?>
                            </span>

                        </div>
                    </div>
                </div>
            <?php } ?>

        </div>
    </div>
</section>
<!-- New Product end -->



<!-- Ec Brand Section Start -->
<section class="section ec-brand-area section-space-p">
    <h2 class="d-none">Thương hiệu</h2>
    <div class="container">
        <div class="row">
            <div class="ec-brand-outer">
                <ul id="ec-brand-slider">
                    <li class="ec-brand-item" data-animation="zoomIn">
                        <div class="ec-brand-img"><a href="#"><img alt="brand" title="brand"
                                    src="public/client/images/brand-image/1.png" /></a></div>
                    </li>
                    <li class="ec-brand-item" data-animation="zoomIn">
                        <div class="ec-brand-img"><a href="#"><img alt="brand" title="brand"
                                    src="public/client/images/brand-image/2.png" /></a></div>
                    </li>
                    <li class="ec-brand-item" data-animation="zoomIn">
                        <div class="ec-brand-img"><a href="#"><img alt="brand" title="brand"
                                    src="public/client/images/brand-image/3.png" /></a></div>
                    </li>
                    <li class="ec-brand-item" data-animation="zoomIn">
                        <div class="ec-brand-img"><a href="#"><img alt="brand" title="brand"
                                    src="public/client/images/brand-image/4.png" /></a></div>
                    </li>
                    <li class="ec-brand-item" data-animation="zoomIn">
                        <div class="ec-brand-img"><a href="#"><img alt="brand" title="brand"
                                    src="public/client/images/brand-image/5.png" /></a></div>
                    </li>
                    <li class="ec-brand-item" data-animation="zoomIn">
                        <div class="ec-brand-img"><a href="#"><img alt="brand" title="brand"
                                    src="public/client/images/brand-image/6.png" /></a></div>
                    </li>
                    <li class="ec-brand-item" data-animation="zoomIn">
                        <div class="ec-brand-img"><a href="#"><img alt="brand" title="brand"
                                    src="public/client/images/brand-image/7.png" /></a></div>
                    </li>
                    <li class="ec-brand-item" data-animation="zoomIn">
                        <div class="ec-brand-img"><a href="#"><img alt="brand" title="brand"
                                    src="public/client/images/brand-image/8.png" /></a></div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>
<!-- Ec Brand Section End -->

<!-- Ec Instagram Start -->
<section class="section ec-instagram-section module section-space-p" id="insta">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="section-title">
                    <h2 class="ec-bg-title">Nguồn cấp dữ liệu Instagram</h2>
                    <h2 class="ec-title">Nguồn cấp dữ liệu Instagram</h2>
                    <p class="sub-title">Chia sẻ cửa hàng của bạn với chúng tôi</p>
                </div>
            </div>
        </div>
    </div>
    <div class="ec-insta-wrapper">
        <div class="ec-insta-outer">
            <div class="container" data-animation="fadeIn">
                <div class="insta-auto">
                    <!-- instagram item -->
                    <div class="ec-insta-item">
                        <div class="ec-insta-inner">
                            <a href="#" target="_blank"><img src="public/client/images/instragram-image/1.jpg"
                                    alt="insta"></a>
                        </div>
                    </div>
                    <!-- instagram item -->
                    <div class="ec-insta-item">
                        <div class="ec-insta-inner">
                            <a href="#" target="_blank"><img src="public/client/images/instragram-image/2.jpg"
                                    alt="insta"></a>
                        </div>
                    </div>
                    <!-- instagram item -->
                    <div class="ec-insta-item">
                        <div class="ec-insta-inner">
                            <a href="#" target="_blank"><img src="public/client/images/instragram-image/3.jpg"
                                    alt="insta"></a>
                        </div>
                    </div>
                    <!-- instagram item -->
                    <div class="ec-insta-item">
                        <div class="ec-insta-inner">
                            <a href="#" target="_blank"><img src="public/client/images/instragram-image/4.jpg"
                                    alt="insta"></a>
                        </div>
                    </div>
                    <!-- instagram item -->
                    <!-- instagram item -->
                    <div class="ec-insta-item">
                        <div class="ec-insta-inner">
                            <a href="#" target="_blank"><img src="public/client/images/instragram-image/5.jpg"
                                    alt="insta"></a>
                        </div>
                    </div>
                    <!-- instagram item -->
                    <!-- instagram item -->
                    <div class="ec-insta-item">
                        <div class="ec-insta-inner">
                            <a href="#" target="_blank"><img src="public/client/images/instragram-image/6.jpg"
                                    alt="insta"></a>
                        </div>
                    </div>
                    <!-- instagram item -->
                    <!-- instagram item -->
                    <div class="ec-insta-item">
                        <div class="ec-insta-inner">
                            <a href="#" target="_blank"><img src="public/client/images/instragram-image/7.jpg"
                                    alt="insta"></a>
                        </div>
                    </div>
                    <!-- instagram item -->
                    <!-- <div class="ec-insta-item">
                            <div class="ec-insta-inner">
                                <a href="#" target="_blank"><img src="public/client/images/instragram-image/8.jpg" alt="insta"></a>
                            </div>
                        </div> -->
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Ec Instagram End -->



<!-- Modal -->
<!-- <div class="modal fade" id="ec_quickview_modal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <button type="button" class="btn-close qty_close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-5 col-sm-12 col-xs-12">
                            <div class="qty-product-cover">
                                <div class="qty-slide">
                                    <img class="img-responsive" src="public/client/images/product-image/3_1.jpg" alt="">
                                </div>
                                <div class="qty-slide">
                                    <img class="img-responsive" src="public/client/images/product-image/3_2.jpg" alt="">
                                </div>
                                <div class="qty-slide">
                                    <img class="img-responsive" src="public/client/images/product-image/3_3.jpg" alt="">
                                </div>
                                <div class="qty-slide">
                                    <img class="img-responsive" src="public/client/images/product-image/3_4.jpg" alt="">
                                </div>
                                <div class="qty-slide">
                                    <img class="img-responsive" src="public/client/images/product-image/3_5.jpg" alt="">
                                </div>
                            </div>
                            <div class="qty-nav-thumb">
                                <div class="qty-slide">
                                    <img class="img-responsive" src="public/client/images/product-image/3_1.jpg" alt="">
                                </div>
                                <div class="qty-slide">
                                    <img class="img-responsive" src="public/client/images/product-image/3_2.jpg" alt="">
                                </div>
                                <div class="qty-slide">
                                    <img class="img-responsive" src="public/client/images/product-image/3_3.jpg" alt="">
                                </div>
                                <div class="qty-slide">
                                    <img class="img-responsive" src="public/client/images/product-image/3_4.jpg" alt="">
                                </div>
                                <div class="qty-slide">
                                    <img class="img-responsive" src="public/client/images/product-image/3_5.jpg" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7 col-sm-12 col-xs-12">
                            <div class="quickview-pro-content">
                                <h5 class="ec-quick-title"><a href="product-left-sidebar.html">Handbag leather purse for
                                        women</a>
                                </h5>
                                <div class="ec-quickview-rating">
                                    <i class="ecicon eci-star fill"></i>
                                    <i class="ecicon eci-star fill"></i>
                                    <i class="ecicon eci-star fill"></i>
                                    <i class="ecicon eci-star fill"></i>
                                    <i class="ecicon eci-star"></i>
                                </div>

                                <div class="ec-quickview-desc">Lorem Ipsum is simply dummy text of the printing and
                                    typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever
                                    since the 1500s,</div>
                                <div class="ec-quickview-price">
                                    <span class="old-price">$100.00</span>
                                    <span class="new-price">$80.00</span>
                                </div>

                                <div class="ec-pro-variation">
                                    <div class="ec-pro-variation-inner ec-pro-variation-color">
                                        <span>Color</span>
                                        <div class="ec-pro-color">
                                            <ul class="ec-opt-swatch">
                                                <li><span style="background-color:#ebbf60;"></span></li>
                                                <li><span style="background-color:#75e3ff;"></span></li>
                                                <li><span style="background-color:#11f7d8;"></span></li>
                                                <li><span style="background-color:#acff7c;"></span></li>
                                                <li><span style="background-color:#e996fa;"></span></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="ec-pro-variation-inner ec-pro-variation-size ec-pro-size">
                                        <span>Size</span>
                                        <div class="ec-pro-variation-content">
                                            <ul class="ec-opt-size">
                                                <li class="active"><a href="#" class="ec-opt-sz" data-tooltip="Small">S</a></li>
                                                <li><a href="#" class="ec-opt-sz" data-tooltip="Medium">M</a></li>
                                                <li><a href="#" class="ec-opt-sz" data-tooltip="Large">X</a></li>
                                                <li><a href="#" class="ec-opt-sz" data-tooltip="Extra Large">XL</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="ec-quickview-qty">
                                    <div class="qty-plus-minus">
                                        <input class="qty-input" type="text" name="ec_qtybtn" value="1" />
                                    </div>
                                    <div class="ec-quickview-cart ">
                                        <button class="btn btn-primary"><i class="fi-rr-shopping-basket"></i> Add To Cart</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
<!-- Modal end -->
