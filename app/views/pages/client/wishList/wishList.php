    <!-- Ec Wishlist page -->
    <section class="ec-page-content section-space-p wishlist-redesign">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center mb-5">
                    <div class="section-title">
                        <h2 class="ec-bg-title">Wishlist</h2>
                        <h2 class="ec-title">Danh sách yêu thích</h2>
                        <span class="ec-title-separator"></span>
                        <p class="sub-title">Khám phá và sở hữu những món đồ tuyệt vời bạn đã lưu lại.</p>
                    </div>
                </div>
            </div>
            
            <div class="row g-4" id="wishlist-grid">
                <?php if (!empty($dataWishlist)) : ?>
                    <?php foreach ($dataWishlist as $item) : 
                        $linkProduct = 'product/' . $item['slug'] . '-' . $item['product_id'];
                    ?>
                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4" id="wishlist-item-<?= $item['wishlist_item_id'] ?>">
                            <div class="wishlist-card">
                                <div class="wishlist-image-wrapper">
                                    <a href="<?= $linkProduct ?>" class="wishlist-image">
                                        <img src="<?= $item['thumb'] ?>" alt="<?= $item['title'] ?>" />
                                    </a>
                                    <div class="wishlist-actions">
                                        <button onclick="deleteWishlist(<?= $item['wishlist_item_id'] ?>)" class="wishlist-remove" title="Xóa khỏi danh sách">
                                            <i class="fi-rr-trash"></i>
                                        </button>
                                    </div>
                                    <div class="wishlist-status">
                                        <span class="badge rounded-pill bg-white shadow-sm text-success fw-bold">Còn hàng</span>
                                    </div>
                                </div>
                                <div class="wishlist-details">
                                    <h5 class="wishlist-title">
                                        <a href="<?= $linkProduct ?>"><?= $item['title'] ?></a>
                                    </h5>
                                    <div class="wishlist-price-box">
                                        <?php if (isset($item['sale_price']) && $item['sale_price'] > 0) : ?>
                                            <span class="wishlist-current-price"><?= Format::formatCurrency($item['sale_price']) ?></span>
                                            <span class="wishlist-old-price"><?= Format::formatCurrency($item['price']) ?></span>
                                        <?php else : ?>
                                            <span class="wishlist-current-price"><?= Format::formatCurrency($item['price']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="wishlist-footer">
                                        <a href="<?= $linkProduct ?>" class="wishlist-btn-cart text-decoration-none">
                                            <i class="fi-rr-eye"></i>
                                            <span>Xem chi tiết</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <div class="col-12">
                        <div class="empty-wishlist">
                            <div class="empty-icon-wrapper">
                                <i class="fi-rr-heart"></i>
                            </div>
                            <h3>Danh sách trống</h3>
                            <p>Bạn chưa có sản phẩm nào trong danh sách yêu thích. Hãy tiếp tục lựa chọn những sản phẩm ưng ý nhé!</p>
                            <a href="home" class="btn-continue-shopping">Khám phá cửa hàng</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <style>
            .wishlist-redesign {
                background-color: #fbfbfb;
            }
            
            /* Card Design */
            .wishlist-card {
                background: #fff;
                border-radius: 20px;
                overflow: hidden;
                box-shadow: 0 10px 30px rgba(0,0,0,0.03);
                transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
                border: 1px solid rgba(0,0,0,0.02);
                height: 100%;
                display: flex;
                flex-direction: column;
            }
            
            .wishlist-card:hover {
                transform: translateY(-10px);
                box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            }
            
            /* Image Wrapper */
            .wishlist-image-wrapper {
                position: relative;
                padding-top: 100%; /* 1:1 Aspect Ratio */
                overflow: hidden;
                background: #f8f9fa;
            }
            
            .wishlist-image {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
            }
            
            .wishlist-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.6s ease;
            }
            
            .wishlist-card:hover .wishlist-image img {
                transform: scale(1.1);
            }
            
            /* Actions */
            .wishlist-actions {
                position: absolute;
                top: 15px;
                right: -50px;
                transition: all 0.3s ease;
                z-index: 2;
            }
            
            .wishlist-card:hover .wishlist-actions {
                right: 15px;
            }
            
            .wishlist-remove {
                width: 38px;
                height: 38px;
                background: #fff;
                border: none;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #ff4d4d;
                box-shadow: 0 5px 15px rgba(255, 77, 77, 0.2);
                transition: all 0.3s ease;
            }
            
            .wishlist-remove:hover {
                background: #ff4d4d;
                color: #fff;
                transform: rotate(90deg);
            }
            
            .wishlist-status {
                position: absolute;
                top: 15px;
                left: 15px;
                z-index: 2;
            }
            
            .wishlist-status .badge {
                padding: 6px 14px;
                font-size: 11px;
                color: #28a745 !important;
                letter-spacing: 0.5px;
                text-transform: uppercase;
            }
            
            /* Details */
            .wishlist-details {
                padding: 20px;
                display: flex;
                flex-direction: column;
                flex-grow: 1;
            }
            
            .wishlist-category {
                font-size: 12px;
                text-transform: uppercase;
                color: #999;
                margin-bottom: 8px;
                letter-spacing: 1px;
                font-weight: 500;
            }
            
            .wishlist-title {
                margin: 0 0 12px 0;
                line-height: 1.4;
            }
            
            .wishlist-title a {
                font-size: 16px;
                font-weight: 600;
                color: #333;
                text-decoration: none;
                transition: color 0.3s ease;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
            
            .wishlist-title a:hover {
                color: #007bff;
            }
            
            .wishlist-price-box {
                margin-bottom: 20px;
                display: flex;
                align-items: center;
                gap: 10px;
            }
            
            .wishlist-current-price {
                font-size: 20px;
                font-weight: 700;
                color: #007bff;
            }
            
            .wishlist-old-price {
                font-size: 14px;
                color: #bbb;
                text-decoration: line-through;
            }
            
            /* Footer/Button */
            .wishlist-footer {
                margin-top: auto;
            }
            
            .wishlist-btn-cart {
                width: 100%;
                background: #333;
                color: #fff !important;
                border: none;
                padding: 12px;
                border-radius: 12px;
                font-weight: 600;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                transition: all 0.3s ease;
                font-size: 14px;
                text-decoration: none !important;
            }
            
            .wishlist-btn-cart:hover {
                background: #007bff;
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(0, 123, 255, 0.3);
            }
            
            /* Empty State */
            .empty-wishlist {
                text-align: center;
                padding: 80px 20px;
                background: #fff;
                border-radius: 30px;
                box-shadow: 0 10px 40px rgba(0,0,0,0.02);
            }
            
            .empty-icon-wrapper {
                width: 120px;
                height: 120px;
                background: rgba(0, 123, 255, 0.05);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 30px;
            }
            
            .empty-icon-wrapper i {
                font-size: 50px;
                color: #007bff;
                opacity: 0.5;
            }
            
            .empty-wishlist h3 {
                font-size: 24px;
                font-weight: 700;
                color: #333;
                margin-bottom: 15px;
            }
            
            .empty-wishlist p {
                color: #777;
                max-width: 400px;
                margin: 0 auto 30px;
                line-height: 1.6;
            }
            
            .btn-continue-shopping {
                display: inline-block;
                background: #007bff;
                color: #fff;
                padding: 15px 40px;
                border-radius: 50px;
                font-weight: 600;
                text-decoration: none;
                transition: all 0.3s ease;
                box-shadow: 0 10px 20px rgba(0, 123, 255, 0.2);
            }
            
            .btn-continue-shopping:hover {
                background: #0056b3;
                transform: translateY(-3px);
                box-shadow: 0 15px 30px rgba(0, 123, 255, 0.3);
                color: #fff;
            }
            
            /* Section Title Styling */
            .section-title .ec-title {
                font-weight: 800;
                font-size: 32px;
                color: #333;
                margin-bottom: 10px;
                position: relative;
                display: inline-block;
            }
            
            .ec-title-separator {
                display: block;
                width: 60px;
                height: 4px;
                background: #007bff;
                margin: 0 auto 20px;
                border-radius: 10px;
            }
            
            .section-title .sub-title {
                font-size: 16px;
                color: #777;
            }
        </style>
    </section>
